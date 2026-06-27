<div class="space-y-6">
    {{-- Request Info --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h1 class="text-xl font-bold text-slate-800">{{ $req->title }}</h1>
                <p class="text-sm text-slate-500 mt-1">{{ $req->description }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-{{ $req->urgency_level->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $req->urgency_level->color() }}-600 border border-{{ $req->urgency_level->color() }}-200/50">
                    {{ $req->urgency_level->label() }}
                </span>
                <span class="inline-flex items-center rounded-full bg-{{ $req->status->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $req->status->color() }}-600 border border-{{ $req->status->color() }}-200/50">
                    {{ $req->status->label() }}
                </span>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">صاحب الطلب</p>
                <p class="text-sm font-semibold text-slate-800">{{ $req->user?->name ?? 'غير معروف' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">التصنيف</p>
                <p class="text-sm font-semibold text-slate-800">{{ $req->category?->label() ?? 'غير محدد' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">الخدمة المرتبطة</p>
                <p class="text-sm font-semibold text-slate-800">
                    @if ($req->service)
                        <a href="{{ route('services.manage', $req->service) }}" class="text-emerald-600 hover:text-emerald-700 hover:underline">{{ $req->service->title }}</a>
                    @else
                        --
                    @endif
                </p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">عدد المتطوعين</p>
                <p class="text-sm font-semibold text-slate-800">{{ $volunteers->count() }}</p>
            </div>
        </div>
        @if ($req->contact_phone)
            <div class="mt-3 p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">رقم التواصل</p>
                <p class="text-sm font-semibold text-slate-800 dir-ltr text-left">{{ $req->contact_phone }}</p>
            </div>
        @endif
    </div>

    {{-- Map --}}
    @if ($req->location_lat && $req->location_lng)
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <h2 class="text-sm font-semibold text-slate-700 mb-4">موقع الطلب</h2>
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <div wire:ignore id="request-detail-map" class="h-64 w-full rounded-xl border border-slate-200"></div>
            @script
            <script>
                if (!window._requestDetailMap) {
                    window._requestDetailMap = L.map('request-detail-map', { zoomControl: true, attributionControl: true })
                        .setView([{{ $req->location_lat }}, {{ $req->location_lng }}], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://openstreetmap.org/copyright">OpenStreetMap</a>'
                    }).addTo(window._requestDetailMap);
                    L.circleMarker([{{ $req->location_lat }}, {{ $req->location_lng }}], {
                        radius: 10, fillColor: '#ef4444', color: '#dc2626', weight: 2, fillOpacity: 0.9
                    }).addTo(window._requestDetailMap).bindPopup('<div dir="rtl" style="font-weight:600;font-size:13px;color:#1e293b">{{ $req->title }}</div>');
                    setTimeout(() => window._requestDetailMap.invalidateSize(), 200);
                }
            </script>
            @endscript
        </div>
    @endif

    {{-- Volunteers --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">المتطوعون ({{ $volunteers->count() }})</h2>
        @if ($volunteers->count())
            <div class="space-y-2">
                @foreach ($volunteers as $vol)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                                <span class="text-xs font-bold text-amber-600">{{ $vol->user?->initials() ?? '?' }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $vol->user?->name ?? 'مجهول' }}</p>
                                <p class="text-xs text-slate-400">انضم {{ $vol->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-600 border border-emerald-200/50">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            متطوع
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">لا يوجد متطوعون بعد.</p>
        @endif
    </div>

    {{-- Activity Logs --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">سجل النشاطات ({{ $activityLogs->count() }})</h2>
        @if ($activityLogs->count())
            <div class="space-y-2">
                @foreach ($activityLogs as $log)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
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
        <a href="{{ route('requests') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-medium text-slate-600 hover:bg-slate-200 transition">العودة للطلبات</a>
    </div>
</div>