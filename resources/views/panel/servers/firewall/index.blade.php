@extends('panel.layouts.master')
@section('wrapper')
<div style="padding:28px;max-width:1220px;margin:0 auto">
    <a href="{{ route('panel.servers.firewall.select') }}">&larr; All servers</a>
    <h1 style="margin-top:16px">Firewall &amp; Security</h1>
    <p class="text-muted">{{ $server['name'] ?? $server['server_name'] ?? $serverId }} &middot; {{ $server['ip'] ?? $server['ip_address'] ?? '' }}</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @if($remoteError)<div class="alert alert-warning">{{ $remoteError }}</div>@endif
    <div class="alert alert-info">This panel never enables/disables UFW, changes default policies, or modifies SSH ports. Verify SSH and web access before enabling UFW manually through the VPS recovery console.</div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin:18px 0">
        <section style="padding:20px;background:#fff;border:1px solid #dde4ee;border-radius:12px">
            <h4>UFW firewall</h4>
            <strong>{{ $remote ? (($remote['ufw_active'] ?? false) ? 'Active' : 'Inactive') : 'Unavailable' }}</strong>
        </section>
        <section style="padding:20px;background:#fff;border:1px solid #dde4ee;border-radius:12px">
            <h4>Fail2ban</h4>
            <strong>{{ $remote ? (($remote['fail2ban_active'] ?? false) ? 'Running' : 'Not running') : 'Unavailable' }}</strong>
        </section>
        <section style="padding:20px;background:#fff;border:1px solid #dde4ee;border-radius:12px">
            <h4>SSH password authentication</h4>
            <strong>{{ $remote['sshd']['passwordauthentication'] ?? 'Unknown' }}</strong>
        </section>
        <section style="padding:20px;background:#fff;border:1px solid #dde4ee;border-radius:12px">
            <h4>SSH root login</h4>
            <strong>{{ $remote['sshd']['permitrootlogin'] ?? 'Unknown' }}</strong>
        </section>
    </div>
    <section style="background:#fff;border:1px solid #dde4ee;border-radius:12px;padding:24px;margin:22px 0">
        <h3>Current firewall status (live)</h3>
        @if($remote)
            <pre style="max-height:360px;overflow:auto;background:#f6f7fb;padding:16px;border-radius:8px;white-space:pre-wrap">{{ $remote['ufw_status'] ?? '' }}</pre>
        @else
            <p class="text-muted">Remote status unavailable.</p>
        @endif
    </section>
    <section style="background:#fff;border:1px solid #dde4ee;border-radius:12px;padding:24px;margin:22px 0">
        <h3>Add a managed allow rule</h3>
        <p>Only TCP/UDP ports 1024–65535 are supported. UFW must already be active, and the configured SSH port is protected. Rules expose the selected port to the public internet.</p>
        <form method="POST" action="{{ route('panel.servers.firewall.store', ['serverId'=>$serverId]) }}">
            @csrf
            <div class="form-group" style="margin-bottom:14px"><label>Rule label</label><input class="form-control" name="label" maxlength="100" required value="{{ old('label') }}" placeholder="Application API" /></div>
            <div class="form-group" style="margin-bottom:14px"><label>Port</label><input class="form-control" type="number" name="port" min="1024" max="65535" required value="{{ old('port') }}" /></div>
            <div class="form-group" style="margin-bottom:14px"><label>Protocol</label><select class="form-control" name="protocol"><option value="tcp">TCP</option><option value="udp" @selected(old('protocol')==='udp')>UDP</option></select></div>
            <label style="display:block;margin:16px 0"><input type="checkbox" name="confirm" value="1" required> I understand that this opens the port publicly and that I have reviewed the server's firewall policy.</label>
            <button type="submit" class="btn btn-primary" @disabled(!$remote || !($remote['ufw_active'] ?? false))>Add allow rule</button>
        </form>
    </section>
    <section style="background:#fff;border:1px solid #dde4ee;border-radius:12px;padding:24px">
        <h3>ZeitOps managed rules</h3>
        <div style="overflow-x:auto"><table class="table table-striped"><thead><tr><th>Label</th><th>Port</th><th>Protocol</th><th>Status</th><th>Action</th></tr></thead><tbody>
            @forelse($rules as $rule)
                <tr>
                    <td>{{ $rule->label }}</td><td>{{ $rule->port }}</td><td>{{ strtoupper($rule->protocol) }}</td><td>{{ $rule->status }}</td>
                    <td>@if($rule->status==='active')<form method="POST" action="{{ route('panel.servers.firewall.destroy', ['serverId'=>$serverId,'rule'=>$rule->id]) }}" onsubmit="return confirm('Remove this managed allow rule? This may interrupt application traffic.')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Remove</button></form>@else — @endif</td>
                </tr>
            @empty <tr><td colspan="5">No managed firewall rules yet.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
