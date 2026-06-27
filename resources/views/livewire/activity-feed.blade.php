<div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
            <h3 class="text-sm font-semibold text-slate-800">آخر النشاطات</h3>
        </div>
        @if ($hasData)
            <span class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-medium border border-emerald-200/50">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                مباشر
            </span>
        @endif
    </div>

    @if ($hasData)
        <div class="space-y-1">
            @foreach ($activities as $activity)
                <div class="group flex items-start gap-3.5 p-2.5 rounded-xl hover:bg-slate-50 transition-all duration-150">
                    <div class="relative flex flex-col items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 ring-2 ring-emerald-50 shrink-0"></span>
                        @if (!$loop->last)
                            <div class="w-px flex-1 bg-slate-200 mt-1.5 group-hover:bg-emerald-200 transition-colors duration-150"></div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0 pb-3 {{ $loop->last ? '' : '' }}">
                        <p class="text-xs text-slate-600 leading-relaxed">
                            <span class="font-semibold text-slate-800">{{ $activity['user'] ?? 'شخص ما' }}</span>
                            {{ $activity['description'] }}
                        </p>
                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $activity['time'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="py-8 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
            <p class="text-sm text-slate-400">لا توجد نشاطات حديثة</p>
        </div>
    @endif
</div>
