<div class="space-y-4">
    {{-- Period Selector --}}
    <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-lg">
        @foreach (['morning' => 'صباح', 'evening' => 'مساء', 'weekly' => 'أسبوعي', 'monthly' => 'شهري'] as $value => $label)
            <button wire:click="setPeriod('{{ $value }}')"
                class="flex-1 px-3 py-1.5 rounded-md text-[11px] font-medium transition-all duration-150 cursor-pointer
                    {{ $period === $value ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    @if ($loading)
        <div class="flex items-center justify-center py-8">
            <div class="flex items-center gap-2 text-sm text-slate-400">
                <svg class="w-4 h-4 animate-spin text-emerald-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                جاري إعداد الملخص...
            </div>
        </div>
    @elseif ($hasData)
        {{-- Summary Text --}}
        <div class="p-4 rounded-xl bg-gradient-to-br from-emerald-50 to-blue-50 border border-emerald-100/60">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <h3 class="text-xs font-semibold text-slate-700">الملخص</h3>
            </div>
            <p class="text-sm text-slate-700 leading-relaxed">{{ $briefing['summary_ar'] ?? 'لا يوجد ملخص متاح' }}</p>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 gap-2">
            @if (isset($briefing['open_requests']))
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <p class="text-[10px] text-slate-400">طلبات مفتوحة</p>
                    <p class="text-lg font-bold text-slate-800 tabular-nums">{{ $briefing['open_requests'] ?? 0 }}</p>
                </div>
            @endif
            @if (isset($briefing['active_services']))
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <p class="text-[10px] text-slate-400">خدمات نشطة</p>
                    <p class="text-lg font-bold text-slate-800 tabular-nums">{{ $briefing['active_services'] ?? 0 }}</p>
                </div>
            @endif
            @if (isset($briefing['active_opportunities']))
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <p class="text-[10px] text-slate-400">فرص نشطة</p>
                    <p class="text-lg font-bold text-slate-800 tabular-nums">{{ $briefing['active_opportunities'] ?? 0 }}</p>
                </div>
            @endif
            @if (isset($briefing['upcoming_events']))
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <p class="text-[10px] text-slate-400">فعاليات قادمة</p>
                    <p class="text-lg font-bold text-slate-800 tabular-nums">{{ $briefing['upcoming_events'] ?? 0 }}</p>
                </div>
            @endif
            @if (isset($briefing['total_activities']))
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <p class="text-[10px] text-slate-400">الأنشطة</p>
                    <p class="text-lg font-bold text-slate-800 tabular-nums">{{ $briefing['total_activities'] ?? 0 }}</p>
                </div>
            @endif
            @if (isset($briefing['new_requests']))
                <div class="p-3 rounded-xl bg-white border border-slate-100">
                    <p class="text-[10px] text-slate-400">طلبات جديدة</p>
                    <p class="text-lg font-bold text-slate-800 tabular-nums">{{ $briefing['new_requests'] ?? 0 }}</p>
                </div>
            @endif
        </div>

        <button wire:click="refresh" class="w-full py-2 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-500 hover:bg-slate-100 transition cursor-pointer">
            تحديث الملخص
        </button>
    @else
        <div class="text-center py-6">
            <p class="text-xs text-slate-400">لا توجد بيانات كافية لإنشاء ملخص</p>
        </div>
    @endif
</div>
