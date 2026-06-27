<div class="space-y-6">
    {{-- Flash --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-3 text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Service Info --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h1 class="text-xl font-bold text-slate-800">{{ $service->title }}</h1>
                <p class="text-sm text-slate-500 mt-1">{{ $service->description }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-{{ $service->availability_status->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $service->availability_status->color() }}-600 border border-{{ $service->availability_status->color() }}-200/50">
                    {{ $service->availability_status->label() }}
                </span>
                <span class="inline-flex items-center rounded-full bg-{{ $service->verification_status->color() }}-50 px-3 py-1 text-xs font-medium text-{{ $service->verification_status->color() }}-600 border border-{{ $service->verification_status->color() }}-200/50">
                    {{ $service->verification_status->label() }}
                </span>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">مقدم الخدمة</p>
                <p class="text-sm font-semibold text-slate-800">{{ $service->user?->name ?? 'غير معروف' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">التصنيف</p>
                <p class="text-sm font-semibold text-slate-800">{{ $service->category?->label() ?? 'غير محدد' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">متوسط التقييم</p>
                <p class="text-sm font-semibold text-slate-800">{{ $avgRating ? number_format($avgRating, 1) . ' / 5' : 'لا يوجد' }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">عدد التقييمات</p>
                <p class="text-sm font-semibold text-slate-800">{{ $ratingsCount }}</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
                <p class="text-xs text-slate-500">رقم التواصل</p>
                <p class="text-sm font-semibold text-slate-800">{{ $service->contact_phone ?? $service->user?->phone ?? '--' }}</p>
            </div>
        </div>
    </div>

    {{-- Map --}}
    @if ($service->location_lat && $service->location_lng)
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <h2 class="text-sm font-semibold text-slate-700 mb-4">موقع الخدمة</h2>
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <div wire:ignore id="service-detail-map" class="h-64 w-full rounded-xl border border-slate-200"></div>
            @script
            <script>
                if (!window._serviceDetailMap) {
                    window._serviceDetailMap = L.map('service-detail-map', { zoomControl: true, attributionControl: true })
                        .setView([{{ $service->location_lat }}, {{ $service->location_lng }}], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://openstreetmap.org/copyright">OpenStreetMap</a>'
                    }).addTo(window._serviceDetailMap);
                    L.circleMarker([{{ $service->location_lat }}, {{ $service->location_lng }}], {
                        radius: 10, fillColor: '#10b981', color: '#059669', weight: 2, fillOpacity: 0.9
                    }).addTo(window._serviceDetailMap).bindPopup('<div dir="rtl" style="font-weight:600;font-size:13px;color:#1e293b">{{ $service->title }}</div>');
                    setTimeout(() => window._serviceDetailMap.invalidateSize(), 200);
                }
            </script>
            @endscript
        </div>
    @endif

    {{-- Requests Status Breakdown --}}
    @if ($requests->count())
        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
            <h2 class="text-sm font-semibold text-slate-700 mb-4">حالة الطلبات</h2>
            @php
                $openCount = $requests->filter(fn($r) => $r->status->value === 'open')->count();
                $inProgressCount = $requests->filter(fn($r) => $r->status->value === 'in_progress')->count();
                $resolvedCount = $requests->filter(fn($r) => $r->status->value === 'resolved')->count();
                $cancelledCount = $requests->filter(fn($r) => $r->status->value === 'cancelled')->count();
            @endphp
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200/50 text-center">
                    <p class="text-2xl font-bold text-amber-700 tabular-nums">{{ $openCount }}</p>
                    <p class="text-xs text-amber-600 font-medium">مفتوحة</p>
                </div>
                <div class="p-3 rounded-xl bg-blue-50 border border-blue-200/50 text-center">
                    <p class="text-2xl font-bold text-blue-700 tabular-nums">{{ $inProgressCount }}</p>
                    <p class="text-xs text-blue-600 font-medium">قيد التنفيذ</p>
                </div>
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200/50 text-center">
                    <p class="text-2xl font-bold text-emerald-700 tabular-nums">{{ $resolvedCount }}</p>
                    <p class="text-xs text-emerald-600 font-medium">تم الحل</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/50 text-center">
                    <p class="text-2xl font-bold text-slate-700 tabular-nums">{{ $cancelledCount }}</p>
                    <p class="text-xs text-slate-600 font-medium">ملغية</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Requests --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">الطلبات المرتبطة ({{ $requests->count() }})</h2>
        @if ($requests->count())
            <div class="space-y-2">
                @foreach ($requests as $req)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $req->title }}</p>
                            <p class="text-xs text-slate-500">{{ $req->user?->name }} — {{ $req->volunteers_count }} متطوع</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-{{ $req->status->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $req->status->color() }}-600 border border-{{ $req->status->color() }}-200/50">
                            {{ $req->status->label() }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">لا توجد طلبات مرتبطة.</p>
        @endif
    </div>

    {{-- Ratings --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">التقييمات ({{ $ratings->count() }})</h2>
        @if ($ratings->count())
            <div class="space-y-3">
                @foreach ($ratings as $rating)
                    <div class="p-3 rounded-xl bg-slate-50">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-sm font-semibold text-slate-800">{{ $rating->user?->name ?? 'مجهول' }}</p>
                            <div class="flex items-center gap-0.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= $rating->rating ? 'fill-amber-400 text-amber-400' : 'fill-none text-slate-300' }}" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                @endfor
                                <span class="text-xs text-slate-400 mr-1">{{ $rating->rating }}</span>
                            </div>
                        </div>
                        @if ($rating->review)
                            <p class="text-xs text-slate-500 leading-relaxed">{{ $rating->review }}</p>
                        @endif
                        <p class="text-xs text-slate-400 mt-1">{{ $rating->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">لا توجد تقييمات بعد.</p>
        @endif
    </div>

    {{-- Activity Logs --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">سجل النشاطات ({{ $activityLogs->count() }})</h2>
        @if ($activityLogs->count())
            <div class="space-y-2">
                @foreach ($activityLogs as $log)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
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
        <a href="{{ route('services') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-medium text-slate-600 hover:bg-slate-200 transition">العودة للخدمات</a>
    </div>
</div>