<div class="space-y-4">
    @if ($loading)
        <div class="flex items-center justify-center py-8">
            <div class="flex items-center gap-2 text-sm text-slate-400">
                <svg class="w-4 h-4 animate-spin text-amber-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                جاري تحليل التنبيهات...
            </div>
        </div>
    @elseif ($hasData)
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <h3 class="text-xs font-semibold text-slate-700">تنبيهات ذكية</h3>
                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-600 text-[10px] font-medium border border-amber-200/50">
                    {{ $alertCount }}
                </span>
            </div>
            <button wire:click="refresh" class="p-1 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" />
                </svg>
            </button>
        </div>

        <div class="space-y-2">
            @foreach ($alerts as $alert)
                <div class="group p-3 rounded-xl border transition-all duration-200
                    {{ $alert['color'] === 'red' ? 'bg-red-50/50 border-red-200/60 hover:border-red-300' : 'bg-amber-50/50 border-amber-200/60 hover:border-amber-300' }}">
                    <div class="flex items-start gap-2.5">
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0 mt-0.5
                            {{ $alert['color'] === 'red' ? 'bg-red-100' : 'bg-amber-100' }}">
                            @if ($alert['type'] === 'critical_requests')
                                <svg class="w-3.5 h-3.5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" />
                                </svg>
                            @elseif ($alert['type'] === 'service_shortage')
                                <svg class="w-3.5 h-3.5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            @else
                                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" />
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-slate-800">{{ $alert['title'] }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">{{ $alert['description'] }}</p>
                        </div>
                        <span class="shrink-0 px-1.5 py-0.5 rounded text-[9px] font-bold tabular-nums
                            {{ $alert['color'] === 'red' ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-600' }}">
                            {{ $alert['severity'] }}
                        </span>
                    </div>
                    @if (!empty($alert['action']))
                        <div class="mt-2 ml-8">
                            <button class="text-[10px] font-medium text-emerald-600 hover:text-emerald-700 transition cursor-pointer">
                                {{ $alert['action'] }} →
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-6">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center mx-auto mb-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-xs text-slate-400">لا توجد تنبيهات حالياً</p>
        </div>
    @endif
</div>
