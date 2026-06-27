<div class="space-y-6">
    {{-- AI Summary --}}
    <livewire:ai-summary page="services" wire:key="summary-services-{{ now()->timestamp }}" />

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-sm text-slate-500">الخدمات المتاحة في مجتمعك</p>
        </div>
        <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            إضافة خدمة
        </button>
    </div>

    {{-- Search + Filters --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <div class="relative">
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="البحث عن خدمات..." class="w-full rounded-2xl border border-slate-200 bg-white pr-10 pl-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
            </div>
        </div>
        <select wire:model.live="filterCategory" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
            <option value="">جميع الفئات</option>
            @foreach (App\Enums\Category::cases() as $cat)
                <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
            @endforeach
        </select>
        <select wire:model.live="filterAvailability" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
            <option value="">جميع الحالات</option>
            @foreach (App\Enums\ServiceStatus::cases() as $s)
                <option value="{{ $s->value }}">{{ $s->label() }}</option>
            @endforeach
        </select>
        <select wire:model.live="filterVerification" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
            <option value="">جميع حالات التحقق</option>
            @foreach (App\Enums\VerificationStatus::cases() as $v)
                <option value="{{ $v->value }}">{{ $v->label() }}</option>
            @endforeach
        </select>
    </div>

    {{-- Services grid --}}
    @if ($this->services->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach ($this->services as $service)
                <div class="group relative bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center group-hover:scale-110 group-hover:from-emerald-100 group-hover:to-emerald-200 transition-all duration-200">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" />
                            </svg>
                        </div>
                        <div class="flex items-center gap-1" dir="ltr">
                            <button wire:click="edit({{ $service->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-all duration-150">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                            <button wire:click="confirmDelete({{ $service->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all duration-150">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-800 mb-1">{{ $service->title }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed line-clamp-2">{{ $service->description }}</p>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 rounded-full bg-{{ $service->availability_status->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $service->availability_status->color() }}-600 border border-{{ $service->availability_status->color() }}-200/50">
                            {{ $service->availability_status->label() }}
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-{{ $service->verification_status->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $service->verification_status->color() }}-600 border border-{{ $service->verification_status->color() }}-200/50">
                            {{ $service->verification_status->label() }}
                        </span>
                        <span class="inline-flex items-center gap-1 text-xs text-emerald-600">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75" /></svg>
                            {{ $service->requests_count ?? 0 }} طلب
                        </span>
                        <span class="inline-flex items-center gap-1 text-xs text-amber-600">
                            @if ($service->ratings_count > 0)
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= round($service->ratings_avg_rating))
                                        <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 24 24" stroke-width="0" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 fill-none text-amber-300" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    @endif
                                @endfor
                                <span class="mr-1 text-slate-400">({{ $service->ratings_count }})</span>
                            @else
                                <span class="text-slate-400">لا توجد تقييمات</span>
                            @endif
                        </span>
                        <span class="text-xs text-slate-400 mr-auto">{{ $service->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <a href="{{ route('services.manage', $service) }}" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            الإدارة
                        </a>
                        <div class="flex items-center gap-1">
                            @if (!$service->user_rated && $service->user_id !== auth()->id())
                                @if ($service->user_completed_request)
                                    <button wire:click="openRating({{ $service->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 text-white text-xs font-semibold shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                        تقييم
                                    </button>
                                @else
                                    <span class="text-[10px] text-slate-400">التقييم متاح بعد اكتمال الخدمة</span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $this->services->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 mb-1">لا توجد خدمات متاحة بعد</h3>
            <p class="text-sm text-slate-400 mb-6">كن أول من يضيف خدمة للمجتمع.</p>
            <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                إضافة خدمة
            </button>
        </div>
    @endif

    {{-- Create/Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-slate-800">{{ $editingId ? 'تعديل الخدمة' : 'إضافة خدمة' }}</h3>
                    <button wire:click="closeModal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">العنوان</label>
                        <input wire:model="form.title" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                        @error('form.title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">الوصف</label>
                        <textarea wire:model="form.description" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition"></textarea>
                        @error('form.description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">الفئة</label>
                            <select wire:model="form.category" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                                <option value="">اختر...</option>
                                @foreach (App\Enums\Category::cases() as $cat)
                                    <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                @endforeach
                            </select>
                            @error('form.category') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">رقم الاتصال</label>
                            <input wire:model="form.contact_phone" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                            @error('form.contact_phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط العرض</label>
                            <input wire:model="form.location_lat" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                            @error('form.location_lat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط الطول</label>
                            <input wire:model="form.location_lng" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                            @error('form.location_lng') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">حالة التوفّر</label>
                            <select wire:model="form.availability_status" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                                @foreach (App\Enums\ServiceStatus::cases() as $s)
                                    <option value="{{ $s->value }}">{{ $s->label() }}</option>
                                @endforeach
                            </select>
                            @error('form.availability_status') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">حالة التحقق</label>
                            <select wire:model="form.verification_status" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                                @foreach (App\Enums\VerificationStatus::cases() as $v)
                                    <option value="{{ $v->value }}">{{ $v->label() }}</option>
                                @endforeach
                            </select>
                            @error('form.verification_status') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                        <button type="submit" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            {{ $editingId ? 'تعديل' : 'إنشاء' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Rating Modal --}}
    @if ($ratingForId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeRating"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200 w-full max-w-md p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-slate-800">تقييم الخدمة</h3>
                    <button wire:click="closeRating" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="rate" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-3 text-center">اختر تقييمك</label>
                        <div class="flex items-center justify-center gap-2" dir="ltr">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="$set('ratingValue', {{ $i }})" class="p-1.5 rounded-xl transition-all duration-150 {{ $ratingValue >= $i ? 'scale-110' : 'opacity-40 hover:opacity-70' }}">
                                    <svg class="w-8 h-8 {{ $ratingValue >= $i ? 'fill-amber-400 text-amber-400' : 'fill-none text-slate-300' }}" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        @error('ratingValue') <p class="mt-1 text-xs text-red-500 text-center">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">مراجعة <span class="text-slate-400 font-normal">(اختياري)</span></label>
                        <textarea wire:model="ratingReview" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition" placeholder="شارك تجربك مع هذه الخدمة..."></textarea>
                        @error('ratingReview') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeRating" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                        <button type="submit" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 text-sm font-semibold text-white shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            تقييم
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
                <h3 class="text-lg font-semibold text-slate-800 mb-2">حذف الخدمة؟</h3>
                <p class="text-sm text-slate-500 mb-6">لا يمكن التراجع عن هذا الإجراء.</p>
                <div class="flex items-center justify-center gap-3">
                    <button wire:click="cancelDelete" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                    <button wire:click="delete" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-red-600 to-red-700 text-sm font-semibold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:-translate-y-0.5 transition-all duration-200">حذف</button>
                </div>
            </div>
        </div>
    @endif
</div>
