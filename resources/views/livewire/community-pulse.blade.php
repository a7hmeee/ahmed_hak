<div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                </svg>
            </div>
            <h3 class="text-sm font-semibold text-slate-800">نبض المجتمع</h3>
        </div>
        @if ($hasData)
            <span class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-medium border border-emerald-200/50">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                مباشر
            </span>
        @endif
    </div>

    @if ($hasData)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @if ($mostUrgent)
                <div class="group relative p-3.5 rounded-xl bg-gradient-to-br from-red-50 to-red-50/50 border border-red-100 hover:border-red-200 hover:shadow-sm transition-all duration-200">
                    <div class="flex items-center gap-1.5 mb-1.5">
                        <span class="w-2 h-2 rounded-full bg-red-500 shadow-sm shadow-red-500/30"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-red-600">الأكثر إلحاحاً</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $mostUrgent['title'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $mostUrgent['user'] }} • {{ $mostUrgent['urgency'] }}</p>
                </div>
            @endif

            @if ($mostActiveCategory)
                <div class="group relative p-3.5 rounded-xl bg-gradient-to-br from-blue-50 to-blue-50/50 border border-blue-100 hover:border-blue-200 hover:shadow-sm transition-all duration-200">
                    <div class="flex items-center gap-1.5 mb-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-500 shadow-sm shadow-blue-500/30"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-blue-600">أكثر فئة نشاطاً</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-800">{{ $mostActiveCategory['category'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $mostActiveCategory['count'] }} عنصر نشط</p>
                </div>
            @endif

            @if ($recentActivity)
                <div class="group relative p-3.5 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-50/50 border border-emerald-100 hover:border-emerald-200 hover:shadow-sm transition-all duration-200">
                    <div class="flex items-center gap-1.5 mb-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/30"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-600">آخر نشاط</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $recentActivity['description'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $recentActivity['time'] }}{{ $recentActivity['user'] ? ' بواسطة '.$recentActivity['user'] : '' }}</p>
                </div>
            @endif

            @if ($recentlyResolved)
                <div class="group relative p-3.5 rounded-xl bg-gradient-to-br from-slate-50 to-slate-50/50 border border-slate-200 hover:border-slate-300 hover:shadow-sm transition-all duration-200">
                    <div class="flex items-center gap-1.5 mb-1.5">
                        <span class="w-2 h-2 rounded-full bg-slate-500 shadow-sm shadow-slate-500/30"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-600">تم الحل</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $recentlyResolved['title'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $recentlyResolved['time'] }}</p>
                </div>
            @endif
        </div>
    @else
        <div class="py-8 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                </svg>
            </div>
            <p class="text-sm text-slate-400">لا توجد بيانات نبض متاحة بعد</p>
        </div>
    @endif
</div>
