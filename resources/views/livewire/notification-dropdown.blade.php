<div class="relative" x-data="{ open: @entangle('open') }">
    <button @click="$wire.toggle()" class="relative p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.251 24.251 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>
        @if ($unreadCount > 0)
            <span class="absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        @endif
    </button>

    {{-- Dropdown --}}
    @if ($open)
        <div class="absolute top-full left-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-200/60 overflow-hidden z-[2000]" @click.away="open = false; $wire.close()">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800">الإشعارات</h3>
                @if ($unreadCount > 0)
                    <button wire:click="markAllRead" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">تحديد الكل كمقروء</button>
                @endif
            </div>
            <div class="max-h-72 overflow-y-auto">
                @forelse ($notifications as $n)
                    <div class="flex items-start gap-3 px-4 py-3 {{ !$n->read_at ? 'bg-emerald-50/50' : '' }} hover:bg-slate-50 transition border-b border-slate-50 last:border-0">
                        <div class="w-7 h-7 rounded-lg bg-{{ !$n->read_at ? 'emerald' : 'slate' }}-100 flex items-center justify-center shrink-0 mt-0.5">
                            <span class="text-xs font-bold text-{{ !$n->read_at ? 'emerald' : 'slate' }}-600">{{ $n->fromUser?->initials() ?? '?' }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-slate-700 font-medium">{{ $n->title }}</p>
                            @if ($n->body)<p class="text-[11px] text-slate-500 truncate">{{ $n->body }}</p>@endif
                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $n->created_at->diffForHumans() }}</p>
                        </div>
                        @if (!$n->read_at)
                            <button wire:click="markAsRead({{ $n->id }})" class="shrink-0 p-1 rounded-lg hover:bg-emerald-100 text-emerald-500">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="px-4 py-8 text-center">
                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.251 24.251 0 0 1-5.714 0" /></svg>
                        <p class="text-xs text-slate-500">لا توجد إشعارات جديدة</p>
                    </div>
                @endforelse
            </div>
            <a href="{{ route('profile', ['tab' => 'notifications']) }}" class="block px-4 py-3 text-center text-xs font-medium text-emerald-600 hover:text-emerald-700 border-t border-slate-100 hover:bg-emerald-50/50 transition">
                عرض جميع الإشعارات
            </a>
        </div>
    @endif
</div>