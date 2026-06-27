<div class="space-y-6">
    {{-- Flash --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-3 text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- User Info Header --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <div class="flex flex-col md:flex-row md:items-center gap-4 md:gap-6">
            <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shrink-0">
                <span class="text-2xl md:text-3xl font-bold text-emerald-600">{{ $user->initials() }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">{{ $user->name }}</h1>
                        <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-{{ $user->role->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $user->role->color() }}-600 border border-{{ $user->role->color() }}-200/50">
                            {{ $user->role->label() }}
                        </span>
                        <span class="inline-flex items-center gap-1 text-xs font-medium {{ $user->email_verified_at ? 'text-emerald-600' : 'text-red-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $user->email_verified_at ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            {{ $user->email_verified_at ? 'نشط' : 'معطل' }}
                        </span>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 mt-4">
                    @if ($user->phone)
                        <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                            <span class="text-xs text-slate-600">{{ $user->phone }}</span>
                        </div>
                    @endif
                    @if ($user->address_text)
                        <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                            <span class="text-xs text-slate-600">{{ $user->address_text }}</span>
                        </div>
                    @endif
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        <span class="text-xs text-slate-600">انضم {{ $user->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @if ($user->bio)
                    <div class="mt-2 px-3 py-2 rounded-xl bg-slate-50">
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $user->bio }}</p>
                    </div>
                @endif
            </div>
            <div class="flex flex-col gap-2 shrink-0">
                <button wire:click="openEdit" class="px-4 py-2 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-xs font-semibold shadow-sm hover:shadow-md transition">تعديل البيانات</button>
                <button wire:click="toggleActive" class="px-4 py-2 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white text-xs font-semibold shadow-sm hover:shadow-md transition">{{ $user->email_verified_at ? 'تعطيل الحساب' : 'إعادة التفعيل' }}</button>
                <div class="flex gap-2">
                    <select wire:change="changeRole($event.target.value)" class="flex-1 rounded-xl border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700">
                        <option value="resident" {{ $user->role->value === 'resident' ? 'selected' : '' }}>مقيم</option>
                        <option value="provider" {{ $user->role->value === 'provider' ? 'selected' : '' }}>مقدم خدمة</option>
                        <option value="admin" {{ $user->role->value === 'admin' ? 'selected' : '' }}>مدير</option>
                    </select>
                </div>
                @if ($user->id !== auth()->id())
                    <button wire:click="deleteUser" wire:confirm="هل أنت متأكد من حذف هذا المستخدم؟" class="px-4 py-2 rounded-xl bg-gradient-to-br from-red-500 to-red-600 text-white text-xs font-semibold shadow-sm hover:shadow-md transition">حذف الحساب</button>
                @endif
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-emerald-700 tabular-nums">{{ $services->count() }}</p>
            <p class="text-xs text-slate-500">خدمات يقدمها</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-amber-700 tabular-nums">{{ $requests->count() }}</p>
            <p class="text-xs text-slate-500">طلبات أنشأها</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-blue-700 tabular-nums">{{ $opportunities->count() }}</p>
            <p class="text-xs text-slate-500">فرص نشرها</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-purple-700 tabular-nums">{{ $events->count() }}</p>
            <p class="text-xs text-slate-500">فعاليات أنشأها</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-cyan-700 tabular-nums">{{ $volunteeredRequests->count() }}</p>
            <p class="text-xs text-slate-500">تطوع بها</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-rose-700 tabular-nums">{{ $opportunityApps->count() }}</p>
            <p class="text-xs text-slate-500">تقدم لفرص</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-sky-700 tabular-nums">{{ $eventRegs->count() }}</p>
            <p class="text-xs text-slate-500">فعاليات مسجل بها</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/60">
            <p class="text-2xl font-bold text-amber-700 tabular-nums">{{ $avgRatingReceived ? number_format($avgRatingReceived, 1) : '0' }}</p>
            <p class="text-xs text-slate-500">متوسط التقييم المستلم</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2">
        @foreach ([
            ['id' => 'services', 'label' => 'الخدمات ('.$services->count().')'],
            ['id' => 'requests', 'label' => 'الطلبات ('.$requests->count().')'],
            ['id' => 'volunteered', 'label' => 'تطوع ('.$volunteeredRequests->count().')'],
            ['id' => 'opportunities', 'label' => 'الفرص ('.$opportunities->count().')'],
            ['id' => 'events', 'label' => 'الفعاليات ('.$events->count().')'],
            ['id' => 'ratings', 'label' => 'التقييمات'],
            ['id' => 'notifications', 'label' => 'الإشعارات ('.$notifications->count().')'],
            ['id' => 'activity', 'label' => 'النشاطات'],
        ] as $t)
            <button wire:click="$set('tab', '{{ $t['id'] }}')" class="px-4 py-2 rounded-xl text-xs font-medium transition-all duration-150 {{ $tab === $t['id'] ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $t['label'] }}
            </button>
        @endforeach
    </div>

    {{-- Tab Content --}}
    @if ($tab === 'services')
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <div class="space-y-3">
                @forelse ($services as $s)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $s->title }}</p>
                            <p class="text-xs text-slate-500">{{ $s->category->label() }} — {{ $s->requests_count }} طلب — تقييم {{ number_format($s->ratings_avg_rating ?? 0, 1) }}</p>
                        </div>
                        <a href="{{ route('services.manage', $s) }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">الإدارة</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 text-center py-6">لا توجد خدمات.</p>
                @endforelse
            </div>
        </div>
    @endif

    @if ($tab === 'requests')
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <div class="space-y-3">
                @forelse ($requests as $r)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $r->title }}</p>
                            <p class="text-xs text-slate-500">{{ $r->category?->label() ?? '' }} — {{ $r->status->label() }}</p>
                        </div>
                        <a href="{{ route('requests.manage', $r) }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">الإدارة</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 text-center py-6">لا توجد طلبات.</p>
                @endforelse
            </div>
        </div>
    @endif

    @if ($tab === 'volunteered')
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <div class="space-y-3">
                @forelse ($volunteeredRequests as $rv)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $rv->request->title }}</p>
                            <p class="text-xs text-slate-500">تطوع {{ $rv->created_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('requests.manage', $rv->request) }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">عرض</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 text-center py-6">لم يتطوع بأي طلب.</p>
                @endforelse
            </div>
        </div>
    @endif

    @if ($tab === 'opportunities')
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-4">الفرص التي نشرها</h3>
                <div class="space-y-3">
                    @forelse ($opportunities as $o)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                            <p class="text-sm font-semibold text-slate-800">{{ $o->title }}</p>
                            <span class="inline-flex items-center rounded-full bg-{{ $o->status->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $o->status->color() }}-600">{{ $o->status->label() }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-3">لم ينشر أي فرصة.</p>
                    @endforelse
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-4">الفرص التي تقدم إليها</h3>
                <div class="space-y-3">
                    @forelse ($opportunityApps as $app)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $app->opportunity->title }}</p>
                                <p class="text-xs text-slate-500">تقدم {{ $app->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full {{ $app->status === 'accepted' ? 'bg-emerald-100 text-emerald-700' : ($app->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $app->status === 'pending' ? 'قيد الانتظار' : ($app->status === 'accepted' ? 'مقبول' : 'مرفوض') }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-3">لم يتقدم لأي فرصة.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    @if ($tab === 'events')
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-4">الفعاليات التي أنشأها</h3>
                <div class="space-y-3">
                    @forelse ($events as $e)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $e->title }}</p>
                                <p class="text-xs text-slate-500">{{ $e->event_date->format('M j, Y') }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-{{ $e->status->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $e->status->color() }}-600">{{ $e->status->label() }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-3">لم ينشئ أي فعالية.</p>
                    @endforelse
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-4">الفعاليات المسجل بها</h3>
                <div class="space-y-3">
                    @forelse ($eventRegs as $reg)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $reg->event->title }}</p>
                                <p class="text-xs text-slate-500">{{ $reg->event->event_date->format('M j, Y') }} — {{ $reg->status }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-3">لم يسجل في أي فعالية.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    @if ($tab === 'ratings')
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-4">التقييمات التي كتبها</h3>
                <div class="space-y-3">
                    @forelse ($ratingsGiven as $r)
                        <div class="p-3 rounded-xl bg-slate-50">
                            <div class="flex items-center justify-between mb-1">
                                <p class="text-sm font-semibold text-slate-800">{{ $r->service->title }}</p>
                                <div class="flex items-center gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= $r->rating ? 'fill-amber-400 text-amber-400' : 'fill-none text-slate-300' }}" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            @if ($r->review)<p class="text-xs text-slate-500">{{ $r->review }}</p>@endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-6">لم يكتب أي تقييم.</p>
                    @endforelse
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                <h3 class="text-sm font-semibold text-slate-700 mb-4">التقييمات التي حصل عليها</h3>
                <div class="space-y-3">
                    @forelse ($ratingsReceived as $r)
                        <div class="p-3 rounded-xl bg-slate-50">
                            <div class="flex items-center justify-between mb-1">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $r->user?->name ?? 'مجهول' }}</p>
                                    <p class="text-xs text-slate-400">على الخدمة #{{ $r->service_id }}</p>
                                </div>
                                <div class="flex items-center gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= $r->rating ? 'fill-amber-400 text-amber-400' : 'fill-none text-slate-300' }}" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            @if ($r->review)<p class="text-xs text-slate-500">{{ $r->review }}</p>@endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 text-center py-6">لم يحصل على أي تقييم.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    @if ($tab === 'notifications')
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <div class="space-y-2">
                @forelse ($notifications as $n)
                    <div class="flex items-center justify-between p-3 rounded-xl {{ $n->read_at ? 'bg-white border border-slate-100' : 'bg-emerald-50 border border-emerald-100' }}">
                        <div class="flex items-center gap-2">
                            @if (!$n->read_at)<span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>@endif
                            <div>
                                <p class="text-sm text-slate-700">{{ $n->title }}</p>
                                @if ($n->body)<p class="text-xs text-slate-500">{{ $n->body }}</p>@endif
                            </div>
                        </div>
                        <span class="text-[10px] text-slate-400 shrink-0">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 text-center py-8">لا توجد إشعارات.</p>
                @endforelse
            </div>
        </div>
    @endif

    @if ($tab === 'activity')
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <div class="space-y-2">
                @forelse ($activityLogs as $log)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 shrink-0"></span>
                        <p class="text-sm text-slate-600 flex-1">{{ $log->description }}</p>
                        <span class="text-xs text-slate-400 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 text-center py-8">لا توجد نشاطات مسجلة.</p>
                @endforelse
            </div>
        </div>
    @endif
</div>