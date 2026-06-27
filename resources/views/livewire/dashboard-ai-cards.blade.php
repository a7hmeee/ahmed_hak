<div class="space-y-5">
    {{-- Loading --}}
    @if ($loading)
        <div class="flex items-center justify-center py-12">
            <div class="flex items-center gap-3 text-sm text-slate-400">
                <svg class="w-5 h-5 animate-spin text-emerald-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                AI is analyzing community data...
            </div>
        </div>
    @elseif ($hasData)
        <div class="flex items-center justify-between mb-1">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456z" />
                    </svg>
                </div>
                <h2 class="text-sm font-semibold text-slate-800">ذكاء المجتمع الاصطناعي</h2>
                <span class="flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-medium border border-emerald-200/50">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    مباشر
                </span>
            </div>
            <button wire:click="refresh" class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-all duration-150">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" />
                </svg>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {{-- Community Health --}}
            @if ($cards['community_health'] ?? null)
                <div class="group bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center group-hover:scale-110 transition-all duration-200">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xs font-semibold text-slate-700">صحة المجتمع</h3>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold tabular-nums {{ $cards['community_health']['color'] === 'emerald' ? 'text-emerald-600' : ($cards['community_health']['color'] === 'blue' ? 'text-blue-600' : ($cards['community_health']['color'] === 'amber' ? 'text-amber-600' : 'text-red-600')) }}">
                            {{ $cards['community_health']['score'] }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium border
                            {{ $cards['community_health']['color'] === 'emerald' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($cards['community_health']['color'] === 'blue' ? 'bg-blue-50 text-blue-700 border-blue-200' : ($cards['community_health']['color'] === 'amber' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-red-50 text-red-700 border-red-200')) }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $cards['community_health']['color'] === 'emerald' ? 'bg-emerald-500' : ($cards['community_health']['color'] === 'blue' ? 'bg-blue-500' : ($cards['community_health']['color'] === 'amber' ? 'bg-amber-500' : 'bg-red-500')) }}"></span>
                            {{ $cards['community_health']['status'] }}
                        </span>
                    </div>
                </div>
            @endif

            {{-- Highest Risk --}}
            @if ($cards['highest_risk'] ?? null)
                <div class="group bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center group-hover:scale-110 transition-all duration-200">
                            <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                        <h3 class="text-xs font-semibold text-slate-700">أعلى مخاطرة</h3>
                    </div>
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $cards['highest_risk']['title'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $cards['highest_risk']['description'] }}</p>
                </div>
            @endif

            {{-- Most Needed Service --}}
            @if ($cards['most_needed_service'] ?? null)
                <div class="group bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center group-hover:scale-110 transition-all duration-200">
                            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63" />
                            </svg>
                        </div>
                        <h3 class="text-xs font-semibold text-slate-700">الخدمة الأكثر طلباً</h3>
                    </div>
                    <p class="text-sm font-semibold text-slate-800">{{ $cards['most_needed_service']['label'] ?? $cards['most_needed_service']['category'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $cards['most_needed_service']['count'] ?? 0 }} طلب مفتوح</p>
                </div>
            @endif

            {{-- Fastest Growing --}}
            @if ($cards['fastest_growing_category'] ?? null)
                <div class="group bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:scale-110 transition-all duration-200">
                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                        </div>
                        <h3 class="text-xs font-semibold text-slate-700">الأسرع نمواً</h3>
                    </div>
                    <p class="text-sm font-semibold text-slate-800">{{ $cards['fastest_growing_category']['label'] ?? $cards['fastest_growing_category']['category'] ?? 'N/A' }}</p>
                    <p class="text-xs {{ ($cards['fastest_growing_category']['growth_rate'] ?? 0) > 0 ? 'text-emerald-600' : 'text-slate-500' }}">
                        {{ $cards['fastest_growing_category']['growth_rate'] ?? 0 }}% نمو
                    </p>
                </div>
            @endif

            {{-- AI Recommendation --}}
            @if ($cards['ai_recommendation'] ?? null)
                <div class="group bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center group-hover:scale-110 transition-all duration-200">
                            <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                            </svg>
                        </div>
                        <h3 class="text-xs font-semibold text-slate-700">توصية الذكاء الاصطناعي</h3>
                    </div>
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $cards['ai_recommendation']['title'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $cards['ai_recommendation']['description'] }}</p>
                </div>
            @endif

            {{-- Top Provider --}}
            @if ($cards['top_provider'] ?? null)
                <div class="group bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center group-hover:scale-110 transition-all duration-200">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <h3 class="text-xs font-semibold text-slate-700">أفضل مزود خدمة</h3>
                    </div>
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $cards['top_provider']['name'] ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $cards['top_provider']['services_count'] ?? 0 }} خدمات</p>
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-8 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                </svg>
            </div>
            <p class="text-sm text-slate-400">لا توجد بيانات كافية لتحليل الذكاء الاصطناعي</p>
        </div>
    @endif
</div>
