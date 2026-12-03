<?php

namespace App\Services\Provisioning;

use Illuminate\Support\Facades\File;
use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Net\SSH2;
use RuntimeException;
use Illuminate\Support\Facades\Log;

class ServerSshService
{
    public function connect(
        string $serverId,
        int $ownerId
    ): SSH2 {
        $base = storage_path(
            "app/private/zeitops/servers/{$serverId}"
        );

        $metadataFile = $base . '/server.json';
        $privateKeyFile = $base . '/id_ed25519';

        if (
            !File::isFile($metadataFile) ||
            !File::isFile($privateKeyFile)
        ) {
            throw new RuntimeException(
                'Server credentials are unavailable.'
            );
        }

        $metadata = json_decode(
            File::get($metadataFile),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (
            !is_array($metadata) ||
            ($metadata['id'] ?? null) !== $serverId ||
            (string) ($metadata['user_id'] ?? '') !== (string) $ownerId ||
            ($metadata['status'] ?? null) !== 'connected'
        ) {
            throw new RuntimeException(
                'Server ownership or connection status is invalid.'
            );
        }

        $ip = $metadata['ip']
            ?? $metadata['ip_address']
            ?? null;

        if (!is_string($ip) ||
            !filter_var($ip, FILTER_VALIDATE_IP)) {
            throw new RuntimeException(
                'The registered server IP is invalid.'
            );
        }

        $port = (int) ($metadata['port'] ?? 22);

        if ($port < 1 || $port > 65535) {
            throw new RuntimeException('Invalid SSH port.');
        }

        $username = $metadata['username']
            ?? $metadata['ssh_user']
            ?? 'zeitops';

        if (!is_string($username) ||
            !preg_match('/^[a-z_][a-z0-9_-]{0,31}$/', $username)) {
            throw new RuntimeException('Invalid SSH user.');
        }

        // Adapt this field to the trusted fingerprint field
        // written by your existing enrollment code.
        $expectedFingerprint =
            $metadata['host_fingerprint_sha256']
            ?? $metadata['host_fingerprint']
            ?? $metadata['fingerprint']
            ?? null;

        if (!is_string($expectedFingerprint) ||
            !str_starts_with($expectedFingerprint, 'SHA256:')) {
            throw new RuntimeException(
                'No trusted SSH host fingerprint is recorded.'
            );
        }

        $ssh = new SSH2($ip, $port, 15);
        $ssh->setTimeout(120);

        // Retrieve and validate the host key BEFORE login.
        $hostKey = $ssh->getServerPublicHostKey();

        if (!is_string($hostKey)) {
            throw new RuntimeException(
                'Unable to retrieve the SSH host key.'
            );
        }

        $parts = preg_split('/\s+/', trim($hostKey));

        if (count($parts) < 2) {
            throw new RuntimeException('Malformed SSH host key.');
        }

        $keyBytes = base64_decode($parts[1], true);

        if ($keyBytes === false) {
            throw new RuntimeException('Invalid SSH host key encoding.');
        }

        $actualFingerprint = 'SHA256:' . rtrim(
                base64_encode(hash('sha256', $keyBytes, true)),
                '='
            );

        if (!hash_equals(
            $expectedFingerprint,
            $actualFingerprint
        )) {
            throw new RuntimeException(
                'SSH host fingerprint mismatch. Connection refused.'
            );
        }

        $privateKey = PublicKeyLoader::loadPrivateKey(
            File::get($privateKeyFile)
        );

        if (!$ssh->login($username, $privateKey)) {
            throw new RuntimeException(
                'SSH private key authentication failed.'
            );
        }

        return $ssh;
    }


    /** Stream only explicitly allowed helper markers; raw output can contain secrets. */
    public function executeDeployment(SSH2 $ssh, string $command, callable $onStage): string
    {
        $ssh->setTimeout(3300);
        $buffer = '';
        $markers = [];
        $allowed = ['preflight', 'site-user', 'git-checkout', 'database', 'composer', 'assets', 'laravel-config', 'migrations', 'php-fpm', 'apache', 'activate', 'tls'];
        $consume = function (string $line) use (&$markers, $allowed, $onStage): void {
            $line = trim($line);
            if (preg_match('/^ZEITOPS_STAGE: ([a-z-]+)$/D', $line, $match) && in_array($match[1], $allowed, true)) {
                $onStage($match[1]);
            } elseif (in_array($line, ['ZEITOPS_RELEASE_READY', 'ZEITOPS_PUBLIC_HTTPS_READY'], true)) {
                $markers[$line] = true;
            }
        };
        $result = $ssh->exec($command, function ($chunk) use (&$buffer, $consume): void {
            $buffer .= $chunk;
            while (($end = strpos($buffer, "\n")) !== false) {
                $consume(substr($buffer, 0, $end));
                $buffer = substr($buffer, $end + 1);
            }
            if (strlen($buffer) > 8192) $buffer = '';
        });
        if ($buffer !== '') $consume($buffer);
        $exit = $ssh->getExitStatus();
        if ($result === false || $ssh->isTimeout() || $exit !== 0) {
            // Helpers intentionally emit a single safe ZEITOPS_ERROR line before opening
            // their log (e.g. domain collision). Never persist arbitrary SSH output.
            $safe = null;
            if (preg_match('/^ZEITOPS_ERROR: ([^\r\n]{1,250})/m', (string) $result . "\n" . $buffer, $match)) {
                $safe = $match[1];
            }
            Log::channel('provisioning')->error('Website deployment helper rejected operation', [
                'exit_code' => $exit,
                'helper_reason' => $safe ?? 'No safe helper error marker was returned',
            ]);
            throw new RuntimeException('Remote deployment failed. Exit code: ' .
                ($exit === false ? 'unknown' : $exit) .
                ($safe ? '. ' . $safe : '. Check the VPS deployment log.'));
        }
        return implode("\n", array_keys($markers));
    }

    public function execute(
        SSH2 $ssh,
        string $command,
        int $timeout = 120
    ): string {
        $ssh->setTimeout($timeout);

        $output = $ssh->exec($command);
        $exitCode = $ssh->getExitStatus();

        if ($output === false || $exitCode !== 0) {

            Log::channel('provisioning')->error(
                'SSH command execution failed',
                [
                    'exit_code' => $exitCode,
                    'timed_out' => $ssh->isTimeout(),
                ]
            );

            throw new RuntimeException(
                'Remote command failed. Exit code: ' .
                ($exitCode ?? 'unknown')
            );
        }

        return trim($output);
    }
}
