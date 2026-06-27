<div class="space-y-16 md:space-y-20 pb-16 md:pb-20">
    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="fixed top-20 left-1/2 -translate-x-1/2 z-50 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-3 text-sm font-medium shadow-xl shadow-emerald-500/10 max-w-md w-full mx-4">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="fixed top-20 left-1/2 -translate-x-1/2 z-50 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-6 py-3 text-sm font-medium shadow-xl shadow-red-500/10 max-w-md w-full mx-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- ═══ HERO ═══ --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-700 to-slate-800">
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px), radial-gradient(circle at 75% 75%, white 1px, transparent 1px); background-size: 50px 50px;"></div>
        <div class="absolute top-0 -left-40 w-80 h-80 bg-emerald-400/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 -right-40 w-96 h-96 bg-emerald-300/15 rounded-full blur-3xl"></div>

        <div class="relative w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-28">
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-white/80 text-xs font-medium mb-6 backdrop-blur-sm border border-white/10">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    منصة المجتمع الحية
                </div>
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight mb-5">
                    مجتمعك<br>
                    <span class="text-emerald-300">نابض بالحياة</span>
                </h1>
                <p class="text-lg md:text-xl text-emerald-100/80 max-w-xl mx-auto leading-relaxed mb-8">
                    خدمات، فرص، فعاليات، وطلبات — كل ما يحدث في مجتمعك في مكان واحد. تفاعل الآن.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white text-emerald-700 font-bold text-sm hover:bg-emerald-50 transition-all duration-200 shadow-xl shadow-emerald-900/20 hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                            ملفي الشخصي
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white text-emerald-700 font-bold text-sm hover:bg-emerald-50 transition-all duration-200 shadow-xl shadow-emerald-900/20 hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                            انضم إلى مجتمعك الآن
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white/10 text-white font-semibold text-sm hover:bg-white/15 transition-all duration-200 backdrop-blur-sm border border-white/10">
                            تسجيل الدخول
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- ═══ HEALTH SCORE + STATS ═══ --}}
    <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10">
        @php $health = $this->healthScore; $stats = $this->stats; @endphp
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-900/5 border border-slate-100 p-6 md:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-1 flex flex-col items-center justify-center p-4 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100/50">
                    <div class="relative w-28 h-28 mb-3">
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
                            <span class="text-[9px] text-slate-400">/100</span>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-slate-800">صحة المجتمع</p>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium mt-1 {{ $health['color'] === 'emerald' ? 'bg-emerald-100 text-emerald-700' : ($health['color'] === 'blue' ? 'bg-blue-100 text-blue-700' : ($health['color'] === 'amber' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700')) }}">
                        {{ $health['status'] }}
                    </span>
                </div>

                <div class="lg:col-span-3 grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" /></svg>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['services']) }}</p>
                        <p class="text-xs text-slate-500">خدمة نشطة</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75" /></svg>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['requests']) }}</p>
                        <p class="text-xs text-slate-500">طلب مفتوح</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['opportunities']) }}</p>
                        <p class="text-xs text-slate-500">فرصة متاحة</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['events']) }}</p>
                        <p class="text-xs text-slate-500">فعالية قادمة</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-rose-100 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['registrations']) }}</p>
                        <p class="text-xs text-slate-500">تسجيل في فعاليات</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center mb-2">
                            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                        </div>
                        <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['ratings']) }}</p>
                        <p class="text-xs text-slate-500">تقييم</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══ COMMUNITY MAP ═══ --}}
    <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-6">
            <div class="w-7 h-7 rounded-lg bg-sky-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" /></svg>
            </div>
            <h2 class="text-lg font-bold text-slate-800">خريطة المجتمع</h2>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
            <livewire:community-map wire:key="map-{{ now()->timestamp }}" />
        </div>
    </section>

    {{-- ═══ SERVICES ═══ --}}
    @php $services = $this->activeServices; @endphp
    <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" /></svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800">الخدمات</h2>
            </div>
            @auth
                <a href="{{ route('services') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold">عرض الكل</a>
            @endauth
        </div>
        @if ($services->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                @foreach ($services as $service)
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center group-hover:scale-110 transition">
                                <span class="text-sm font-bold text-emerald-600">{{ $service->user?->initials() ?? '?' }}</span>
                            </div>
                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium border bg-{{ $service->availability_status->color() }}-50 text-{{ $service->availability_status->color() }}-600 border-{{ $service->availability_status->color() }}-200/50">
                                {{ $service->availability_status->label() }}
                            </span>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-800 mb-1">{{ $service->title }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 mb-3">{{ $service->description }}</p>
                        <div class="flex items-center justify-between">
                            <div>
                                @if ($service->ratings_count > 0)
                                    <div class="flex items-center gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-3 h-3 {{ $i <= round($service->ratings_avg_rating) ? 'fill-amber-400 text-amber-400' : 'fill-none text-slate-300' }}" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                        @endfor
                                        <span class="text-[10px] text-slate-400 mr-1">({{ $service->ratings_count }})</span>
                                    </div>
                                @else
                                    <span class="text-[10px] text-slate-400">لا توجد تقييمات</span>
                                @endif
                            </div>
                            <span class="text-[10px] text-slate-400">{{ $service->user?->name ?? 'غير معروف' }}</span>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-100">
                            <a href="{{ route('services.detail', $service) }}" class="block w-full text-center py-2 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                عرض التفاصيل
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center">
                <p class="text-sm text-slate-500">لا توجد خدمات متاحة حالياً.</p>
            </div>
        @endif
    </section>

    {{-- ═══ REQUESTS ═══ --}}
    @php $requests = $this->openRequests; @endphp
    <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75" /></svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800">الطلبات المفتوحة</h2>
            </div>
        </div>
        @if ($requests->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                @foreach ($requests as $req)
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 rounded-full bg-{{ $req->urgency_level->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $req->urgency_level->color() }}-600 border border-{{ $req->urgency_level->color() }}-200/50">
                                    {{ $req->urgency_level->label() }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1 text-xs text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                {{ $req->volunteers_count }}
                            </div>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-800 mb-1">{{ $req->title }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $req->description }}</p>
                        <div class="flex items-center justify-between text-[10px] text-slate-400 mb-3">
                            <span>{{ $req->user->name }}</span>
                            @if ($req->location_lat && $req->location_lng)
                                <span>📍 موقع محدد</span>
                            @endif
                        </div>
                        @auth
                            @if ($req->user_id !== auth()->id())
                                <button wire:click="volunteerForRequest({{ $req->id }})" class="w-full text-center py-2 rounded-xl text-xs font-semibold shadow-sm transition-all duration-200 {{ $req->user_is_volunteer ? 'bg-slate-100 text-slate-600 border border-slate-200' : 'bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5' }}">
                                    {{ $req->user_is_volunteer ? '✅ أنت متطوع' : 'ساعد الآن' }}
                                </button>
                            @else
                                <span class="block w-full text-center py-2 rounded-xl bg-slate-50 text-slate-400 text-xs font-medium">طلبك</span>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center py-2 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white text-xs font-semibold shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                ساعد الآن
                            </a>
                        @endauth
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center">
                <p class="text-sm text-slate-500">لا توجد طلبات مفتوحة حالياً.</p>
            </div>
        @endif
    </section>

    {{-- ═══ OPPORTUNITIES ═══ --}}
    @php $opportunities = $this->activeOpportunities; @endphp
    <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800">الفرص المتاحة</h2>
            </div>
        </div>
        @if ($opportunities->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                @foreach ($opportunities as $opp)
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <div class="flex items-center justify-between mb-3">
                            <span class="inline-flex items-center rounded-full bg-{{ $opp->type->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $opp->type->color() }}-600 border border-{{ $opp->type->color() }}-200/50">
                                {{ $opp->type->label() }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $opp->applications_count }} متقدم</span>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-800 mb-1">{{ $opp->title }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $opp->description }}</p>
                        <div class="flex items-center justify-between text-[10px] text-slate-400 mb-3">
                            <span>{{ $opp->user->name }}</span>
                            @if ($opp->expiry_date)
                                <span>{{ $opp->expiry_date->diffForHumans() }}</span>
                            @endif
                        </div>
                        @auth
                            <button wire:click="applyForOpportunity({{ $opp->id }})" class="w-full text-center py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ $opp->user_applied ? 'bg-slate-100 text-slate-600 border border-slate-200' : 'bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:-translate-y-0.5' }}">
                                {{ $opp->user_applied ? '✅ تم التقديم' : 'قدم الآن' }}
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center py-2 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white text-xs font-semibold shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                قدم الآن
                            </a>
                        @endauth
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center">
                <p class="text-sm text-slate-500">لا توجد فرص متاحة حالياً.</p>
            </div>
        @endif
    </section>

    {{-- ═══ EVENTS ═══ --}}
    @php $events = $this->upcomingEvents; @endphp
    <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-6">
            <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
            </div>
            <h2 class="text-lg font-bold text-slate-800">الفعاليات القادمة</h2>
        </div>
        @if ($events->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                @foreach ($events as $event)
                    <div class="group bg-white rounded-2xl border border-slate-200/60 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <div class="bg-gradient-to-br from-purple-600 to-purple-700 p-4 text-white">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-purple-200">{{ $event->event_date->format('M j, Y') }}</span>
                                <span class="text-xs text-purple-200">{{ $event->event_date->format('g:i A') }}</span>
                            </div>
                            <h3 class="text-sm font-bold">{{ $event->title }}</h3>
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $event->description }}</p>
                            <div class="space-y-1.5 text-[10px] text-slate-400 mb-3">
                                @if ($event->location_text)
                                    <div class="flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                        <span>{{ $event->location_text }}</span>
                                    </div>
                                @endif
                                <div class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                    <span>
                                        @if ($event->max_attendees)
                                            {{ $event->registrations_count }}/{{ $event->max_attendees }} مسجل
                                        @else
                                            {{ $event->registrations_count }} مسجل
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @auth
                                <button wire:click="registerForEvent({{ $event->id }})" class="w-full text-center py-2 rounded-xl text-xs font-semibold transition-all duration-200 {{ $event->user_registered ? 'bg-slate-100 text-slate-600 border border-slate-200' : 'bg-gradient-to-br from-purple-500 to-purple-600 text-white shadow-lg shadow-purple-500/20 hover:shadow-purple-500/30 hover:-translate-y-0.5' }}">
                                    {{ $event->user_registered ? '✅ أنت مسجل' : 'سجل الآن' }}
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="block w-full text-center py-2 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 text-white text-xs font-semibold shadow-lg shadow-purple-500/20 hover:shadow-purple-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                    سجل الآن
                                </a>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center">
                <p class="text-sm text-slate-500">لا توجد فعاليات قادمة حالياً.</p>
            </div>
        @endif
    </section>

    {{-- ═══ RECENT ACTIVITY ═══ --}}
    @php $activity = $this->recentActivity; @endphp
    @if ($activity->count())
        <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 mb-6">
                <div class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
                <h2 class="text-lg font-bold text-slate-800">آخر النشاطات</h2>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 divide-y divide-slate-50">
                @foreach ($activity as $a)
                    <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                        <p class="text-sm text-slate-700 flex-1">{{ $a->description }}</p>
                        <span class="text-[10px] text-slate-400 shrink-0">{{ $a->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ═══ CTA ═══ --}}
    <section class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-700 to-slate-800 rounded-3xl shadow-xl shadow-emerald-500/10 p-10 md:p-16 text-center">
            <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
            <div class="absolute top-0 left-0 w-64 h-64 bg-emerald-400/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
            <div class="relative">
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">مجتمعك ينتظرك</h2>
                <p class="text-emerald-200/80 text-sm max-w-md mx-auto mb-6">انضم إلى مجتمعك الآن وكن جزءاً من التغيير. استعرض الخدمات، ساعد الآخرين، وشارك في الفعاليات.</p>
                @auth
                    <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white text-emerald-700 font-bold text-sm hover:bg-emerald-50 transition-all duration-200 shadow-xl shadow-emerald-900/20 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                        ملفي الشخصي
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white text-emerald-700 font-bold text-sm hover:bg-emerald-50 transition-all duration-200 shadow-xl shadow-emerald-900/20 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                        انضم مجاناً
                    </a>
                @endauth
            </div>
        </div>
    </section>
</div>
