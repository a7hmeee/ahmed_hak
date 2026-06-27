<div>
    @if ($loading)
        <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-100">
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 animate-spin text-emerald-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                <span class="text-[11px] text-slate-400">جاري تحليل الصفحة...</span>
            </div>
        </div>
    @elseif ($hasData)
        <div class="rounded-xl border border-slate-200/60 overflow-hidden {{ $expanded ? 'bg-white' : 'bg-slate-50/50' }}">
            {{-- Toggle --}}
            <button wire:click="toggle"
                class="w-full flex items-center justify-between px-3 py-2 hover:bg-white transition cursor-pointer">
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 rounded-md bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                        <svg class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-700">ملخص AI</span>
                </div>
                <div class="flex items-center gap-2">
                    @if (isset($summary['score']))
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold tabular-nums
                            {{ match($summary['color'] ?? 'slate') {
                                'emerald' => 'bg-emerald-100 text-emerald-600',
                                'blue' => 'bg-blue-100 text-blue-600',
                                'amber' => 'bg-amber-100 text-amber-600',
                                'red' => 'bg-red-100 text-red-600',
                                default => 'bg-slate-100 text-slate-600',
                            } }}">
                            {{ $summary['score'] }}
                        </span>
                    @endif
                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 {{ $expanded ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
            </button>

            {{-- Content --}}
            @if ($expanded)
                <div class="px-3 pb-3 border-t border-slate-100">
                    <p class="text-xs text-slate-600 leading-relaxed mt-2">{{ $summary['text'] ?? '' }}</p>
                </div>
            @endif
        </div>
    @endif
</div>
