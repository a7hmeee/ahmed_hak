<div class="space-y-6 md:space-y-8">
    {{-- Hero Section --}}
    @if ($hasData)
        <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-700 to-slate-800 rounded-2xl shadow-xl shadow-emerald-500/10">
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px), radial-gradient(circle at 75% 75%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
            <div class="absolute top-0 left-0 w-96 h-96 bg-emerald-400/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-emerald-300/10 rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>
            <div class="relative p-6 md:p-8 lg:p-10">
                <div class="flex items-start justify-between">
                    <div class="space-y-2 max-w-2xl">
                        <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white tracking-tight">مجتمعك نابض بالحياة</h1>
                        <p class="text-emerald-200/80 text-sm md:text-base leading-relaxed">{{ $subtitle }}</p>
                    </div>
                    <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 text-xs font-medium text-white backdrop-blur-sm border border-white/10">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        مباشر
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="relative overflow-hidden bg-gradient-to-br from-slate-100 to-slate-200 rounded-2xl border border-slate-200/60 p-8 md:p-10 text-center">
            <div class="max-w-sm mx-auto">
                <div class="w-16 h-16 rounded-2xl bg-white shadow-sm border border-slate-200 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582" />
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-700 mb-1">مجتمعك ينتظرك</h2>
                <p class="text-sm text-slate-500">{{ $subtitle }}</p>
            </div>
        </div>
    @endif

    {{-- AI Summary --}}
    <livewire:ai-summary page="dashboard" wire:key="summary-{{ now()->timestamp }}" />

    {{-- KPI Cards --}}
    <div>
        <div class="flex items-center gap-2 mb-4">
            <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-widest">نظرة سريعة</h2>
            @if ($hasData)
                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-medium border border-emerald-200/50">مباشر</span>
            @endif
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-3 md:gap-4">
            <a href="{{ route('services') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-emerald-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center group-hover:scale-110 group-hover:from-emerald-100 group-hover:to-emerald-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($servicesCount) }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">الخدمات النشطة</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>

            <a href="{{ route('requests') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-amber-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center group-hover:scale-110 group-hover:from-amber-100 group-hover:to-amber-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($requestsCount) }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">الطلبات المفتوحة</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-amber-400 to-amber-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>

            <a href="{{ route('opportunities') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-blue-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:scale-110 group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($opportunitiesCount) }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">الفرص المتاحة</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>

            <a href="{{ route('events') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-purple-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center group-hover:scale-110 group-hover:from-purple-100 group-hover:to-purple-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($eventsTodayCount) }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">فعاليات اليوم</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>

            <a href="{{ route('events') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-rose-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-50 to-rose-100 flex items-center justify-center group-hover:scale-110 group-hover:from-rose-100 group-hover:to-rose-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($registrationsCount) }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">تسجيلات الفعاليات</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-rose-400 to-rose-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>

            <a href="{{ route('opportunities') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-cyan-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-50 to-cyan-100 flex items-center justify-center group-hover:scale-110 group-hover:from-cyan-100 group-hover:to-cyan-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($applicationsCount) }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">تقديم على فرص</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-cyan-400 to-cyan-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>

            <a href="{{ route('services') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-amber-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center group-hover:scale-110 group-hover:from-amber-100 group-hover:to-amber-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($ratingsCount) }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium">التقييمات</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-amber-400 to-amber-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>

            <a href="{{ route('services') }}" class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:border-sky-200/80 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-50 to-sky-100 flex items-center justify-center group-hover:scale-110 group-hover:from-sky-100 group-hover:to-sky-200 transition-all duration-200">
                        <svg class="w-5 h-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($avgRating, 1) }}</span>
                    </div>
                </div>
                <p class="text-xs text-slate-500 font-medium">متوسط التقييم</p>
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-sky-400 to-sky-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-right"></div>
            </a>
        </div>
    </div>

    {{-- AI Cards --}}
    <livewire:dashboard-ai-cards wire:key="ai-{{ now()->timestamp }}" />

    {{-- Lower grid: Community Pulse + Map Preview + Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 md:gap-6">
        <div class="lg:col-span-2 space-y-5 md:space-y-6">
            <livewire:community-pulse wire:key="pulse-{{ now()->timestamp }}" />
            <livewire:community-map wire:key="map-{{ now()->timestamp }}" />
        </div>
        <div class="space-y-5 md:space-y-6">
            <livewire:activity-feed wire:key="feed-{{ now()->timestamp }}" />
        </div>
    </div>
</div>
