<div class="space-y-4">
    {{-- Period Selector --}}
    <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-lg">
        @foreach (['today' => 'اليوم', 'week' => 'هذا الأسبوع', 'month' => 'هذا الشهر'] as $value => $label)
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
                <svg class="w-4 h-4 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                جاري تحميل الجدول الزمني...
            </div>
        </div>
    @elseif ($hasData)
        {{-- Summary --}}
        <div class="p-3 rounded-xl bg-indigo-50 border border-indigo-100">
            <p class="text-xs text-indigo-700 leading-relaxed">{{ $timeline['summary'] }}</p>
        </div>

        {{-- Timeline --}}
        <div class="relative">
            <div class="absolute top-0 bottom-0 right-4 w-px bg-slate-200"></div>

            <div class="space-y-1">
                @forelse ($timeline['events'] as $event)
                    <div class="relative flex items-start gap-3 pr-4 py-2">
                        {{-- Dot --}}
                        <div class="absolute right-[11px] top-3 w-2.5 h-2.5 rounded-full border-2 border-white z-10
                            {{ match($event['color']) {
                                'emerald' => 'bg-emerald-500',
                                'amber' => 'bg-amber-500',
                                'blue' => 'bg-blue-500',
                                'purple' => 'bg-purple-500',
                                'indigo' => 'bg-indigo-500',
                                default => 'bg-slate-400',
                            } }}"></div>

                        {{-- Content --}}
                        <div class="flex-1 mr-4 p-2.5 rounded-xl bg-white border border-slate-100 hover:border-slate-200 transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] font-medium text-slate-400 tabular-nums">{{ $event['time'] }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-medium
                                    {{ match($event['color']) {
                                        'emerald' => 'bg-emerald-50 text-emerald-600',
                                        'amber' => 'bg-amber-50 text-amber-600',
                                        'blue' => 'bg-blue-50 text-blue-600',
                                        'purple' => 'bg-purple-50 text-purple-600',
                                        'indigo' => 'bg-indigo-50 text-indigo-600',
                                        default => 'bg-slate-50 text-slate-600',
                                    } }}">
                                    {{ $event['type_label'] }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-700">{{ $event['description'] }}</p>
                            <p class="text-[10px] text-slate-400 mt-1">{{ $event['user'] }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-xs text-slate-400">لا توجد نشاطات في هذه الفترة</p>
                    </div>
                @endforelse
            </div>
        </div>
    @else
        <div class="text-center py-6">
            <p class="text-xs text-slate-400">لا توجد بيانات متاحة</p>
        </div>
    @endif
</div>
