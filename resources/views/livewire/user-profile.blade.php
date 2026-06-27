<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <div class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8">
        @php $health = $this->healthScore; $stats = $this->stats; $user = auth()->user(); @endphp

        {{-- Header --}}
        <div class="bg-white rounded-3xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-6 md:p-8 mb-6">
            <div class="flex flex-col md:flex-row md:items-center gap-4 md:gap-6">
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shrink-0">
                    <span class="text-2xl md:text-3xl font-bold text-emerald-600">{{ $user->initials() }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h1 class="text-xl md:text-2xl font-bold text-slate-800">{{ $user->name }}</h1>
                            <p class="text-sm text-slate-500">{{ $user->email }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-{{ $health['color'] }}-50 text-xs font-medium text-{{ $health['color'] }}-600 border border-{{ $health['color'] }}-200/50">
                                <span class="w-1.5 h-1.5 rounded-full bg-{{ $health['color'] }}-500"></span>
                                {{ $health['status'] }} ({{ $health['score'] }})
                            </div>
                            @if ($unreadCount > 0)
                                <button wire:click="markAllRead" class="px-4 py-2 rounded-xl bg-slate-100 text-xs font-medium text-slate-600 hover:bg-slate-200 transition">تحديد الكل كمقروء</button>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 mt-4">
                        @if ($user->phone)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                                <span class="text-xs text-slate-600 dir-ltr text-left">{{ $user->phone }}</span>
                            </div>
                        @endif
                        @if ($user->address_text)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                <span class="text-xs text-slate-600">{{ $user->address_text }}</span>
                            </div>
                        @endif
                        @if ($this->avgRatingReceived)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50">
                                <svg class="w-4 h-4 text-amber-400 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                                <span class="text-xs text-slate-600">{{ number_format($this->avgRatingReceived, 1) }} / 5 (كمقدم)</span>
                            </div>
                        @endif
                        @if ($user->bio)
                            <div class="sm:col-span-2 lg:col-span-4 flex items-start gap-2 px-3 py-2 rounded-xl bg-slate-50">
                                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                <span class="text-xs text-slate-600 leading-relaxed">{{ $user->bio }}</span>
                            </div>
                        @endif
                        @if (!$user->phone && !$user->address_text && !$this->avgRatingReceived && !$user->bio)
                            <p class="text-xs text-slate-400 px-3 py-2">لا توجد معلومات إضافية.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $stats['services'] }}</p>
                </div>
                <p class="text-xs text-slate-500">خدماتي</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $stats['requests_created'] }}</p>
                </div>
                <p class="text-xs text-slate-500">طلباتي</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $stats['requests_volunteered'] }}</p>
                </div>
                <p class="text-xs text-slate-500">تطوعت بها</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $stats['events_registered'] }}</p>
                </div>
                <p class="text-xs text-slate-500">فعاليات مسجل بها</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-cyan-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $stats['opportunities_applied'] }}</p>
                </div>
                <p class="text-xs text-slate-500">فرص متقدم لها</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $stats['ratings_given'] }}</p>
                </div>
                <p class="text-xs text-slate-500">تقييماتي</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-rose-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.251 24.251 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $stats['notifications_unread'] }}</p>
                </div>
                <p class="text-xs text-slate-500">إشعارات غير مقروءة</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-7 h-7 rounded-lg bg-{{ $health['color'] }}-100 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-{{ $health['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ $health['score'] }}</p>
                </div>
                <p class="text-xs text-slate-500">صحة عضويتي</p>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach ([
                ['id' => 'overview', 'label' => 'الرئيسية'],
                ['id' => 'services', 'label' => 'الخدمات'],
                ['id' => 'requests', 'label' => 'الطلبات'],
                ['id' => 'opportunities', 'label' => 'الفرص'],
                ['id' => 'events', 'label' => 'الفعاليات'],
                ['id' => 'ratings', 'label' => 'التقييمات'],
                ['id' => 'notifications', 'label' => 'الإشعارات'.($unreadCount > 0 ? ' ('.$unreadCount.')' : '')],
            ] as $t)
                <button wire:click="$set('tab', '{{ $t['id'] }}')" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-150 {{ $tab === $t['id'] ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    {{ $t['label'] }}
                </button>
            @endforeach
        </div>

        {{-- Tab Content --}}
        @if ($tab === 'overview')
            {{-- Recent Activity --}}
            @if ($recentActivity->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200/60 p-6 mb-6">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <h2 class="text-sm font-semibold text-slate-700">آخر النشاطات</h2>
                    </div>
                    <div class="space-y-2">
                        @foreach ($recentActivity as $act)
                            <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                                <span class="w-1.5 h-1.5 rounded-full
                                    @switch($act['type'])
                                        @case('service') bg-emerald-400 @break
                                        @case('request') bg-amber-400 @break
                                        @case('opportunity') bg-blue-400 @break
                                        @case('event') bg-purple-400 @break
                                        @default bg-slate-400
                                    @endswitch shrink-0"></span>
                                <p class="text-sm text-slate-600 flex-1">
                                    <span class="text-slate-800 font-medium">{{ $act['label'] }}</span>
                                    — {{ $act['title'] }}
                                </p>
                                <span class="text-xs text-slate-400 shrink-0">{{ \Carbon\Carbon::parse($act['time'])->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Recent Notifications --}}
            @if ($notifications->where('read_at', null)->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200/60 p-6 mb-6">
                    <h2 class="text-sm font-semibold text-slate-700 mb-4">آخر الإشعارات</h2>
                    <div class="space-y-2">
                        @foreach ($notifications->where('read_at', null)->take(5) as $n)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <p class="text-sm text-slate-700">{{ $n->title }}</p>
                                </div>
                                <button wire:click="markAsRead({{ $n->id }})" class="text-xs text-slate-400 hover:text-slate-600">تم</button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Quick access --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <a href="{{ route('services') }}" class="bg-white rounded-2xl border border-slate-200/60 p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" /></svg>
                    </div>
                    <p class="text-xs font-semibold text-slate-700">إدارة الخدمات</p>
                </a>
                <a href="{{ route('requests') }}" class="bg-white rounded-2xl border border-slate-200/60 p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75" /></svg>
                    </div>
                    <p class="text-xs font-semibold text-slate-700">إدارة الطلبات</p>
                </a>
                <a href="{{ route('opportunities') }}" class="bg-white rounded-2xl border border-slate-200/60 p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
                    </div>
                    <p class="text-xs font-semibold text-slate-700">إدارة الفرص</p>
                </a>
                <a href="{{ route('events') }}" class="bg-white rounded-2xl border border-slate-200/60 p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    </div>
                    <p class="text-xs font-semibold text-slate-700">إدارة الفعاليات</p>
                </a>
            </div>
        @endif

        {{-- Services Tab --}}
        @if ($tab === 'services')
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                    <h2 class="text-sm font-semibold text-slate-700 mb-4">الخدمات التي أقدمها</h2>
                    @if ($this->myServices->count())
                        <div class="space-y-3">
                            @foreach ($this->myServices as $s)
                                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $s->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $s->category->label() }} — {{ $s->requests_count ?? 0 }} طلب</p>
                                    </div>
                                    <a href="{{ route('services.manage', $s) }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">الإدارة</a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">لا توجد خدمات حتى الآن.</p>
                    @endif
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                    <h2 class="text-sm font-semibold text-slate-700 mb-4">الخدمات التي طلبتها</h2>
                    @if ($myServiceRequests->count())
                        <div class="space-y-3">
                            @foreach ($myServiceRequests as $r)
                                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $r->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $r->service?->title ?? 'خدمة' }} — {{ $r->status->label() }}</p>
                                    </div>
                                    <span class="text-xs px-2 py-1 rounded-full {{ $r->status->value === 'resolved' ? 'bg-emerald-100 text-emerald-700' : ($r->status->value === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">{{ $r->status->label() }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">لم تطلب أي خدمة بعد.</p>
                    @endif
                </div>
            </div>
        @endif

        {{-- Requests Tab --}}
        @if ($tab === 'requests')
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                    <h2 class="text-sm font-semibold text-slate-700 mb-4">الطلبات التي أنشأتها</h2>
                    @if ($this->myRequests->count())
                        <div class="space-y-3">
                            @foreach ($this->myRequests as $r)
                                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $r->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $r->category->label() }} — {{ $r->volunteers_count ?? $r->volunteers->count() }} متطوع</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs px-2 py-1 rounded-full {{ $r->status->value === 'open' ? 'bg-amber-100 text-amber-700' : ($r->status->value === 'resolved' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700') }}">{{ $r->status->label() }}</span>
                                        <a href="{{ route('requests.manage', $r) }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">الإدارة</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">لا توجد طلبات بعد.</p>
                    @endif
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                    <h2 class="text-sm font-semibold text-slate-700 mb-4">الطلبات التي تطوعت بها</h2>
                    @if ($volunteeredRequests->count())
                        <div class="space-y-3">
                            @foreach ($volunteeredRequests as $r)
                                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $r->title }}</p>
                                        <p class="text-xs text-slate-500">بواسطة {{ $r->user->name }}</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1 text-xs text-emerald-600 font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                        أنا متطوع
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500">لم تتطوع في أي طلب بعد.</p>
                    @endif
                </div>
            </div>
        @endif

        {{-- Opportunities Tab --}}
        @if ($tab === 'opportunities')
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h2 class="text-sm font-semibold text-slate-700 mb-4">الفرص التي تقدمت إليها</h2>
                @if ($this->myOpportunityApps->count())
                    <div class="space-y-3">
                        @foreach ($this->myOpportunityApps as $app)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $app->opportunity->title }}</p>
                                    <p class="text-xs text-slate-500">{{ $app->opportunity->user->name }} — {{ $app->opportunity->type->label() }} — {{ $app->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full {{ $app->status === 'accepted' ? 'bg-emerald-100 text-emerald-700' : ($app->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">{{ $app->status === 'pending' ? 'قيد الانتظار' : ($app->status === 'accepted' ? 'تم القبول' : 'مرفوض') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500">لم تتقدم لأي فرصة بعد.</p>
                @endif
            </div>
        @endif

        {{-- Events Tab --}}
        @if ($tab === 'events')
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h2 class="text-sm font-semibold text-slate-700 mb-4">الفعاليات المسجل بها</h2>
                @if ($this->myEventRegistrations->count())
                    <div class="space-y-3">
                        @foreach ($this->myEventRegistrations as $reg)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $reg->event->title }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg->event->event_date->format('M j, Y g:i A') }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1 text-xs text-emerald-600 font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                    مسجل
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500">لم تسجل في أي فعالية بعد.</p>
                @endif
            </div>
        @endif

        {{-- Ratings Tab --}}
        @if ($tab === 'ratings')
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h2 class="text-sm font-semibold text-slate-700 mb-4">تقييماتي</h2>
                @if ($myRatings->count())
                    <div class="space-y-3">
                        @foreach ($myRatings as $r)
                            <div class="p-4 rounded-xl bg-slate-50">
                                <div class="flex items-center justify-between mb-1">
                                    <p class="text-sm font-semibold text-slate-800">{{ $r->service->title }}</p>
                                    <div class="flex items-center gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $r->rating ? 'fill-amber-400 text-amber-400' : 'fill-none text-slate-300' }}" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                @if ($r->review)
                                    <p class="text-xs text-slate-500">{{ $r->review }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500">لم تقيم أي خدمة بعد.</p>
                @endif
            </div>
        @endif

        {{-- Notifications Tab --}}
        @if ($tab === 'notifications')
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-semibold text-slate-700">جميع الإشعارات</h2>
                    @if ($unreadCount > 0)
                        <button wire:click="markAllRead" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">تحديد الكل كمقروء</button>
                    @endif
                </div>
                @if ($notifications->count())
                    <div class="space-y-2">
                        @foreach ($notifications as $n)
                            <div class="flex items-center justify-between p-3 rounded-xl {{ $n->read_at ? 'bg-white border border-slate-100' : 'bg-emerald-50 border border-emerald-100' }}">
                                <div class="flex items-center gap-2">
                                    @if (!$n->read_at)<span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>@endif
                                    <div>
                                        <p class="text-sm text-slate-700">{{ $n->title }}</p>
                                        @if ($n->body)<p class="text-xs text-slate-500">{{ $n->body }}</p>@endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-[10px] text-slate-400">{{ $n->created_at->diffForHumans() }}</span>
                                    @if (!$n->read_at)
                                        <button wire:click="markAsRead({{ $n->id }})" class="text-xs text-slate-400 hover:text-slate-600">تم</button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500 text-center py-8">لا توجد إشعارات.</p>
                @endif
            </div>
        @endif
    </div>
</div>