<div class="space-y-6">
    {{-- AI Summary --}}
    <livewire:ai-summary page="events" wire:key="summary-events-{{ now()->timestamp }}" />

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-500">الفعاليات والتجمعات المجتمعية القادمة</p>
        <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-purple-600 to-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-purple-500/20 hover:shadow-purple-500/30 hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            إنشاء فعالية
        </button>
    </div>

    {{-- Timeframe filter --}}
    <div class="flex items-center gap-2">
        @foreach ([
            ['value' => 'upcoming', 'label' => 'القادمة'],
            ['value' => 'ongoing', 'label' => 'الجارية'],
            ['value' => 'finished', 'label' => 'المنتهية'],
            ['value' => 'all', 'label' => 'الكل'],
        ] as $tf)
            <button wire:click="$set('filterTimeframe', '{{ $tf['value'] }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ $filterTimeframe === $tf['value'] ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $tf['label'] }}
            </button>
        @endforeach
    </div>

    {{-- Events list --}}
    @if ($this->events->count())
        <div class="space-y-4">
            @foreach ($this->events as $event)
                @php
                    $now = now();
                    $isPast = $event->event_date->isPast();
                    $statusLabel = $event->status->label();
                    if ($isPast && $event->status === App\Enums\EventStatus::Scheduled) {
                        $statusLabel = 'منتهية';
                    }
                    $statusColor = $event->status->color();
                    if ($event->status === App\Enums\EventStatus::Scheduled) {
                        $statusColor = $isPast ? 'slate' : 'blue';
                    }
                @endphp
                <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-start gap-4">
                        {{-- Date badge --}}
                        <div class="shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 flex flex-col items-center justify-center shadow-sm">
                            <span class="text-xs font-bold text-purple-600 uppercase">{{ $event->event_date->format('M') }}</span>
                            <span class="text-lg font-bold text-purple-700 -mt-0.5">{{ $event->event_date->format('d') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-sm font-semibold text-slate-800">{{ $event->title }}</h3>
                                <span class="inline-flex items-center rounded-full bg-{{ $statusColor }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $statusColor }}-600 border border-{{ $statusColor }}-200/50">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            <p class="text-sm text-slate-500 line-clamp-1">{{ $event->description }}</p>
                            <div class="flex flex-wrap items-center gap-3 mt-3">
                                <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    {{ $event->event_date->format('M j, Y g:i A') }}
                                </span>
                                @if ($event->location_text)
                                    <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        {{ $event->location_text }}
                                    </span>
                                @endif
                                @if ($event->max_attendees)
                                    <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                        </svg>
                                        {{ $event->registrations_count }}/{{ $event->max_attendees }} مسجل
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                        </svg>
                                        {{ $event->registrations_count }} مسجل
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="shrink-0 flex flex-col items-end gap-2">
                            <div class="flex items-center gap-1" dir="ltr">
                                <a href="{{ route('events.manage', $event) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-purple-600 hover:bg-purple-50 transition-all duration-150" title="الإدارة">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </a>
                                <button wire:click="edit({{ $event->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-purple-600 hover:bg-purple-50 transition-all duration-150">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                                <button wire:click="confirmDelete({{ $event->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all duration-150">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                            <a href="{{ route('events.manage', $event) }}" class="w-full text-center px-3 py-1.5 rounded-xl bg-gradient-to-br from-purple-600 to-purple-700 text-white text-xs font-semibold shadow-lg shadow-purple-500/20 hover:shadow-purple-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                الإدارة
                            </a>
                            @if ($event->status === App\Enums\EventStatus::Scheduled && !$isPast)
                                @if ($event->user_registered)
                                    <button wire:click="unregister({{ $event->id }})" class="w-full px-3 py-1.5 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white text-xs font-semibold shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                        إلغاء التسجيل
                                    </button>
                                @else
                                    <button wire:click="register({{ $event->id }})" class="w-full px-3 py-1.5 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                        تسجيل
                                    </button>
                                @endif
                                <button wire:click="cancelEvent({{ $event->id }})" class="w-full px-3 py-1.5 rounded-xl bg-gradient-to-br from-red-500 to-red-600 text-white text-xs font-semibold shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                    إلغاء الفعالية
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $this->events->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 mb-1">لا توجد فعاليات مجدولة بعد</h3>
            <p class="text-sm text-slate-400 mb-6">ستظهر الفعاليات القادمة هنا.</p>
            <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-purple-600 to-purple-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-purple-500/20 hover:shadow-purple-500/30 hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                إنشاء فعالية
            </button>
        </div>
    @endif

    {{-- Create/Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-slate-800">{{ $editingId ? 'تعديل الفعالية' : 'إنشاء فعالية' }}</h3>
                    <button wire:click="closeModal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">العنوان</label>
                        <input wire:model="form.title" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-100/50 transition">
                        @error('form.title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">الوصف</label>
                        <textarea wire:model="form.description" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-100/50 transition"></textarea>
                        @error('form.description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">تاريخ ووقت الفعالية</label>
                        <input wire:model="form.event_date" type="datetime-local" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-100/50 transition">
                        @error('form.event_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">الموقع</label>
                        <input wire:model="form.location_text" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-100/50 transition">
                        @error('form.location_text') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط العرض</label>
                            <input wire:model="form.location_lat" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-100/50 transition">
                            @error('form.location_lat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط الطول</label>
                            <input wire:model="form.location_lng" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-100/50 transition">
                            @error('form.location_lng') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">العدد الأقصى للحضور <span class="text-slate-400 font-normal">(اختياري)</span></label>
                        <input wire:model="form.max_attendees" type="number" min="1" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-purple-300 focus:outline-none focus:ring-2 focus:ring-purple-100/50 transition">
                        @error('form.max_attendees') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                        <button type="submit" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-purple-600 to-purple-700 text-sm font-semibold text-white shadow-lg shadow-purple-500/20 hover:shadow-purple-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            {{ $editingId ? 'تعديل' : 'إنشاء' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if ($confirmingDeleteId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="cancelDelete"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200 w-full max-w-sm p-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">حذف الفعالية؟</h3>
                <p class="text-sm text-slate-500 mb-6">لا يمكن التراجع عن هذا الإجراء.</p>
                <div class="flex items-center justify-center gap-3">
                    <button wire:click="cancelDelete" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                    <button wire:click="delete" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-red-600 to-red-700 text-sm font-semibold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:-translate-y-0.5 transition-all duration-200">حذف</button>
                </div>
            </div>
        </div>
    @endif
</div>
