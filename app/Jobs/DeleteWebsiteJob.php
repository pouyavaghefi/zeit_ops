<?php

namespace App\Jobs;

use App\Models\Website;
use App\Services\Provisioning\ServerSshService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

final class DeleteWebsiteJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;
    public int $timeout = 600;
    public bool $failOnTimeout = true;

    public function __construct(public int $websiteId, public bool $purgeData)
    {
        $this->onQueue('deployments');
    }

    public function middleware(): array
    {
        $site = Website::find($this->websiteId);
        return $site ? [(new WithoutOverlapping('zeitops-server-' . $site->server_id))
            ->shared()->releaseAfter(30)->expireAfter(700)] : [];
    }

    public function handle(ServerSshService $servers): void
    {
        $site = Website::find($this->websiteId);
        if (!$site || $site->status !== 'deleting') return;

        try {
            $ssh = $servers->connect((string) $site->server_id, (int) $site->user_id);
            if ($servers->execute($ssh, 'id -un', 30) !== 'zeitops') {
                throw new RuntimeException('Unexpected remote management user.');
            }
            // Fixed helper path, validated args. The helper verifies site ID/domain ownership.
            $args = [(string) $site->id, strtolower($site->domain), $this->purgeData ? 'purge' : 'archive'];
            $cmd = 'sudo -n /usr/local/libexec/zeitops/delete-site ' . implode(' ', array_map('escapeshellarg', $args));
            // Don't put raw output in the panel/logs: it might include server internals.
            $out = $servers->execute($ssh, $cmd, 480);
            if (!str_contains($out, 'ZEITOPS_DELETE_OK:')) {
                throw new RuntimeException('Remote helper did not confirm site retirement.');
            }
            // Commit panel deletion only after successful remote deprovisioning.
            $site->delete();
            Log::channel('provisioning')->info('Website removed after remote resource cleanup', [
                'website_id' => $this->websiteId, 'data_purged' => $this->purgeData,
            ]);
        } catch (Throwable $e) {
            $site->update(['status' => 'delete_failed']);
            Log::channel('provisioning')->error('Remote website deletion failed; registration retained', [
                'website_id' => $site->id,
                'reason' => $e instanceof RuntimeException ? $e->getMessage() : 'Unexpected failure',
            ]);
            throw $e;
        }
    }

    public function failed(?Throwable $e): void
    {
        Website::whereKey($this->websiteId)->where('status', 'deleting')->update(['status' => 'delete_failed']);
    }
}
