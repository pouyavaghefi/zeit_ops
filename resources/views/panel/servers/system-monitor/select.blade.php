@extends('panel.layouts.master')
@section('wrapper')
<div class="container-fluid" style="padding:28px;max-width:1180px;margin:0 auto">
    <h1>System Monitor</h1>
    <p class="text-muted">View read-only metrics from your registered VPSs over the verified management SSH connection.</p>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin-top:24px">
        @forelse($servers as $server)
            <div style="background:#fff;border:1px solid #dfe5f2;padding:22px;border-radius:12px">
                <h4>{{ $server['name'] }}</h4>
                <p>{{ $server['ip'] }} · {{ ucfirst($server['status']) }}</p>
                <a class="btn btn-primary" href="{{ route('panel.servers.system-monitor.index', ['serverId' => $server['id']]) }}">View metrics</a>
            </div>
        @empty
            <div class="alert alert-info">No registered servers found for this account.</div>
        @endforelse
    </div>
</div>
@endsection
