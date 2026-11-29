<?php
namespace App\Services\Provisioning;

use phpseclib3\Net\SSH2;
use RuntimeException;

final class DeploymentGitMetadata
{
    public function collect(ServerSshService $servers, SSH2 $ssh, string $url, string $branch, string $target, ?string $previous): array
    {
        // Fetch into an isolated temporary bare repository as the management user; never execute project code.
        if (!preg_match('/^[a-f0-9]{40}$/D', $target)) throw new RuntimeException('Invalid target SHA.');
        $previous = $previous && preg_match('/^[a-f0-9]{40}$/D', $previous) ? $previous : '';
        $script = <<<'SH'
set -eu
export GIT_TERMINAL_PROMPT=0 GIT_ASKPASS=/bin/false
repo=$(mktemp -d)
trap 'rm -rf -- "$repo"' EXIT
cd "$repo"
git init --bare -q
git -c credential.helper= fetch -q --no-tags "$1" "refs/heads/$2"
git cat-file -e "$3^{commit}"
# Always emit target metadata independently of the comparison.
git log -z -1 --format='%H%x00%an%x00%aI%x00%s' "$3" | base64 -w0
printf '\n'
base="$4"
if [ -n "$base" ] && git cat-file -e "$base^{commit}" 2>/dev/null; then
  printf 'comparison\n'
  if [ "$base" = "$3" ]; then
    git log -z -1 --format='%H%x00%an%x00%aI%x00%s' "$3" | base64 -w0
  else
    git log -z -n 101 --format='%H%x00%an%x00%aI%x00%s' "$base..$3" | base64 -w0
  fi
  printf '\n'
  git diff --no-ext-diff --name-status -z --no-renames "$base" "$3" | head -c 262144 | base64 -w0
else
  printf 'target-only\n'
  git log -z -1 --format='%H%x00%an%x00%aI%x00%s' "$3" | base64 -w0
  printf '\n'
fi
SH;
        $cmd = 'bash -c '.escapeshellarg($script).' -- '.implode(' ', array_map('escapeshellarg', [$url,$branch,$target,$previous]));
        $lines = explode("\n", $servers->execute($ssh, $cmd, 120), 4);
        $mode = $lines[1] ?? '';
        if (!in_array($mode, ['comparison','target-only'], true)) throw new RuntimeException('Unexpected Git metadata.');
        $decode = static fn ($value) => explode("\0", rtrim(base64_decode($value, true) ?: '', "\0"));
        $targetParts = $decode($lines[0] ?? '');
        if (count($targetParts) < 4 || $targetParts[0] !== $target) throw new RuntimeException('Target commit metadata missing.');
        $latest = ['sha'=>$target, 'author'=>mb_scrub($targetParts[1]), 'date'=>$targetParts[2], 'message'=>mb_substr(mb_scrub($targetParts[3]),0,500)];
        $parts = $decode($lines[2] ?? '');
        $commits = [];
        for ($i=0; $i+3<count($parts) && count($commits)<100; $i+=4) {
            $commits[] = ['sha'=>$parts[$i], 'author'=>mb_scrub($parts[$i+1]), 'date'=>$parts[$i+2], 'message'=>mb_substr(mb_scrub($parts[$i+3]),0,500)];
        }
        $files = []; $raw = base64_decode($lines[3] ?? '', true) ?: '';
        // Only accept complete NUL-delimited records, including when output was capped.
        $fields = explode("\0", $raw); array_pop($fields);
        for ($i=0; $i+1<count($fields) && count($files)<200; $i+=2) {
            $files[] = ['status'=>$fields[$i], 'path'=>mb_scrub($fields[$i+1])];
        }
        return ['branch'=>$branch,'base'=>$previous ?: null,'mode'=>$mode,'latest_commit'=>$latest,'commits'=>$commits,'files'=>$files,
            'warning'=>$previous === $target ? 'Redeployment of the same commit; no new changes.' : ($mode==='target-only' ? 'No comparable recorded release; showing target commit only.' : null),
            'limited'=>count($parts)>400 || count($fields)>400 || strlen($raw)>=262144];
    }
}
