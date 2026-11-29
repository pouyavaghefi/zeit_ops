<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ServerMetricSnapshot;
use App\Services\Provisioning\ServerSystemMonitorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ServerSystemMonitorController extends Controller
{
    private function ownedServer(Request $request, string $serverId): array
    {
        abort_unless(Str::isUuid($serverId), 404);
        $file = storage_path("app/private/zeitops/servers/{$serverId}/server.json");
        abort_unless(File::isFile($file) && !is_link($file), 404);
        try {
            $data = json_decode(File::get($file), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            abort(404);
        }
        abort_unless(is_array($data)
            && (string) ($data['user_id'] ?? '') === (string) $request->user()->id
            && ($data['id'] ?? $data['server_id'] ?? null) === $serverId, 404);
        return $data;
    }

    public function select(Request $request): View
    {
        $directory = storage_path('app/private/zeitops/servers');
        $servers = collect();
        foreach (File::isDirectory($directory) ? File::directories($directory) : [] as $folder) {
            $id = basename($folder);
            if (!Str::isUuid($id)) continue;
            $file = $folder . '/server.json';
            if (!File::isFile($file) || is_link($file)) continue;
            try {
                $data = json_decode(File::get($file), true, 512, JSON_THROW_ON_ERROR);
            } catch (Throwable) { continue; }
            if (!is_array($data)
                || (string) ($data['user_id'] ?? '') !== (string) $request->user()->id
                || ($data['id'] ?? $data['server_id'] ?? null) !== $id) continue;
            $servers->push([
                'id' => $id,
                'name' => $data['name'] ?? $data['server_name'] ?? ('Server ' . substr($id, 0, 8)),
                'ip' => $data['ip'] ?? $data['ip_address'] ?? 'Unknown',
                'status' => $data['status'] ?? 'unknown',
            ]);
        }
        return view('panel.servers.system-monitor.select', compact('servers'));
    }

    public function index(Request $request, string $serverId): View
    {
        $server = $this->ownedServer($request, $serverId);
        $history = ServerMetricSnapshot::query()
            ->where('user_id', $request->user()->id)
            ->where('server_id', $serverId)
            ->latest('id')->limit(30)->get();
        $latest = $history->first();
        return view('panel.servers.system-monitor.index', compact('server', 'serverId', 'history', 'latest'));
    }

    public function refresh(Request $request, string $serverId, ServerSystemMonitorService $monitor): JsonResponse
    {
        $server = $this->ownedServer($request, $serverId);
        abort_unless(($server['status'] ?? null) === 'connected', 422, 'The server is not connected.');

        try {
            $metrics = $monitor->snapshot($serverId, (int) $request->user()->id);
            $record = ServerMetricSnapshot::create([
                'user_id' => $request->user()->id,
                'server_id' => $serverId,
                ...$metrics,
            ]);
            // Bounded per-server retention; only this user's snapshots are affected.
            $staleIds = ServerMetricSnapshot::query()
                ->where('user_id', $request->user()->id)
                ->where('server_id', $serverId)
                ->orderByDesc('id')->skip(288)->take(200)->pluck('id');
            if ($staleIds->isNotEmpty()) {
                ServerMetricSnapshot::whereIn('id', $staleIds)->delete();
            }
            return response()->json([
                'ok' => true,
                'checked_at' => $record->created_at->toIso8601String(),
                'metrics' => $metrics,
            ]);
        } catch (Throwable $e) {
            Log::warning('System monitor refresh failed', [
                'server_id' => $serverId,
                'user_id' => $request->user()->id,
                'exception_class' => get_class($e),
            ]);
            return response()->json([
                'ok' => false,
                'message' => 'Unable to retrieve server metrics. Verify management SSH and the read-only VPS helper.',
            ], 503);
        }
    }
}
