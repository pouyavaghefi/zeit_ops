@extends('panel.layouts.master')
@section('wrapper')
@php
    $serverName = $server['name'] ?? $server['server_name'] ?? 'Registered VPS';
    $serverIp = $server['ip'] ?? $server['ip_address'] ?? '';
    $fmtBytes = fn ($v) => $v === null ? '—' : number_format((float) $v / 1073741824, 2) . ' GiB';
    $memoryPct = $latest && $latest->memory_total_bytes ? round(100 * $latest->memory_used_bytes / $latest->memory_total_bytes, 1) : null;
    $diskPct = $latest && $latest->disk_total_bytes ? round(100 * $latest->disk_used_bytes / $latest->disk_total_bytes, 1) : null;
@endphp
<div class="container-fluid" style="padding:28px;max-width:1240px;margin:0 auto">
    <a href="{{ route('panel.servers.system-monitor.select') }}" class="text-muted">&larr; All monitored servers</a>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin:15px 0 25px">
        <div>
            <h1 style="margin-bottom:4px">System Monitor</h1>
            <div class="text-muted">{{ $serverName }} · {{ $serverIp }} · Read-only</div>
        </div>
        <button id="monitor-refresh" type="button" class="btn btn-primary" @disabled(($server['status'] ?? '') !== 'connected')>Refresh metrics</button>
    </div>
    <div id="monitor-feedback" role="status" aria-live="polite" class="text-muted" style="margin-bottom:14px">
        @if($latest) Last recorded check: {{ $latest->created_at->format('Y-m-d H:i:s') }} UTC @else No metrics recorded yet. Click Refresh metrics. @endif
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px">
        @foreach([
            ['CPU usage','cpu', $latest ? number_format($latest->cpu_percent,1).'%' : '—', $latest?->cpu_percent],
            ['Memory','memory', $memoryPct !== null ? $memoryPct.'%' : '—', $memoryPct],
            ['Disk /','disk', $diskPct !== null ? $diskPct.'%' : '—', $diskPct],
            ['Uptime','uptime', $latest ? floor($latest->uptime_seconds / 86400).' days' : '—', null],
            ['Load average (1 min)','load', $latest ? number_format($latest->load_1, 2) : '—', null],
            ['Network received','rx', $latest ? $fmtBytes($latest->net_received_bytes) : '—', null],
            ['Network sent','tx', $latest ? $fmtBytes($latest->net_sent_bytes) : '—', null],
        ] as $metric)
            <div style="border:1px solid #dfe5f2;border-radius:12px;padding:20px;background:#fff">
                <div class="text-muted" style="font-size:13px">{{ $metric[0] }}</div>
                <div id="metric-{{ $metric[1] }}" style="font-size:25px;font-weight:700;margin:8px 0">{{ $metric[2] }}</div>
                @if($metric[3] !== null)
                    <div style="height:8px;background:#e8eefb;border-radius:8px;overflow:hidden">
                        <div id="bar-{{ $metric[1] }}" style="width:{{ min(100,max(0,$metric[3])) }}%;height:100%;background:#3565e8"></div>
                    </div>
                @elseif(in_array($metric[1],['cpu','memory','disk'],true))
                    <div style="height:8px;background:#e8eefb;border-radius:8px;overflow:hidden"><div id="bar-{{ $metric[1] }}" style="width:0%;height:100%;background:#3565e8"></div></div>
                @endif
            </div>
        @endforeach
    </div>
    <section style="background:#fff;border:1px solid #dfe5f2;border-radius:12px;padding:22px;margin-top:22px">
        <h3>Service status</h3>
        <p class="text-muted">A fixed read-only list of common services, not a service control panel.</p>
        <div id="service-status" style="display:flex;flex-wrap:wrap;gap:10px">
            @forelse(($latest?->services ?? []) as $name => $status)
                <span class="badge bg-light text-dark" style="padding:8px">{{ $name }}: {{ $status }}</span>
            @empty
                <span class="text-muted">No data yet.</span>
            @endforelse
        </div>
    </section>
    <section style="background:#fff;border:1px solid #dfe5f2;border-radius:12px;padding:22px;margin-top:22px">
        <h3>Recent snapshots</h3>
        <p class="text-muted">History is created when Refresh metrics is used. Network values are cumulative counters since boot, not network speed.</p>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Recorded (UTC)</th><th>CPU</th><th>RAM</th><th>Disk</th><th>Load (1m)</th></tr></thead>
                <tbody id="monitor-history">
                @forelse($history as $item)
                    <tr><td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td><td>{{ $item->cpu_percent }}%</td>
                        <td>{{ $item->memory_total_bytes ? round(100*$item->memory_used_bytes/$item->memory_total_bytes,1) : '—' }}%</td>
                        <td>{{ $item->disk_total_bytes ? round(100*$item->disk_used_bytes/$item->disk_total_bytes,1) : '—' }}%</td>
                        <td>{{ $item->load_1 }}</td></tr>
                @empty
                    <tr id="monitor-empty-row"><td colspan="5" class="text-muted">No snapshots recorded.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
