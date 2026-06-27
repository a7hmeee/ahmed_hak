<div class="space-y-6">
    {{-- Flash --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-3 text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Event Info --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h1 class="text-xl font-bold text-slate-800">{{ $event->title }}</h1>
                <p class="text-sm text-slate-500 mt-1">{{ $event->description }}</p>
            </div>
            <span class="inline-flex items-center rounded-full bg-{{ $event->status->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $event->status->color() }}-600 border border-{{ $event->status->color() }}-200/50">
                {{ $event->status->label() }}
            </span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">المنظم</p>
                <p class="text-sm font-semibold text-slate-800">{{ $event->user?->name ?? 'غير معروف' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">التاريخ</p>
                <p class="text-sm font-semibold text-slate-800">{{ $event->event_date->format('M j, Y g:i A') }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">المسجلون / الحضور</p>
                <p class="text-sm font-semibold text-slate-800">{{ $registered->count() }} / {{ $attended->count() }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">معدل الحضور</p>
                <p class="text-sm font-semibold text-slate-800">{{ $attendanceRate }}%</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">المقاعد المتبقية</p>
                <p class="text-sm font-semibold text-slate-800">{{ $remainingSeats !== null ? $remainingSeats : 'غير محدد' }}</p>
            </div>
        </div>
        @if ($event->status !== App\Enums\EventStatus::Finished && $event->status !== App\Enums\EventStatus::Cancelled)
            <div class="mt-4 flex justify-end">
                <button wire:click="finishEvent" class="px-4 py-2 rounded-xl bg-gradient-to-br from-purple-600 to-purple-700 text-white text-xs font-semibold shadow-lg shadow-purple-500/20 hover:shadow-purple-500/30 hover:-translate-y-0.5 transition-all duration-200">إنهاء الفعالية</button>
            </div>
        @endif
    </div>

    {{-- Banner Placeholder --}}
    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-2xl border border-purple-200/60 p-8 text-center">
        <div class="w-16 h-16 rounded-2xl bg-white shadow-sm border border-purple-200 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" /></svg>
        </div>
        <h3 class="text-sm font-semibold text-slate-700 mb-1">صورة الفعالية</h3>
        <p class="text-xs text-slate-500">يمكن رفع صورة بانر للفعالية هنا (قريباً)</p>
    </div>

    {{-- Registrations --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">التسجيلات ({{ $registrations->count() }})</h2>
        @if ($registrations->count())
            <div class="space-y-2">
                @foreach ($registrations as $reg)
                    @if ($reg->status !== 'cancelled')
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                                    <span class="text-xs font-bold text-purple-600">{{ $reg->user?->initials() ?? '?' }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $reg->user?->name ?? 'مجهول' }}</p>
                                    <p class="text-xs text-slate-400">سجل {{ $reg->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $reg->status === 'attended' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $reg->status === 'attended' ? 'حضر' : 'مسجل' }}
                                </span>
                                @if ($reg->status === 'registered')
                                    <button wire:click="checkIn({{ $reg->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-xs font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">تسجيل حضور</button>
                                @else
                                    <button wire:click="uncheckIn({{ $reg->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white text-xs font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">إلغاء الحضور</button>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">لا توجد تسجيلات بعد.</p>
        @endif
    </div>

    {{-- Cancelled Registrations --}}
    @php $cancelledRegs = $registrations->where('status', 'cancelled'); @endphp
    @if ($cancelledRegs->count() > 0)
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <h2 class="text-sm font-semibold text-slate-700 mb-4">التسجيلات الملغية ({{ $cancelledRegs->count() }})</h2>
            <div class="space-y-2">
                @foreach ($cancelledRegs as $reg)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-red-50">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center">
                                <span class="text-xs font-bold text-red-600">{{ $reg->user?->initials() ?? '?' }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $reg->user?->name ?? 'مجهول' }}</p>
                                <p class="text-xs text-slate-400">ألغى {{ $reg->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700">ملغي</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Post-Event Placeholder --}}
    @if ($event->status === App\Enums\EventStatus::Finished)
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <h2 class="text-sm font-semibold text-slate-700 mb-4">تقييمات وتعليقات ما بعد الفعالية</h2>
            <div class="p-6 text-center">
                <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" /></svg>
                </div>
                <p class="text-sm text-slate-500">سيتم تفعيل قسم التقييمات والتعليقات قريباً.</p>
            </div>
        </div>
    @endif

    {{-- Activity Logs --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">سجل النشاطات ({{ $activityLogs->count() }})</h2>
        @if ($activityLogs->count())
            <div class="space-y-2">
                @foreach ($activityLogs as $log)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-400 shrink-0"></span>
                        <p class="text-sm text-slate-600 flex-1">{{ $log->description }}</p>
                        <span class="text-xs text-slate-400 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">لا توجد نشاطات مسجلة.</p>
        @endif
    </div>

    <div class="flex justify-end">
        <a href="{{ route('events') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-medium text-slate-600 hover:bg-slate-200 transition">العودة للفعاليات</a>
    </div>
</div>