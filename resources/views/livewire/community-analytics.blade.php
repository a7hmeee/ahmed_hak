<div class="space-y-6">
    {{-- AI Summary --}}
    <livewire:ai-summary page="analytics" wire:key="summary-analytics-{{ now()->timestamp }}" />

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    @if ($hasData)
        {{-- Ratio cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            <div class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center group-hover:scale-110 transition-all duration-200">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" /></svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($ratio['services']) }}</p>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">خدمات نشطة</p>
            </div>
            <div class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center"><svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75" /></svg></div>
                </div>
                <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($ratio['requests']) }}</p>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">طلبات مفتوحة</p>
            </div>
            <div class="group relative bg-white rounded-2xl border border-slate-200/60 p-5 hover:shadow-lg transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center"><svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg></div>
                </div>
                <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($ratio['opportunities']) }}</p>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">فرص متاحة</p>
            </div>
            <div class="group relative bg-white rounded-2xl border border-slate-200/60 p-5 hover:shadow-lg transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center"><svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg></div>
                </div>
                <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($ratio['events']) }}</p>
                <p class="text-xs text-slate-500 mt-0.5 font-medium">فعاليات قادمة</p>
            </div>
        </div>

        {{-- Charts Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
            {{-- Urgency Distribution Pie Chart --}}
            <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">توزيع مستويات الإلحاح</h3>
                @if (count($urgencyDistribution) > 0)
                    <div class="relative h-64">
                        <canvas wire:ignore id="urgencyChart" class="!h-full !w-full"></canvas>
                    </div>
                @else
                    <p class="text-sm text-slate-500 text-center py-8">لا توجد بيانات</p>
                @endif
            </div>

            {{-- Top Service Categories Bar Chart --}}
            <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">أفضل فئات الخدمات</h3>
                @if (count($topServiceCategories) > 0)
                    <div class="relative h-64">
                        <canvas wire:ignore id="topCategoriesChart" class="!h-full !w-full"></canvas>
                    </div>
                @else
                    <p class="text-sm text-slate-500 text-center py-8">لا توجد بيانات</p>
                @endif
            </div>

            {{-- Activity Timeline Line Chart --}}
            <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 lg:col-span-2">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">النشاط (آخر 14 يوماً)</h3>
                @if (count($activityTimeline) > 0)
                    <div class="relative h-64">
                        <canvas wire:ignore id="activityTimelineChart" class="!h-full !w-full"></canvas>
                    </div>
                @else
                    <p class="text-sm text-slate-500 text-center py-8">لا توجد بيانات</p>
                @endif
            </div>
        </div>

        {{-- Chart Initialization Script --}}
        @script
        <script>
            const urgencyData = @json($urgencyDistribution);
            const topCategoriesData = @json($topServiceCategories);
            const timelineData = @json($activityTimeline);

            const urgencyLabels = urgencyData.map(d => d.level);
            const urgencyValues = urgencyData.map(d => d.count);
            const urgencyColors = {'critical': '#ef4444', 'high': '#f97316', 'medium': '#f59e0b', 'low': '#94a3b8'};

            if (urgencyData.length > 0 && document.getElementById('urgencyChart')) {
                new Chart(document.getElementById('urgencyChart'), {
                    type: 'doughnut',
                    data: {
                        labels: urgencyLabels.map(l => ({critical: 'حرج', high: 'عالي', medium: 'متوسط', low: 'منخفض'})[l] || l),
                        datasets: [{
                            data: urgencyValues,
                            backgroundColor: urgencyLabels.map(l => urgencyColors[l] || '#94a3b8'),
                            borderWidth: 2,
                            borderColor: '#fff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12 } }
                        }
                    }
                });
            }

            if (topCategoriesData.length > 0 && document.getElementById('topCategoriesChart')) {
                const colors = ['#10b981','#3b82f6','#8b5cf6','#f59e0b','#ef4444'];
                new Chart(document.getElementById('topCategoriesChart'), {
                    type: 'bar',
                    data: {
                        labels: topCategoriesData.map(d => d.category),
                        datasets: [{
                            label: 'عدد الخدمات',
                            data: topCategoriesData.map(d => d.count),
                            backgroundColor: colors.slice(0, topCategoriesData.length),
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                            y: { grid: { display: false }, ticks: { font: { size: 11 } } }
                        }
                    }
                });
            }

            if (timelineData.length > 0 && document.getElementById('activityTimelineChart')) {
                new Chart(document.getElementById('activityTimelineChart'), {
                    type: 'line',
                    data: {
                        labels: timelineData.map(d => {
                            const date = new Date(d.date + 'T00:00:00');
                            return date.toLocaleDateString('en', { month: 'short', day: 'numeric' });
                        }),
                        datasets: [{
                            label: 'النشاطات',
                            data: timelineData.map(d => d.count),
                            fill: true,
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderColor: '#10b981',
                            borderWidth: 2,
                            pointBackgroundColor: '#10b981',
                            pointRadius: 4,
                            tension: 0.4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } }
                        }
                    }
                });
            }
        </script>
        @endscript
    @else
        {{-- Empty state --}}
        <div class="flex flex-col items-center justify-center py-20">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
            </div>
            <h2 class="text-lg font-semibold text-slate-700 mb-1">لا توجد بيانات متاحة</h2>
            <p class="text-sm text-slate-400 max-w-sm text-center leading-relaxed">سيتم ملء التحليلات مع نمو المجتمع.</p>
        </div>
    @endif
</div>