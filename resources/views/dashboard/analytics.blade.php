@extends('layouts.dashboard')

@section('content')
@php
    $latestPredictedAt = $predictionHistory?->first()?->predicted_at ?? null;
    $isAiDisconnected   = !$latestPredictedAt || $latestPredictedAt->diffInSeconds(now()) > 6;
@endphp
<div class="max-w-6xl mx-auto">

    <!-- Header -->
    <div class="mb-8 relative z-10">
        <h1 class="text-4xl font-extrabold text-zinc-900 mb-2 tracking-tight">AI Analytics</h1>
        <p class="text-zinc-500 font-medium">Real-time AI prediction history & crossing event analysis for Station 042.</p>
    </div>

    <!-- Live Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 relative z-10">

        <div class="bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-sm p-6">
            <h3 class="text-[10px] font-bold text-zinc-400 tracking-widest uppercase mb-3">Current AI Status</h3>
            <div id="ai-status-badge" class="inline-flex items-center gap-2 {{ $isAiDisconnected ? 'bg-zinc-100 text-zinc-500 border-zinc-300' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} border px-3 py-2 rounded-xl font-bold text-lg uppercase">
                <div class="w-3 h-3 {{ $isAiDisconnected ? 'bg-zinc-400' : 'bg-emerald-500 animate-pulse' }} rounded-full"></div>
                {{ $isAiDisconnected ? 'DISCONNECTED' : 'SAFE' }}
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-sm p-6">
            <h3 class="text-[10px] font-bold text-zinc-400 tracking-widest uppercase mb-3">AI Confidence</h3>
            <div class="flex items-baseline gap-1">
                <span id="ai-confidence" class="text-4xl font-extrabold {{ $isAiDisconnected ? 'text-zinc-300' : 'text-zinc-800' }}">{{ $isAiDisconnected ? '—' : '98.0' }}</span>
                <span class="text-zinc-500 font-medium">%</span>
            </div>
            <div class="w-full h-2 bg-zinc-100 rounded-full mt-3 overflow-hidden">
                <div id="ai-conf-bar" class="h-full {{ $isAiDisconnected ? 'bg-zinc-300' : 'bg-emerald-400' }} rounded-full transition-all duration-500" style="width: {{ $isAiDisconnected ? '0' : '98' }}%"></div>
            </div>
        </div>

        <div class="bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-sm p-6">
            <h3 class="text-[10px] font-bold text-zinc-400 tracking-widest uppercase mb-3">Total Predictions</h3>
            <span class="text-4xl font-extrabold text-zinc-800">{{ $predictionHistory?->count() ?? 0 }}</span>
            <p class="text-xs text-zinc-400 mt-2">Records shown (latest 20)</p>
        </div>
    </div>

    <!-- Danger Events Summary -->
    @php
        $dangerCount  = $predictionHistory?->where('crossing_status', 'danger')->count() ?? 0;
        $warningCount = $predictionHistory?->where('crossing_status', 'warning')->count() ?? 0;
        $safeCount    = $predictionHistory?->where('crossing_status', 'safe')->count() ?? 0;
        $total        = $predictionHistory?->count() ?? 1;
    @endphp
    <div class="grid grid-cols-3 gap-4 mb-8 relative z-10">
        <div class="bg-red-50 border border-red-100 rounded-2xl p-5 text-center">
            <div class="text-3xl font-black text-red-600">{{ $dangerCount }}</div>
            <div class="text-xs text-red-400 font-bold uppercase tracking-widest mt-1">DANGER Events</div>
            <div class="text-xs text-zinc-400 mt-1">{{ $total > 0 ? round($dangerCount/$total*100) : 0 }}% of total</div>
        </div>
        <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5 text-center">
            <div class="text-3xl font-black text-amber-600">{{ $warningCount }}</div>
            <div class="text-xs text-amber-400 font-bold uppercase tracking-widest mt-1">WARNING Events</div>
            <div class="text-xs text-zinc-400 mt-1">{{ $total > 0 ? round($warningCount/$total*100) : 0 }}% of total</div>
        </div>
        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-5 text-center">
            <div class="text-3xl font-black text-emerald-600">{{ $safeCount }}</div>
            <div class="text-xs text-emerald-400 font-bold uppercase tracking-widest mt-1">SAFE Readings</div>
            <div class="text-xs text-zinc-400 mt-1">{{ $total > 0 ? round($safeCount/$total*100) : 0 }}% of total</div>
        </div>
    </div>

    <!-- Prediction History Table -->
    <div class="bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-sm overflow-hidden relative z-10">
        <div class="p-6 border-b border-zinc-100 flex items-center justify-between">
            <h3 class="font-bold text-zinc-800">Prediction History</h3>
            <span class="text-xs text-zinc-400 font-mono">Latest {{ $predictionHistory?->count() ?? 0 }} records</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-[10px] font-bold text-zinc-400 tracking-widest uppercase">Timestamp</th>
                        <th class="text-left px-6 py-3 text-[10px] font-bold text-zinc-400 tracking-widest uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-[10px] font-bold text-zinc-400 tracking-widest uppercase">Confidence</th>
                        <th class="text-left px-6 py-3 text-[10px] font-bold text-zinc-400 tracking-widest uppercase">Train Detected</th>
                        <th class="text-left px-6 py-3 text-[10px] font-bold text-zinc-400 tracking-widest uppercase">Distance (km)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($predictionHistory ?? [] as $p)
                    @php $c = match($p->crossing_status) { 'danger'=>'red','warning'=>'amber',default=>'emerald' }; @endphp
                    <tr class="hover:bg-zinc-50 transition-colors">
                        <td class="px-6 py-3 font-mono text-zinc-500 text-xs">
                            {{ ($p->predicted_at ?? $p->created_at)?->format('d/m H:i:s') }}
                        </td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center gap-1 bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide">
                                <div class="w-1.5 h-1.5 bg-{{ $c }}-500 rounded-full"></div>
                                {{ strtoupper($p->crossing_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-16 h-1.5 bg-zinc-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-{{ $c }}-400 rounded-full" style="width: {{ $p->confidence }}%"></div>
                                </div>
                                <span class="font-bold text-zinc-700">{{ number_format($p->confidence, 1) }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-3">
                            <span class="font-bold {{ $p->is_train_detected ? 'text-red-600' : 'text-emerald-600' }}">
                                {{ $p->is_train_detected ? '✓ YES' : '— NO' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 font-mono text-zinc-500">{{ number_format($p->distance_km ?? 0, 4) }} km</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-zinc-400 text-sm">No predictions yet. Connect Arduino & Node-RED to start.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const AI_STALE_MS = 6000;

function setAiDisconnected() {
    const badge  = document.getElementById('ai-status-badge');
    const confEl = document.getElementById('ai-confidence');
    const confBar = document.getElementById('ai-conf-bar');

    badge.className = 'inline-flex items-center gap-2 bg-zinc-100 text-zinc-500 border border-zinc-300 px-3 py-2 rounded-xl font-bold text-lg uppercase';
    badge.innerHTML = '<div class="w-3 h-3 bg-zinc-400 rounded-full"></div>DISCONNECTED';
    confEl.innerText = '—';
    confBar.style.width = '0%';
    confBar.className = 'h-full bg-zinc-300 rounded-full transition-all duration-500';
}

function fetchAIData() {
    fetch('/api/v1/dashboard/latest')
        .then(r => r.json())
        .then(data => {
            if (!data.success) { setAiDisconnected(); return; }
            const pred = data.latestPrediction;

            const ageMs = pred?.predicted_at ? (new Date(data.server_time) - new Date(pred.predicted_at)) : Infinity;
            if (!pred || ageMs > AI_STALE_MS) { setAiDisconnected(); return; }

            const status = pred.crossing_status || 'safe';
            const conf   = parseFloat(pred.confidence || 98).toFixed(1);

            const badge = document.getElementById('ai-status-badge');
            const confEl = document.getElementById('ai-confidence');
            const confBar = document.getElementById('ai-conf-bar');

            confEl.innerText = conf;
            confBar.style.width = conf + '%';

            if (status === 'danger') {
                badge.className = 'inline-flex items-center gap-2 bg-red-50 text-red-700 border border-red-200 px-3 py-2 rounded-xl font-bold text-lg uppercase animate-pulse';
                badge.innerHTML = '<div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>DANGER';
                confBar.className = 'h-full bg-red-400 rounded-full transition-all duration-500';
            } else if (status === 'warning') {
                badge.className = 'inline-flex items-center gap-2 bg-amber-50 text-amber-700 border border-amber-200 px-3 py-2 rounded-xl font-bold text-lg uppercase';
                badge.innerHTML = '<div class="w-3 h-3 bg-amber-500 rounded-full animate-pulse"></div>WARNING';
                confBar.className = 'h-full bg-amber-400 rounded-full transition-all duration-500';
            } else {
                badge.className = 'inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-2 rounded-xl font-bold text-lg uppercase';
                badge.innerHTML = '<div class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></div>SAFE';
                confBar.className = 'h-full bg-emerald-400 rounded-full transition-all duration-500';
            }
        })
        .catch(() => setAiDisconnected());
}
document.addEventListener('DOMContentLoaded', () => {
    fetchAIData();
    setInterval(fetchAIData, 1500);
});
</script>
@endsection