<script>
(() => {
    const button = document.getElementById('monitor-refresh');
    const feedback = document.getElementById('monitor-feedback');
    const url = @json(route('panel.servers.system-monitor.refresh', ['serverId' => $serverId]));
    const token = @json(csrf_token());
    const set = (key, value) => { const el = document.getElementById('metric-' + key); if (el) el.textContent = value; };
    const bar = (key, value) => { const el = document.getElementById('bar-' + key); if (el) el.style.width = Math.max(0, Math.min(100, value)) + '%'; };
    const gib = bytes => (bytes / (1024 ** 3)).toFixed(2) + ' GiB';
    if (!button) return;
    button.addEventListener('click', async () => {
        button.disabled = true;
        feedback.textContent = 'Reading remote metrics…';
        try {
            const res = await fetch(url, {method:'POST', credentials:'same-origin', headers:{'Accept':'application/json','X-CSRF-TOKEN':token}});
            const data = await res.json();
            if (!res.ok || !data.ok) throw new Error(data.message || 'Remote metrics unavailable');
            const m = data.metrics;
            const memory = 100*m.memory_used_bytes/m.memory_total_bytes;
            const disk = 100*m.disk_used_bytes/m.disk_total_bytes;
            set('cpu', m.cpu_percent.toFixed(1)+'%'); bar('cpu',m.cpu_percent);
            set('memory',memory.toFixed(1)+'%'); bar('memory',memory);
            set('disk',disk.toFixed(1)+'%'); bar('disk',disk);
            set('uptime',Math.floor(m.uptime_seconds/86400)+' days');
            set('load',m.load_1.toFixed(2));
            set('rx',gib(m.net_received_bytes)); set('tx',gib(m.net_sent_bytes));
            const services = document.getElementById('service-status');
            services.replaceChildren();
            Object.entries(m.services).forEach(([name,status]) => {
                const node = document.createElement('span');
                node.className = 'badge bg-light text-dark';
                node.style.padding = '8px';
                node.textContent = name+': '+status;
                services.appendChild(node);
            });
            const history = document.getElementById('monitor-history');
            document.getElementById('monitor-empty-row')?.remove();
            const tr = document.createElement('tr');
            const at = new Date(data.checked_at);
            const values = [at.toISOString().slice(0,19).replace('T',' '),m.cpu_percent.toFixed(1)+'%',memory.toFixed(1)+'%',disk.toFixed(1)+'%',m.load_1.toFixed(2)];
            values.forEach(value=>{const td = document.createElement('td');td.textContent=value;tr.appendChild(td);});
            history.prepend(tr);
            while (history.children.length > 30) history.lastElementChild.remove();
            feedback.textContent = 'Updated: '+at.toISOString().slice(0,19).replace('T',' ')+' UTC';
        } catch (e) { feedback.textContent = e.message || 'Unable to refresh metrics.'; }
        finally { button.disabled = false; }
    });
    // Poll only while this management page is open; no global scheduler needed.
    if (!button.disabled) {
        button.click();
        window.setInterval(() => { if (!document.hidden && !button.disabled) button.click(); }, 60000);
    }
})();
</script>
@endsection
