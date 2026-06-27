<div>
    @if ($open)
        <div class="fixed inset-0 z-[60]" x-data
             @keydown.escape.window="$wire.set('open', false)"
             @keydown.arrow-up.window="$wire.moveUp()"
             @keydown.arrow-down.window="$wire.moveDown()"
             @keydown.enter.window="$wire.selectCurrent()">

            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 wire:click="toggle"></div>

            {{-- Panel --}}
            <div class="relative max-w-lg mx-auto mt-[15vh] px-4"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">

                <div class="bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200/60 overflow-hidden">
                    {{-- Search --}}
                    <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100">
                        <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text" wire:model.live="search" id="cmd-search-input"
                               placeholder="ابحث عن أمر..."
                               class="flex-1 text-sm text-slate-800 placeholder-slate-400 focus:outline-none"
                               autofocus>
                        <kbd class="px-2 py-0.5 rounded bg-slate-100 text-[10px] text-slate-500 font-mono">ESC</kbd>
                    </div>

                    {{-- Results --}}
                    <div class="max-h-[320px] overflow-y-auto py-2">
                        @forelse ($filteredCommands as $index => $cmd)
                            <button wire:click="execute('{{ $cmd['id'] }}')"
                                class="w-full flex items-center gap-3 px-5 py-3 text-right transition-colors duration-100 cursor-pointer {{ $selectedIndex === $index ? 'bg-emerald-50 text-emerald-700' : 'hover:bg-slate-50 text-slate-700' }}">
                                <div class="w-8 h-8 rounded-lg {{ $selectedIndex === $index ? 'bg-emerald-100' : 'bg-slate-100' }} flex items-center justify-center shrink-0">
                                    @if ($cmd['route'])
                                        <svg class="w-4 h-4 {{ $selectedIndex === $index ? 'text-emerald-600' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 {{ $selectedIndex === $index ? 'text-emerald-600' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $cmd['label'] }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ $cmd['description'] ?? '' }}</p>
                                </div>
                                @if ($cmd['route'])
                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                    </svg>
                                @endif
                            </button>
                        @empty
                            <div class="px-5 py-8 text-center">
                                <p class="text-sm text-slate-400">لا توجد نتائج</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between px-5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                        <div class="flex items-center gap-3 text-[10px] text-slate-400">
                            <span class="flex items-center gap-1"><kbd class="px-1.5 py-0.5 rounded bg-slate-200 text-slate-500">↑↓</kbd> تنقل</span>
                            <span class="flex items-center gap-1"><kbd class="px-1.5 py-0.5 rounded bg-slate-200 text-slate-500">↵</kbd> تنفيذ</span>
                        </div>
                        <span class="text-[10px] text-slate-400">{{ count($filteredCommands) }} أمر</span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@script
<script>
    window.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            $wire.toggle();
        }
    });

    window.addEventListener('open-command-palette', function() {
        $wire.toggle();
    });

    Livewire.on('focus-search', () => {
        setTimeout(() => {
            const input = document.getElementById('cmd-search-input');
            if (input) input.focus();
        }, 100);
    });
</script>
@endscript
