<div class="relative" x-data="{ open: @entangle('open') }" @click.away="open = false; $wire.close()">
    <div class="relative">
        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        <input wire:model.live.debounce.300ms="query" type="text" placeholder="بحث في المنصة..."
            class="w-full rounded-xl border-slate-200 bg-slate-50 pr-10 pl-4 py-2.5 text-sm text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500/30 transition">
    </div>

    {{-- Results Dropdown --}}
    @if ($open && $totalCount > 0)
        <div class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl border border-slate-200/60 overflow-hidden z-[2000] max-h-96 overflow-y-auto">
            @php
                $groups = ['user' => 'الأشخاص', 'service' => 'الخدمات', 'request' => 'الطلبات', 'opportunity' => 'الفرص', 'event' => 'الفعاليات'];
                $icons = ['user' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0Zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0Z', 'service' => 'M11.42 15.17 17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63', 'request' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 003 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75', 'opportunity' => 'M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0Z', 'event' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'];
                $colors = ['user' => 'emerald', 'service' => 'emerald', 'request' => 'amber', 'opportunity' => 'blue', 'event' => 'purple'];
            @endphp
            @foreach ($groups as $key => $label)
                @php $items = array_filter($results, fn($r) => $r['type'] === $key); @endphp
                @if (count($items))
                    <div class="px-4 py-2 bg-slate-50 border-b border-slate-100">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                    </div>
                    @foreach ($items as $item)
                        <a href="{{ $item['url'] }}" @click="open = false" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition border-b border-slate-50 last:border-0">
                            <div class="w-7 h-7 rounded-lg bg-{{ $colors[$item['type']] }}-100 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5 text-{{ $colors[$item['type']] }}-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['type']] }}" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ $item['title'] }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $item['subtitle'] ?? '' }}</p>
                            </div>
                        </a>
                    @endforeach
                @endif
            @endforeach
        </div>
    @endif

    {{-- No Results --}}
    @if ($open && strlen(trim($query)) >= 2 && $totalCount === 0)
        <div class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl border border-slate-200/60 p-6 text-center z-[2000]">
            <p class="text-sm text-slate-500">لا توجد نتائج مطابقة لـ "{{ $query }}"</p>
        </div>
    @endif
</div>