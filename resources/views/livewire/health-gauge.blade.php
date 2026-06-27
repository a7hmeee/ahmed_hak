<div class="space-y-4">
    @if ($loading)
        <div class="flex items-center justify-center py-8">
            <div class="flex items-center gap-2 text-sm text-slate-400">
                <svg class="w-4 h-4 animate-spin text-emerald-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                جاري حساب الصحة...
            </div>
        </div>
    @elseif ($hasData)
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                </div>
                <h3 class="text-xs font-semibold text-slate-700">صحة المجتمع</h3>
            </div>
            <button wire:click="refresh" class="p-1 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" />
                </svg>
            </button>
        </div>

        {{-- Gauge --}}
        <div class="flex items-center justify-center py-4">
            <div class="relative w-32 h-32">
                <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e2e8f0" stroke-width="8" />
                    <circle cx="60" cy="60" r="50" fill="none"
                        stroke="{{ $health['color'] === 'emerald' ? '#10b981' : ($health['color'] === 'blue' ? '#3b82f6' : ($health['color'] === 'amber' ? '#f59e0b' : '#ef4444')) }}"
                        stroke-width="8" stroke-linecap="round"
                        stroke-dasharray="{{ ($health['score'] / 100) * 314 }} 314"
                        class="transition-all duration-1000 ease-out" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-2xl font-bold tabular-nums {{ $health['color'] === 'emerald' ? 'text-emerald-600' : ($health['color'] === 'blue' ? 'text-blue-600' : ($health['color'] === 'amber' ? 'text-amber-600' : 'text-red-600')) }}">
                        {{ $health['score'] }}
                    </span>
                    <span class="text-[10px] text-slate-400">/100</span>
                </div>
            </div>
        </div>

        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium border
                {{ $health['color'] === 'emerald' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($health['color'] === 'blue' ? 'bg-blue-50 text-blue-700 border-blue-200' : ($health['color'] === 'amber' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-red-50 text-red-700 border-red-200')) }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $health['color'] === 'emerald' ? 'bg-emerald-500' : ($health['color'] === 'blue' ? 'bg-blue-500' : ($health['color'] === 'amber' ? 'bg-amber-500' : 'bg-red-500')) }}"></span>
                {{ $health['status'] }}
            </span>
        </div>

        {{-- Breakdown --}}
        @if (!empty($health['breakdown']))
            <div class="space-y-2 pt-2">
                @foreach ($health['breakdown'] as $key => $value)
                    @php
                        $label = match($key) {
                            'resolution_rate' => 'معدل الحل',
                            'open_vs_resolved' => 'التوازن',
                            'service_coverage' => 'التغطية',
                            'critical_burden' => 'العبء الحرج',
                            'activity_level' => 'النشاط',
                            'opportunity_health' => 'الفرص',
                            default => $key,
                        };
                    @endphp
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] text-slate-500 w-16 shrink-0">{{ $label }}</span>
                        <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-700 {{ $value >= 70 ? 'bg-emerald-500' : ($value >= 40 ? 'bg-amber-500' : 'bg-red-500') }}"
                                 style="width: {{ $value }}%"></div>
                        </div>
                        <span class="text-[10px] text-slate-400 tabular-nums w-6 text-left">{{ $value }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <p class="text-[11px] text-slate-500 text-center leading-relaxed pt-1">{{ $health['explanation'] }}</p>
    @else
        <div class="text-center py-6">
            <p class="text-xs text-slate-400">لا توجد بيانات كافية</p>
        </div>
    @endif
</div>
