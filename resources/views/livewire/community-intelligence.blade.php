<div class="space-y-6">
    {{-- AI Summary --}}
    <livewire:ai-summary page="intelligence" wire:key="summary-intelligence-{{ now()->timestamp }}" />

    {{-- Header --}}
    @if ($hasData)
        <div class="relative overflow-hidden bg-gradient-to-br from-slate-800 via-slate-900 to-slate-900 rounded-2xl shadow-xl shadow-slate-900/10 border border-white/5 p-6 md:p-8">
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
            <div class="absolute top-0 left-0 w-64 h-64 bg-emerald-500/5 rounded-full blur-3xl -translate-x-1/3 -translate-y-1/3"></div>
            <div class="relative flex items-start justify-between">
                <div class="space-y-1">
                    <h1 class="text-xl md:text-2xl font-bold tracking-tight text-white">ذكاء المجتمع</h1>
                    <p class="text-slate-400 text-sm">تحليلات لحظية من نشاط المجتمع الحقيقي</p>
                </div>
                <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-medium border border-emerald-500/20 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    مباشر
                </span>
            </div>
        </div>
    @endif

    {{-- Top row: Pressure Index + Health Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
        {{-- Pressure Index --}}
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-400 to-rose-500 flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">مؤشر ضغط المجتمع</h2>
            </div>
            @if ($pressureScore > 0 || count($urgentNeeds) > 0)
                <div class="text-center py-2">
                    <div class="text-4xl font-bold tracking-tight tabular-nums {{ $pressureLabel === 'High Pressure' ? 'text-red-500' : ($pressureLabel === 'Moderate Pressure' ? 'text-amber-500' : ($pressureLabel === 'Low Activity' ? 'text-blue-500' : 'text-emerald-500')) }}">
                        {{ number_format($pressureScore) }}
                    </div>
                    <div class="mt-1.5">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium border
                            {{ $pressureLabel === 'High Pressure' ? 'bg-red-50 text-red-700 border-red-200' : ($pressureLabel === 'Moderate Pressure' ? 'bg-amber-50 text-amber-700 border-amber-200' : ($pressureLabel === 'Low Activity' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200')) }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $pressureLabel === 'High Pressure' ? 'bg-red-500' : ($pressureLabel === 'Moderate Pressure' ? 'bg-amber-500' : ($pressureLabel === 'Low Activity' ? 'bg-blue-500' : 'bg-emerald-500')) }}"></span>
                            {{ $pressureLabel === 'High Pressure' ? 'ضغط مرتفع' : ($pressureLabel === 'Moderate Pressure' ? 'ضغط معتدل' : ($pressureLabel === 'Low Activity' ? 'نشاط منخفض' : 'مستقر')) }}
                        </span>
                    </div>
                </div>
            @else
                <div class="py-6 text-center">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <p class="text-xs text-slate-400">لا توجد بيانات لحساب مؤشر الضغط</p>
                </div>
            @endif
        </div>

        {{-- Health Status --}}
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">صحة المجتمع</h2>
            </div>
            @if ($healthStatus['status'])
                <div class="text-center py-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold border
                        {{ $healthStatus['color'] === 'red' ? 'bg-red-50 text-red-700 border-red-200' : ($healthStatus['color'] === 'amber' ? 'bg-amber-50 text-amber-700 border-amber-200' : ($healthStatus['color'] === 'emerald' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-blue-50 text-blue-700 border-blue-200')) }}">
                        <span class="w-2 h-2 rounded-full {{ $healthStatus['color'] === 'red' ? 'bg-red-500' : ($healthStatus['color'] === 'amber' ? 'bg-amber-500' : ($healthStatus['color'] === 'emerald' ? 'bg-emerald-500' : 'bg-blue-500')) }}"></span>
                        {{ $healthStatus['status'] === 'Excellent' ? 'ممتازة' : ($healthStatus['status'] === 'Good' ? 'جيدة' : ($healthStatus['status'] === 'Fair' ? 'متوسطة' : ($healthStatus['status'] === 'Poor' ? 'ضعيفة' : $healthStatus['status']))) }}
                    </span>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $healthStatus['explanation'] }}</p>
                </div>
            @else
                <div class="py-6 text-center">
                    <p class="text-xs text-slate-400">لا توجد بيانات صحة المجتمع</p>
                </div>
            @endif
        </div>

        {{-- Most Active Domain --}}
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">المجال الأكثر نشاطاً</h2>
            </div>
            @if ($activeDomain)
                <div class="text-center py-2">
                    <div class="text-2xl font-bold text-slate-800 capitalize">{{ $activeDomain['category'] }}</div>
                    <p class="text-sm text-slate-500 mt-1">{{ number_format($activeDomain['count']) }} عنصر نشط</p>
                    <div class="mt-3 w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-blue-400 to-indigo-500 transition-all duration-500" style="width: 100%"></div>
                    </div>
                </div>
            @else
                <div class="py-6 text-center">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                        </svg>
                    </div>
                    <p class="text-xs text-slate-400">لا نشاط للفئات بعد</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Second row: Urgent Needs + Resolution Rate --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
        {{-- Urgent Need Detector --}}
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">كشف الاحتياجات العاجلة</h2>
            </div>
            @if (count($urgentNeeds) > 0)
                <div class="space-y-2">
                    @foreach ($urgentNeeds as $need)
                        <div class="flex items-start gap-3 p-3 rounded-xl {{ $loop->first ? 'bg-red-50 border border-red-100' : 'hover:bg-slate-50 transition-all duration-150' }}">
                            <span class="w-1.5 h-1.5 rounded-full mt-1.5 shrink-0 
                                {{ $need['color'] === 'red' ? 'bg-red-500' : ($need['color'] === 'orange' ? 'bg-orange-500' : ($need['color'] === 'amber' ? 'bg-amber-500' : 'bg-slate-400')) }}"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ $need['title'] }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[10px] text-slate-400 capitalize">{{ $need['category'] }}</span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded-full font-medium border
                                        {{ $need['color'] === 'red' ? 'bg-red-50 text-red-600 border-red-200' : ($need['color'] === 'orange' ? 'bg-orange-50 text-orange-600 border-orange-200' : ($need['color'] === 'amber' ? 'bg-amber-50 text-amber-600 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200')) }}">
                                        {{ $need['urgency'] }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">{{ $need['created'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400">لا توجد احتياجات عاجلة للمجتمع</p>
                </div>
            @endif
        </div>

        {{-- Resolution Rate --}}
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">تحليلات معدل الحل</h2>
            </div>
            @if ($resolutionRate['total'] > 0)
                <div class="space-y-4">
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-3xl font-bold text-slate-800 tabular-nums">{{ $resolutionRate['rate'] }}%</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                <span class="text-emerald-600 font-medium">{{ number_format($resolutionRate['resolved']) }} تم الحل</span>
                                <span class="text-slate-300 mx-1">·</span>
                                <span class="text-amber-600 font-medium">{{ number_format($resolutionRate['open']) }} مفتوح</span>
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium border
                            {{ $resolutionRate['rate'] <= 40 ? 'bg-red-50 text-red-700 border-red-200' : ($resolutionRate['rate'] <= 70 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200') }}">
                            {{ $resolutionRate['rate'] <= 40 ? 'بحاجة للتحسين' : ($resolutionRate['rate'] <= 70 ? 'مقبول' : 'ممتاز') }}
                        </span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500
                            {{ $resolutionRate['rate'] <= 40 ? 'bg-red-500' : ($resolutionRate['rate'] <= 70 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                            style="width: {{ $resolutionRate['rate'] }}%">
                        </div>
                    </div>
                </div>
            @else
                <div class="py-8 text-center">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400">لا توجد بيانات حل متاحة</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Activity Signal --}}
    <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">إشارة النشاط اللحظي</h2>
            </div>
            @if (count($activities) > 0)
                <span class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-medium border border-emerald-200/50">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    مباشر
                </span>
            @endif
        </div>

        @if (count($activities) > 0)
            <div class="divide-y divide-slate-100">
                @foreach ($activities as $activity)
                    <div class="flex items-start gap-3.5 py-3 first:pt-0 last:pb-0">
                        <div class="relative flex flex-col items-center">
                            <span class="w-2 h-2 rounded-full bg-purple-400 ring-2 ring-purple-50 shrink-0"></span>
                            @if (!$loop->last)
                                <div class="w-px flex-1 bg-slate-200 mt-1.5"></div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0 pb-1">
                            <p class="text-sm text-slate-600">
                                <span class="font-semibold text-slate-800">{{ $activity['user'] ?? 'النظام' }}</span>
                                {{ $activity['description'] }}
                            </p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $activity['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-8 text-center">
                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-2">
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                    </svg>
                </div>
                <p class="text-sm text-slate-400">لا يوجد نشاط حديث في النظام</p>
            </div>
        @endif
    </div>

    {{-- AI Insights --}}
    @if (count($insights) > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">رؤى ذكاء المجتمع</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($insights as $insight)
                    <div class="p-4 rounded-xl border {{ $insight['importance'] === 'high' ? 'bg-emerald-50 border-emerald-200/50' : 'bg-slate-50 border-slate-200/50' }}">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white shadow-sm border border-slate-200 flex items-center justify-center shrink-0">
                                @switch($insight['icon'])
                                    @case('chart')<svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>@break
                                    @case('star')<svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>@break
                                    @case('category')<svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /></svg>@break
                                    @case('users')<svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>@break
                                    @case('clock')<svg class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>@break
                                    @case('calendar')<svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>@break
                                @endswitch
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold text-slate-800">{{ $insight['title'] }}</p>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-medium {{ $insight['importance'] === 'high' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $insight['importance'] === 'high' ? 'مهم' : 'معلومات' }}</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $insight['description'] }}</p>
                                <p class="text-xs font-bold text-slate-700 mt-1 tabular-nums">{{ $insight['value'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Alerts --}}
    @if (count($alerts) > 0)
        <div class="space-y-3">
            @foreach ($alerts as $alert)
                <div class="flex items-start gap-3 p-4 rounded-2xl border
                    {{ $alert['type'] === 'critical' ? 'bg-red-50 border-red-200' : ($alert['type'] === 'warning' ? 'bg-amber-50 border-amber-200' : 'bg-blue-50 border-blue-200') }}">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0
                        {{ $alert['type'] === 'critical' ? 'bg-red-100' : ($alert['type'] === 'warning' ? 'bg-amber-100' : 'bg-blue-100') }}">
                        <svg class="w-4 h-4 {{ $alert['type'] === 'critical' ? 'text-red-600' : ($alert['type'] === 'warning' ? 'text-amber-600' : 'text-blue-600') }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            @if($alert['type'] === 'critical')<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            @elseif($alert['type'] === 'warning')<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            @else<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />@endif
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $alert['title'] }}</p>
                        <p class="text-xs text-slate-600">{{ $alert['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Global empty state --}}
    @if (!$hasData)
        <div class="flex flex-col items-center justify-center py-20">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-slate-700 mb-1">ذكاء المجتمع</h2>
            <p class="text-sm text-slate-400 max-w-sm text-center leading-relaxed">يتم احتساب التحليلات اللحظية من بيانات المجتمع الحقيقية. عندما يضيف السكان ومقدمو الخدمات الخدمات والطلبات والفرص، سيتم ملء مقاييس الذكاء تلقائياً.</p>
        </div>
    @endif
</div>
