<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ServerFirewallRule;
use App\Services\Provisioning\ServerFirewallService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ServerFirewallController extends Controller
{
    private function ownedServer(Request $request, string $serverId): array
    {
        abort_unless(Str::isUuid($serverId), 404);
        $path = storage_path("app/private/zeitops/servers/{$serverId}/server.json");
        abort_unless(File::isFile($path) && !is_link($path), 404);
        try {
            $server = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            abort(404);
        }
        abort_unless(is_array($server)
            && (string) ($server['user_id'] ?? '') === (string) $request->user()->id
            && ($server['id'] ?? $server['server_id'] ?? null) === $serverId, 404);
        return $server;
    }

    public function select(Request $request): View
    {
        $servers = collect();
        $directory = storage_path('app/private/zeitops/servers');
        foreach (File::isDirectory($directory) ? File::directories($directory) : [] as $folder) {
            $id = basename($folder);
            if (!Str::isUuid($id)) continue;
            $path = $folder . '/server.json';
            if (!File::isFile($path) || is_link($path)) continue;
            try {
                $data = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
            } catch (Throwable) { continue; }
            if (!is_array($data) || (string) ($data['user_id'] ?? '') !== (string) $request->user()->id) continue;
            $servers->push([
                'id' => $id,
                'name' => $data['name'] ?? $data['server_name'] ?? ('Server ' . substr($id, 0, 8)),
                'ip' => $data['ip'] ?? $data['ip_address'] ?? 'Unknown',
                'status' => $data['status'] ?? 'unknown',
            ]);
        }
        return view('panel.servers.firewall.select', compact('servers'));
    }

    public function index(Request $request, string $serverId, ServerFirewallService $service): View
    {
        $server = $this->ownedServer($request, $serverId);
        $rules = ServerFirewallRule::query()->where('user_id', $request->user()->id)
            ->where('server_id', $serverId)->latest('id')->get();
        $remote = null;
        $remoteError = null;
        try {
            $remote = $service->status($serverId, (int) $request->user()->id);
        } catch (Throwable $e) {
            $remoteError = 'Could not retrieve live firewall status. Check the helper installation and SSH connection.';
            Log::warning('Firewall status failed', ['server_id'=>$serverId, 'error_class'=>get_class($e)]);
        }
        return view('panel.servers.firewall.index', compact('server', 'serverId', 'rules', 'remote', 'remoteError'));
    }

    public function store(Request $request, string $serverId, ServerFirewallService $service): RedirectResponse
    {
        $server = $this->ownedServer($request, $serverId);
        abort_unless(($server['status'] ?? null) === 'connected', 422);
        $data = $request->validate([
            'port' => ['required','integer','between:1024,65535'],
            'protocol' => ['required','in:tcp,udp'],
            'label' => ['required','string','max:100'],
            'confirm' => ['required','accepted'],
        ]);
        $port = (int) $data['port'];
        $sshPort = (int) ($server['port'] ?? 22);
        if ($port === $sshPort) {
            return back()->withErrors(['port' => 'The configured SSH port cannot be managed here.']);
        }
        if (ServerFirewallRule::where('server_id', $serverId)->where('port', $port)
            ->where('protocol', $data['protocol'])->whereIn('status',['pending','active','error'])->exists()) {
            return back()->withErrors(['port' => 'This port/protocol already has a managed rule.']);
        }
        $record = ServerFirewallRule::create([
            'user_id' => $request->user()->id, 'server_id'=>$serverId,
            'port'=>$port, 'protocol'=>$data['protocol'], 'label'=>$data['label'], 'status'=>'pending',
        ]);
        try {
            $service->add($serverId, (int) $request->user()->id, $record->id, $port, $data['protocol']);
            $record->update(['status'=>'active','installed_at'=>now(),'last_error'=>null]);
            Log::info('Managed firewall allow rule added', ['server_id'=>$serverId,'rule_id'=>$record->id,'user_id'=>$request->user()->id]);
            return redirect()->route('panel.servers.firewall.index', compact('serverId'))
                ->with('success', 'Firewall allow rule installed.');
        } catch (Throwable $e) {
            $record->update(['status'=>'error','last_error'=>'Remote firewall update could not be verified']);
            Log::warning('Firewall rule installation failed', ['server_id'=>$serverId,'rule_id'=>$record->id,'error_class'=>get_class($e)]);
            return back()->withErrors(['firewall'=>'Could not verify the rule. Inspect live UFW status before retrying.']);
        }
    }

    public function destroy(Request $request, string $serverId, int $rule, ServerFirewallService $service): RedirectResponse
    {
        $this->ownedServer($request, $serverId);
        $record = ServerFirewallRule::where('user_id', $request->user()->id)
            ->where('server_id', $serverId)->findOrFail($rule);
        abort_unless($record->status === 'active', 422);
        try {
            $service->remove($serverId, (int) $request->user()->id, $record->id, $record->port, $record->protocol);
            $record->update(['status'=>'removed','removed_at'=>now(),'last_error'=>null]);
            Log::info('Managed firewall allow rule removed', ['server_id'=>$serverId,'rule_id'=>$record->id,'user_id'=>$request->user()->id]);
            return redirect()->route('panel.servers.firewall.index', compact('serverId'))
                ->with('success','Managed firewall rule removed.');
        } catch (Throwable $e) {
            Log::warning('Firewall rule removal failed',['server_id'=>$serverId,'rule_id'=>$record->id,'error_class'=>get_class($e)]);
            return back()->withErrors(['firewall'=>'Unable to confirm removal. The rule remains recorded as active.']);
        }
    }
}
