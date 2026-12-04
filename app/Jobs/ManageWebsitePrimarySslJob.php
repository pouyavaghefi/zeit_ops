<?php

namespace App\Jobs;

use App\Models\Website;
use App\Models\WebsitePrimarySsl;
use App\Services\Provisioning\ServerSshService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

final class ManageWebsitePrimarySslJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;
    public int $timeout = 600;
    public bool $failOnTimeout = true;

    public function __construct(public int $websiteId, public string $action)
    {
        $this->onQueue('deployments');
    }

    public function middleware(): array
    {
        $site = Website::find($this->websiteId);
        return $site ? [(new WithoutOverlapping('zeitops-server-' . $site->server_id))
            ->shared()->releaseAfter(45)->expireAfter(700)] : [];
    }

    public function handle(ServerSshService $servers): void
    {
        $site = Website::find($this->websiteId);
        $state = WebsitePrimarySsl::where('website_id', $this->websiteId)->first();
        if (!$site || !$state || $state->operation !== $this->action || !in_array($this->action, ['check', 'repair'], true)) return;

        try {
            $ssh = $servers->connect((string) $site->server_id, (int) $site->user_id);
            if ($servers->execute($ssh, 'id -un', 30) !== 'zeitops') {
                throw new RuntimeException('Unexpected VPS management identity.');
            }
            $domain = strtolower(rtrim((string) $site->domain, '.'));
            $args = [$this->action, (string) $site->id, $domain];
            $cmd = 'sudo -n /usr/local/libexec/zeitops/primary-ssl ' . implode(' ', array_map('escapeshellarg', $args));
            $output = $servers->execute($ssh, $cmd, $this->action === 'repair' ? 480 : 60);
            if (!preg_match('/^ZEITOPS_SSL_OK expires=(\d{4}-\d{2}-\d{2}|unknown)$/m', $output, $matches)) {
                throw new RuntimeException('VPS did not confirm working HTTPS and redirect.');
            }
            $state->update([
                'status' => 'ready', 'operation' => null, 'last_error' => null,
                'checked_at' => now(),
                'certificate_expires_at' => $matches[1] !== 'unknown' ? $matches[1] . ' 00:00:00' : null,
            ]);
        } catch (Throwable $e) {
            $message = 'SSL check or repair failed on the VPS. Verify DNS, port 80/443 access and the VPS SSL log.';
            // Avoid exposing raw SSH or Certbot output (which may reveal server internals).
            $state->update(['status' => 'failed', 'operation' => null, 'last_error' => $message, 'checked_at' => now()]);
            Log::channel('provisioning')->error('Primary SSL operation failed', [
                'website_id' => $this->websiteId, 'action' => $this->action,
                'exception_class' => get_class($e), 'message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function failed(?Throwable $e): void
    {
        WebsitePrimarySsl::where('website_id', $this->websiteId)->whereNotNull('operation')->update([
            'status' => 'failed', 'operation' => null,
            'last_error' => 'SSL worker failed or timed out. Inspect VPS SSL logs.', 'checked_at' => now(),
        ]);
    }
}
