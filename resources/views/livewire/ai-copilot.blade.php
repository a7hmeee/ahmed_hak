<div>
    {{-- Floating Button --}}
    <button wire:click="toggle"
        class="fixed bottom-6 left-6 z-50 w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-lg shadow-emerald-500/30 hover:shadow-xl hover:shadow-emerald-500/40 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center cursor-pointer">
        @if ($open)
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        @else
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
            </svg>
        @endif
    </button>

    {{-- Chat Panel --}}
    @if ($open)
        <div x-data="{ show: true }"
             x-show="show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
             class="fixed bottom-24 left-6 z-50 w-[380px] h-[560px] bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200/60 flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="shrink-0 px-5 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold">مساعد المجتمع الذكي</h3>
                            <p class="text-[10px] text-emerald-100">مدعوم بالذكاء الاصطناعي المحلي</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <button wire:click="clearChat" class="p-1.5 rounded-lg hover:bg-white/20 transition cursor-pointer" title="مسح المحادثة">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4" x-data x-ref="messages"
                 x-effect="$refs.messages.scrollTop = $refs.messages.scrollHeight">
                @forelse ($messages as $msg)
                    @if ($msg['role'] === 'user')
                        <div class="flex justify-end">
                            <div class="max-w-[85%] px-4 py-2.5 rounded-2xl rounded-br-md bg-emerald-500 text-white text-sm leading-relaxed">
                                {{ $msg['content'] }}
                                <div class="text-[10px] text-emerald-100 mt-1 text-left">{{ $msg['time'] }}</div>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-start">
                            <div class="max-w-[85%] space-y-2">
                                <div class="px-4 py-2.5 rounded-2xl rounded-bl-md bg-slate-100 text-slate-800 text-sm leading-relaxed">
                                    {!! nl2br(e($msg['content'])) !!}
                                </div>

                                @if (!empty($msg['explanation']))
                                    <div class="px-3 py-2 rounded-xl bg-blue-50 border border-blue-100 text-xs text-blue-700">
                                        <span class="font-semibold">الشرح:</span> {{ $msg['explanation'] }}
                                    </div>
                                @endif

                                @if (!empty($msg['confidence']))
                                    <div class="flex items-center gap-2 px-3">
                                        <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $msg['confidence'] }}%"></div>
                                        </div>
                                        <span class="text-[10px] text-slate-400 tabular-nums">{{ $msg['confidence'] }}%</span>
                                    </div>
                                @endif

                                @if (!empty($msg['suggestions']))
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($msg['suggestions'] as $suggestion)
                                            <button wire:click="useSuggestion('{{ addslashes($suggestion) }}')"
                                                class="px-3 py-1 rounded-full bg-white border border-slate-200 text-[11px] text-slate-600 hover:border-emerald-300 hover:text-emerald-600 transition-all duration-150 cursor-pointer">
                                                {{ $suggestion }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="text-[10px] text-slate-400">{{ $msg['time'] }}</div>
                            </div>
                        </div>
                    @endif
                @empty
                    {{-- Suggestions --}}
                    <div class="space-y-3 pt-4">
                        <p class="text-xs text-slate-400 text-center">اسأل عن أي شيء في المجتمع</p>
                        @foreach ($suggestions as $suggestion)
                            <button wire:click="useSuggestion('{{ addslashes($suggestion) }}')"
                                class="w-full text-right px-4 py-3 rounded-xl bg-slate-50 border border-slate-100 text-sm text-slate-700 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 transition-all duration-150 cursor-pointer">
                                {{ $suggestion }}
                            </button>
                        @endforeach
                    </div>
                @endforelse

                @if ($loading)
                    <div class="flex justify-start">
                        <div class="px-4 py-3 rounded-2xl rounded-bl-md bg-slate-100">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                                <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                                <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Input --}}
            <div class="shrink-0 px-4 py-3 border-t border-slate-100 bg-white/80 backdrop-blur-sm">
                <form wire:submit="send" class="flex items-center gap-2">
                    <input type="text" wire:model="input"
                           placeholder="اكتب سؤالك هنا..."
                           class="flex-1 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/10 transition-all duration-150">
                    <button type="submit"
                            class="shrink-0 w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center hover:bg-emerald-600 transition-colors duration-150 disabled:opacity-50 cursor-pointer"
                            {{ $loading ? 'disabled' : '' }}>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
