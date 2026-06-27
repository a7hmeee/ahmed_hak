<div class="relative w-full">
    {{-- AI Summary --}}
    <livewire:ai-summary page="map" wire:key="summary-map-{{ now()->timestamp }}" />

    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- Filter Panel --}}
    <div class="absolute top-4 right-4 z-[1000] w-64 bg-white/95 backdrop-blur-sm rounded-2xl shadow-lg border border-slate-200/60 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white">
            <h3 class="text-sm font-semibold text-slate-800">فلترة الخريطة</h3>
        </div>
        <div class="p-4 space-y-4">
            {{-- Toggle layers --}}
            <div class="space-y-2.5">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">الطبقات</p>
                <button wire:click="toggleServices"
                    class="flex items-center gap-2.5 w-full px-3 py-2.5 rounded-xl text-xs font-medium transition-all duration-150
                    {{ $showServices ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50' : 'bg-slate-50 text-slate-400 hover:text-slate-600 border border-transparent' }}">
                    <span class="w-3 h-3 rounded-full {{ $showServices ? 'bg-emerald-500 shadow-sm shadow-emerald-500/30' : 'bg-slate-300' }}"></span>
                    <span class="flex-1 text-right">الخدمات</span>
                    <span class="text-[10px] {{ $showServices ? 'text-emerald-500 font-medium' : 'text-slate-300' }}">{{ count($services) }}</span>
                </button>
                <button wire:click="toggleRequests"
                    class="flex items-center gap-2.5 w-full px-3 py-2.5 rounded-xl text-xs font-medium transition-all duration-150
                    {{ $showRequests ? 'bg-red-50 text-red-700 border border-red-200/50' : 'bg-slate-50 text-slate-400 hover:text-slate-600 border border-transparent' }}">
                    <span class="w-3 h-3 rounded-full {{ $showRequests ? 'bg-red-500 shadow-sm shadow-red-500/30' : 'bg-slate-300' }}"></span>
                    <span class="flex-1 text-right">الطلبات</span>
                    <span class="text-[10px] {{ $showRequests ? 'text-red-500 font-medium' : 'text-slate-300' }}">{{ count($requests) }}</span>
                </button>
                <button wire:click="toggleOpportunities"
                    class="flex items-center gap-2.5 w-full px-3 py-2.5 rounded-xl text-xs font-medium transition-all duration-150
                    {{ $showOpportunities ? 'bg-blue-50 text-blue-700 border border-blue-200/50' : 'bg-slate-50 text-slate-400 hover:text-slate-600 border border-transparent' }}">
                    <span class="w-3 h-3 rounded-full {{ $showOpportunities ? 'bg-blue-500 shadow-sm shadow-blue-500/30' : 'bg-slate-300' }}"></span>
                    <span class="flex-1 text-right">الفرص</span>
                    <span class="text-[10px] {{ $showOpportunities ? 'text-blue-500 font-medium' : 'text-slate-300' }}">{{ count($opportunities) }}</span>
                </button>
            </div>

            {{-- Category filter --}}
            <div class="space-y-2">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">الفئة</p>
                <select wire:model.live="categoryFilter"
                    class="w-full text-xs rounded-xl border-slate-200 bg-slate-50 px-3 py-2.5 text-slate-700 focus:border-emerald-500 focus:ring-emerald-500/30 transition-all duration-150">
                    <option value="">جميع الفئات</option>
                    @foreach (['medical', 'transport', 'farming', 'education', 'housing', 'emergency', 'technology', 'social', 'infrastructure', 'general'] as $cat)
                        <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Urgency filter --}}
            <div class="space-y-2">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">الإلحاح (الطلبات)</p>
                <select wire:model.live="urgencyFilter"
                    class="w-full text-xs rounded-xl border-slate-200 bg-slate-50 px-3 py-2.5 text-slate-700 focus:border-emerald-500 focus:ring-emerald-500/30 transition-all duration-150">
                    <option value="">جميع مستويات الإلحاح</option>
                    @foreach (['low', 'medium', 'high', 'critical'] as $level)
                        <option value="{{ $level }}">{{ ucfirst($level) }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Summary --}}
            <div class="pt-2 border-t border-slate-100">
                <p class="text-[10px] text-slate-400">
                    {{ $totalMarkers }} نقطة على الخريطة
                </p>
            </div>
        </div>
    </div>

    {{-- Map or Empty State --}}
    @if ($hasData)
        <div wire:ignore id="community-map" class="h-[75vh] w-full rounded-2xl shadow-sm border border-slate-200/60 z-0"></div>
    @else
        <div class="h-[75vh] w-full rounded-2xl shadow-sm border border-slate-200/60 bg-gradient-to-br from-slate-50 to-slate-100 flex items-center justify-center">
            <div class="text-center max-w-sm">
                <div class="w-16 h-16 rounded-2xl bg-white shadow-sm border border-slate-200 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-slate-700 mb-1">لا توجد بيانات مواقع للمجتمع بعد</h3>
                <p class="text-sm text-slate-400 leading-relaxed">ستظهر النقاط على الخريطة عندما يضيف أفراد المجتمع خدمات أو طلبات أو فرص مع المواقع. قم بتمكين الموقع عند إنشاء إدخالات جديدة لتظهر على الخريطة.</p>
            </div>
        </div>
    @endif

    {{-- Legend --}}
    @if ($hasData)
        <div class="absolute bottom-6 right-4 z-[1000] bg-white/90 backdrop-blur-sm rounded-xl shadow-sm border border-slate-200/60 px-3.5 py-2.5 flex items-center gap-4 text-[11px] text-slate-600">
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/30"></span> خدمات</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500 shadow-sm shadow-red-500/30"></span> طلبات</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500 shadow-sm shadow-blue-500/30"></span> فرص</span>
        </div>
    @endif

    {{-- JavaScript (unchanged) --}}
    @script
    <script>
        const services = @json($services);
        const requests = @json($requests);
        const opportunities = @json($opportunities);
        const centerLat = {{ $centerLat }};
        const centerLng = {{ $centerLng }};
        const hasData = {{ $hasData ? 'true' : 'false' }};

        if (hasData) {
            const mapId = 'community-map';

            if (!window._communityMap) {
                window._communityMap = L.map(mapId, {
                    zoomControl: true,
                    attributionControl: true,
                }).setView([centerLat, centerLng], 12);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(window._communityMap);

                setTimeout(() => window._communityMap.invalidateSize(), 200);

                window._markerGroup = L.layerGroup().addTo(window._communityMap);
            } else {
                window._communityMap.setView([centerLat, centerLng], 12);
            }

            window._markerGroup.clearLayers();

            const bounds = [];

            function esc(str) {
                if (!str) return '';
                return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            function timeAgo(dateStr) {
                if (!dateStr) return '';
                const diff = Date.now() - new Date(dateStr).getTime();
                const mins = Math.floor(diff / 60000);
                if (mins < 1) return 'Just now';
                if (mins < 60) return mins + 'm ago';
                const hrs = Math.floor(mins / 60);
                if (hrs < 24) return hrs + 'h ago';
                const days = Math.floor(hrs / 24);
                return days + 'd ago';
            }

            function popupContent(title, subtitle, desc, time, status) {
                return `<div dir="rtl" style="min-width:180px;max-width:260px;font-family:system-ui,sans-serif;line-height:1.4">
                    <div style="font-weight:600;font-size:13px;color:#1e293b;margin-bottom:2px">${esc(title)}</div>
                    <div style="font-size:11px;color:#64748b;margin-bottom:4px">${esc(subtitle)}</div>
                    ${desc ? `<div style="font-size:11px;color:#475569;margin-bottom:4px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">${esc(desc)}</div>` : ''}
                    <div style="display:flex;align-items:center;gap:8px;font-size:10px;color:#94a3b8;margin-top:2px">
                        ${time ? `<span>${time}</span>` : ''}
                        ${status ? `<span style="padding:1px 6px;border-radius:999px;background:#f1f5f9;color:#64748b;font-weight:500">${esc(status)}</span>` : ''}
                    </div>
                </div>`;
            }

            // Services
            services.forEach(function (s) {
                if (!s.location_lat || !s.location_lng) return;
                var m = L.circleMarker([s.location_lat, s.location_lng], {
                    radius: 8,
                    fillColor: '#10b981',
                    color: '#059669',
                    weight: 2,
                    fillOpacity: 0.9,
                }).addTo(window._markerGroup);

                m.bindPopup(popupContent(s.title, 'خدمة · ' + esc(s.category), s.description, timeAgo(s.created_at), 'موثقة'));
                m.on('mouseover', function () { this.setRadius(11); });
                m.on('mouseout', function () { this.setRadius(8); });
                bounds.push([s.location_lat, s.location_lng]);
            });

            // Requests
            const urgencyColors = {
                'critical': { fill: '#b91c1c', border: '#991b1b', label: 'حرج' },
                'high': { fill: '#dc2626', border: '#b91c1c', label: 'عالي' },
                'medium': { fill: '#ef4444', border: '#dc2626', label: 'متوسط' },
                'low': { fill: '#fca5a5', border: '#f87171', label: 'منخفض' },
            };

            requests.forEach(function (r) {
                if (!r.location_lat || !r.location_lng) return;
                var uc = urgencyColors[r.urgency_level] || urgencyColors.medium;

                var m = L.circleMarker([r.location_lat, r.location_lng], {
                    radius: uc.label === 'حرج' ? 10 : 8,
                    fillColor: uc.fill,
                    color: uc.border,
                    weight: uc.label === 'حرج' ? 3 : 2,
                    fillOpacity: 0.9,
                }).addTo(window._markerGroup);

                m.bindPopup(popupContent(r.title, 'طلب · ' + esc(r.category) + ' · ' + uc.label, r.description, timeAgo(r.created_at), 'مفتوح'));
                m.on('mouseover', function () { this.setRadius(uc.label === 'حرج' ? 13 : 11); });
                m.on('mouseout', function () { this.setRadius(uc.label === 'حرج' ? 10 : 8); });
                bounds.push([r.location_lat, r.location_lng]);
            });

            // Opportunities
            opportunities.forEach(function (o) {
                if (!o.location_lat || !o.location_lng) return;
                var m = L.circleMarker([o.location_lat, o.location_lng], {
                    radius: 8,
                    fillColor: '#3b82f6',
                    color: '#2563eb',
                    weight: 2,
                    fillOpacity: 0.9,
                }).addTo(window._markerGroup);

                m.bindPopup(popupContent(o.title, 'فرصة · ' + esc(o.type), o.description, timeAgo(o.created_at), 'نشط'));
                m.on('mouseover', function () { this.setRadius(11); });
                m.on('mouseout', function () { this.setRadius(8); });
                bounds.push([o.location_lat, o.location_lng]);
            });

            if (bounds.length > 0) {
                window._communityMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
            }

            setTimeout(() => window._communityMap.invalidateSize(), 100);
        }
    </script>
    @endscript
</div>
