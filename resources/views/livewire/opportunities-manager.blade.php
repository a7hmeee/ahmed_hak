<div class="space-y-6">
    {{-- AI Summary --}}
    <livewire:ai-summary page="opportunities" wire:key="summary-opportunities-{{ now()->timestamp }}" />

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-500">فرص التطوع والمشاركة المجتمعية</p>
        <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            نشر فرصة
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-2">
        <button wire:click="$set('filterType', '')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ !$filterType ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">جميع الأنواع</button>
        @foreach (App\Enums\OpportunityType::cases() as $type)
            <button wire:click="$set('filterType', '{{ $type->value }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ $filterType === $type->value ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $type->label() }}
            </button>
        @endforeach
        <span class="w-px bg-slate-200 mx-1"></span>
        <button wire:click="$set('filterStatus', '')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ !$filterStatus ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">جميع الحالات</button>
        @foreach (App\Enums\OpportunityStatus::cases() as $status)
            <button wire:click="$set('filterStatus', '{{ $status->value }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ $filterStatus === $status->value ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $status->label() }}
            </button>
        @endforeach
    </div>

    {{-- Opportunities grid --}}
    @if ($this->opportunities->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach ($this->opportunities as $opp)
                @php
                    $isExpired = $opp->expiry_date && $opp->expiry_date->isPast();
                    $displayStatus = $isExpired ? 'منتهية' : $opp->status->label();
                    $displayColor = $isExpired ? 'amber' : $opp->status->color();
                @endphp
                <div class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center rounded-full bg-{{ $opp->type->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $opp->type->color() }}-600 border border-{{ $opp->type->color() }}-200/50">
                            {{ $opp->type->label() }}
                        </span>
                        <span class="inline-flex items-center rounded-full bg-{{ $displayColor }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $displayColor }}-600 border border-{{ $displayColor }}-200/50">
                            {{ $displayStatus }}
                        </span>
                    </div>

                    <h3 class="text-sm font-semibold text-slate-800 mb-0.5">{{ $opp->title }}</h3>
                    @if ($opp->user)
                        <p class="text-xs text-slate-400 mb-2">بواسطة {{ $opp->user->name }}</p>
                    @endif
                    <p class="text-sm text-slate-500 leading-relaxed line-clamp-2">{{ $opp->description }}</p>

                    @if ($opp->requirements)
                        <p class="text-xs text-slate-400 mt-2 line-clamp-1">المتطلبات: {{ $opp->requirements }}</p>
                    @endif

                    <div class="mt-3 flex flex-wrap items-center gap-1.5">
                        <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                            {{ $opp->applications_count }} متقدم
                        </span>
                        <span class="text-xs text-slate-400">
                            @if ($opp->expiry_date)
                                @if ($isExpired)
                                    انتهت {{ $opp->expiry_date->diffForHumans() }}
                                @else
                                    تنتهي {{ $opp->expiry_date->diffForHumans() }}
                                @endif
                            @else
                                بدون انتهاء
                            @endif
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <div class="flex items-center gap-1" dir="ltr">
                            @if ($opp->status === App\Enums\OpportunityStatus::Active && !$isExpired)
                                @if ($opp->user_applied)
                                    <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-500 text-xs font-medium">تم التقديم</span>
                                @else
                                    <button wire:click="openApply({{ $opp->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                        تقديم
                                    </button>
                                @endif
                                <button wire:click="closeOpportunity({{ $opp->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-slate-700 to-slate-800 text-white text-xs font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                                    إغلاق
                                </button>
                            @endif
                            <a href="{{ route('opportunities.manage', $opp) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all duration-150" title="الإدارة">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </a>
                            <button wire:click="edit({{ $opp->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all duration-150">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                            <button wire:click="confirmDelete({{ $opp->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all duration-150">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $this->opportunities->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 mb-1">لا توجد فرص متاحة بعد</h3>
            <p class="text-sm text-slate-400 mb-6">ستظهر فرص المجتمع هنا.</p>
            <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                نشر فرصة
            </button>
        </div>
    @endif

    {{-- Create/Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-slate-800">{{ $editingId ? 'تعديل الفرصة' : 'نشر فرصة' }}</h3>
                    <button wire:click="closeModal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">العنوان</label>
                        <input wire:model="form.title" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition">
                        @error('form.title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">الوصف</label>
                        <textarea wire:model="form.description" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition"></textarea>
                        @error('form.description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">النوع</label>
                            <select wire:model="form.type" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition">
                                <option value="">اختر...</option>
                                @foreach (App\Enums\OpportunityType::cases() as $type)
                                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                @endforeach
                            </select>
                            @error('form.type') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">تاريخ الانتهاء</label>
                            <input wire:model="form.expiry_date" type="date" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition">
                            @error('form.expiry_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">الموقع</label>
                        <input wire:model="form.location_text" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition">
                        @error('form.location_text') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط العرض</label>
                            <input wire:model="form.location_lat" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition">
                            @error('form.location_lat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط الطول</label>
                            <input wire:model="form.location_lng" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition">
                            @error('form.location_lng') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">المتطلبات</label>
                        <textarea wire:model="form.requirements" rows="2" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition"></textarea>
                        @error('form.requirements') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                        <button type="submit" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 text-sm font-semibold text-white shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            {{ $editingId ? 'تعديل' : 'نشر' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Apply Modal --}}
    @if ($applyingForId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeApply"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200 w-full max-w-md p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-slate-800">تقديم على الفرصة</h3>
                    <button wire:click="closeApply" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="apply" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">رسالة <span class="text-slate-400 font-normal">(اختياري)</span></label>
                        <textarea wire:model="applyMessage" rows="4" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100/50 transition" placeholder":"أخبرنا عن نفسك..."></textarea>
                        @error('applyMessage') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeApply" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                        <button type="submit" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            تقديم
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
                <h3 class="text-lg font-semibold text-slate-800 mb-2">حذف الفرصة؟</h3>
                <p class="text-sm text-slate-500 mb-6">لا يمكن التراجع عن هذا الإجراء.</p>
                <div class="flex items-center justify-center gap-3">
                    <button wire:click="cancelDelete" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                    <button wire:click="delete" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-red-600 to-red-700 text-sm font-semibold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:-translate-y-0.5 transition-all duration-200">حذف</button>
                </div>
            </div>
        </div>
    @endif
</div>
