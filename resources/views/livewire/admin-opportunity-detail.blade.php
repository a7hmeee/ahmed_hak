<div class="space-y-6">
    {{-- Flash --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-3 text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Opportunity Info --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h1 class="text-xl font-bold text-slate-800">{{ $opp->title }}</h1>
                <p class="text-sm text-slate-500 mt-1">{{ $opp->description }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-{{ $opp->type->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $opp->type->color() }}-600 border border-{{ $opp->type->color() }}-200/50">
                    {{ $opp->type->label() }}
                </span>
                <span class="inline-flex items-center rounded-full bg-{{ $opp->status->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $opp->status->color() }}-600 border border-{{ $opp->status->color() }}-200/50">
                    {{ $opp->status->label() }}
                </span>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">الناشر</p>
                <p class="text-sm font-semibold text-slate-800">{{ $opp->user?->name ?? 'غير معروف' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">عدد المتقدمين</p>
                <p class="text-sm font-semibold text-slate-800">{{ $applications->count() }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">تاريخ الانتهاء</p>
                <p class="text-sm font-semibold text-slate-800">{{ $opp->expiry_date?->format('Y-m-d') ?? 'بدون' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">الموقع</p>
                <p class="text-sm font-semibold text-slate-800">{{ $opp->location_text ?? '--' }}</p>
            </div>
        </div>
        @if ($opp->requirements)
            <div class="mt-3 p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">المتطلبات</p>
                <p class="text-sm text-slate-700">{{ $opp->requirements }}</p>
            </div>
        @endif
        @if ($opp->status === App\Enums\OpportunityStatus::Active)
            <div class="mt-4 flex justify-end">
                <button wire:click="closeOpportunity" class="px-4 py-2 rounded-xl bg-gradient-to-br from-slate-700 to-slate-800 text-white text-xs font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">إغلاق الفرصة</button>
            </div>
        @endif
    </div>

    {{-- Applications --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">المتقدمون ({{ $applications->count() }})</h2>
        @if ($applications->count())
            <div class="space-y-2">
                @foreach ($applications as $app)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                        <div class="flex items-center gap-2 flex-1 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                                <span class="text-xs font-bold text-blue-600">{{ $app->user?->initials() ?? '?' }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ $app->user?->name ?? 'مجهول' }}</p>
                                @if ($app->message)
                                    <p class="text-xs text-slate-500 truncate">{{ $app->message }}</p>
                                @endif
                                <p class="text-[10px] text-slate-400 mt-0.5">تقدم {{ $app->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $app->status === 'accepted' ? 'bg-emerald-100 text-emerald-700' : ($app->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $app->status === 'pending' ? 'قيد الانتظار' : ($app->status === 'accepted' ? 'مقبول' : 'مرفوض') }}
                            </span>
                            @if ($app->status === 'pending')
                                <button wire:click="acceptApplication({{ $app->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-xs font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">قبول</button>
                                <button wire:click="rejectApplication({{ $app->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-red-500 to-red-600 text-white text-xs font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">رفض</button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">لا يوجد متقدمون بعد.</p>
        @endif
    </div>

    {{-- Activity Logs --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">سجل النشاطات ({{ $activityLogs->count() }})</h2>
        @if ($activityLogs->count())
            <div class="space-y-2">
                @foreach ($activityLogs as $log)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span>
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
        <a href="{{ route('opportunities') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-medium text-slate-600 hover:bg-slate-200 transition">العودة للفرص</a>
    </div>
</div>