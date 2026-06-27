<div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    <div class="flex items-center justify-between px-5 pt-4 pb-2">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                </svg>
            </div>
            <h3 class="text-sm font-semibold text-slate-800">خريطة المجتمع</h3>
        </div>
        <a href="{{ route('community-map') }}" class="inline-flex items-center gap-1 text-xs font-medium text-emerald-600 hover:text-emerald-700 transition-colors">
            عرض الخريطة الكاملة
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6" />
            </svg>
        </a>
    </div>

    @if ($hasData)
        <div class="relative mx-4 mb-4 aspect-video rounded-xl bg-gradient-to-br from-slate-900 to-slate-800 overflow-hidden shadow-inner">
            <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 30px 30px;"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(circle at 20% 30%, rgba(16,185,129,0.15) 0%, transparent 50%), radial-gradient(circle at 60% 50%, rgba(245,158,11,0.12) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(59,130,246,0.12) 0%, transparent 50%);"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-full h-full relative">
                    @foreach ($services as $marker)
                        <span class="absolute w-3 h-3 rounded-full bg-emerald-400 border-2 border-emerald-200 shadow-lg shadow-emerald-500/30"
                              style="left: {{ 10 + (abs(crc32($marker['id'].'lat')) % 80) }}%; top: {{ 10 + (abs(crc32($marker['id'].'lng')) % 80) }}%;">
                        </span>
                    @endforeach
                    @foreach ($requests as $marker)
                        <span class="absolute w-3 h-3 rounded-full bg-red-400 border-2 border-red-200 shadow-lg shadow-red-500/30"
                              style="left: {{ 10 + (abs(crc32(($marker['id']+100).'lat')) % 80) }}%; top: {{ 10 + (abs(crc32(($marker['id']+100).'lng')) % 80) }}%;">
                        </span>
                    @endforeach
                    @foreach ($opportunities as $marker)
                        <span class="absolute w-3 h-3 rounded-full bg-blue-400 border-2 border-blue-200 shadow-lg shadow-blue-500/30"
                              style="left: {{ 10 + (abs(crc32(($marker['id']+200).'lat')) % 80) }}%; top: {{ 10 + (abs(crc32(($marker['id']+200).'lng')) % 80) }}%;">
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="absolute bottom-2 right-2 flex items-center gap-2 text-[10px] text-slate-300 bg-slate-900/80 backdrop-blur-sm rounded-lg px-2.5 py-1.5 shadow-sm border border-white/10">
                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-400 shadow-sm shadow-emerald-400/50"></span> {{ count($services) }}</span>
                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-400 shadow-sm shadow-red-400/50"></span> {{ count($requests) }}</span>
                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-400 shadow-sm shadow-blue-400/50"></span> {{ count($opportunities) }}</span>
            </div>
        </div>
    @else
        <div class="mx-4 mb-4 aspect-video rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center border border-slate-200/60">
            <div class="text-center">
                <div class="w-12 h-12 rounded-2xl bg-white shadow-sm border border-slate-200 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                    </svg>
                </div>
                <p class="text-xs text-slate-400">لا توجد مواقع متاحة بعد</p>
            </div>
        </div>
    @endif
</div>
