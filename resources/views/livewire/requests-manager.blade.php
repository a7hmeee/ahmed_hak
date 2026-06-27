<div class="space-y-6">
    {{-- AI Summary --}}
    <livewire:ai-summary page="requests" wire:key="summary-requests-{{ now()->timestamp }}" />

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-500">طلبات المساعدة من أفراد المجتمع</p>
        <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-amber-600 to-amber-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            طلب جديد
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-2">
        <button wire:click="$set('filterUrgency', '')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ !$filterUrgency ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">الكل</button>
        @foreach (App\Enums\UrgencyLevel::cases() as $level)
            <button wire:click="$set('filterUrgency', '{{ $level->value }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ $filterUrgency === $level->value ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $level->label() }}
            </button>
        @endforeach
        <span class="w-px bg-slate-200 mx-1"></span>
        @foreach (App\Enums\RequestStatus::cases() as $status)
            <button wire:click="$set('filterStatus', '{{ $status->value }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all duration-150 {{ $filterStatus === $status->value ? 'bg-slate-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $status->label() }}
            </button>
        @endforeach
    </div>

    {{-- Requests list --}}
    @if ($this->requests->count())
        <div class="space-y-3">
            @foreach ($this->requests as $request)
                <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-semibold border"
                                    style="background-color: {{ match($request->urgency_level->value) { 'critical' => '#fef2f2', 'high' => '#fff7ed', 'medium' => '#fffbeb', 'low' => '#f8fafc', default => '#f8fafc' } }}; color: {{ match($request->urgency_level->value) { 'critical' => '#dc2626', 'high' => '#ea580c', 'medium' => '#d97706', 'low' => '#64748b', default => '#64748b' } }}; border-color: {{ match($request->urgency_level->value) { 'critical' => '#fecaca', 'high' => '#fed7aa', 'medium' => '#fde68a', 'low' => '#e2e8f0', default => '#e2e8f0' } }};">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                        style="background-color: {{ match($request->urgency_level->value) { 'critical' => '#dc2626', 'high' => '#ea580c', 'medium' => '#d97706', 'low' => '#64748b', default => '#64748b' } }};">
                                    </span>
                                    {{ $request->urgency_level->label() }}
                                </span>
                                <span class="inline-flex items-center rounded-full bg-{{ $request->status->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $request->status->color() }}-600 border border-{{ $request->status->color() }}-200/50">
                                    {{ $request->status->label() }}
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                    {{ $request->volunteers_count ?? 0 }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $request->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-sm font-semibold text-slate-800">{{ $request->title }}</h3>
                            <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $request->description }}</p>
                            <div class="flex flex-wrap items-center gap-3 mt-3">
                                <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                    </svg>
                                    {{ $request->category->label() }}
                                </span>
                                @if ($request->user)
                                    <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                            </svg>
                                        {{ $request->user->name }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="shrink-0 flex flex-col items-end gap-2">
                            <div class="flex items-center gap-1" dir="ltr">
                                <a href="{{ route('requests.manage', $request) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-all duration-150" title="الإدارة">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </a>
                                <button wire:click="edit({{ $request->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-all duration-150">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                                <button wire:click="confirmDelete({{ $request->id }})" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all duration-150">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                            <a href="{{ route('requests.manage', $request) }}" class="w-full text-center px-3 py-1.5 rounded-xl bg-gradient-to-br from-amber-600 to-amber-700 text-white text-xs font-semibold shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                الإدارة
                            </a>
                            @if ($request->status === App\Enums\RequestStatus::Open)
                                <button wire:click="markInProgress({{ $request->id }})" class="w-full px-3 py-1.5 rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 text-white text-xs font-semibold shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                    استلام
                                </button>
                            @elseif ($request->status === App\Enums\RequestStatus::InProgress)
                                <div class="flex gap-1.5">
                                    <button wire:click="markResolved({{ $request->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white text-xs font-semibold shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                                        حل
                                    </button>
                                    <button wire:click="markCancelled({{ $request->id }})" class="px-3 py-1.5 rounded-xl bg-gradient-to-br from-slate-500 to-slate-600 text-white text-xs font-semibold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                                        إلغاء
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $this->requests->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm shadow-slate-200/60 border border-slate-200/60 p-12 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 0 3 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75M3 12h.75m0 0h.75M3 9.75h.75m0 0H3m0 0h.75M3 15h.75m0 0H3" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 mb-1">لا توجد طلبات بعد</h3>
            <p class="text-sm text-slate-400 mb-6">ستظهر طلبات المجتمع هنا.</p>
            <button wire:click="create" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-amber-600 to-amber-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                طلب جديد
            </button>
        </div>
    @endif

    {{-- Create/Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-cloak>
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/20 border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-slate-800">{{ $editingId ? 'تعديل الطلب' : 'طلب جديد' }}</h3>
                    <button wire:click="closeModal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">العنوان</label>
                        <input wire:model="form.title" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition">
                        @error('form.title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">الوصف</label>
                        <textarea wire:model="form.description" rows="3" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition"></textarea>
                        @error('form.description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">الفئة</label>
                            <select wire:model="form.category" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition">
                                <option value="">اختر...</option>
                                @foreach (App\Enums\Category::cases() as $cat)
                                    <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                @endforeach
                            </select>
                            @error('form.category') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">مستوى الإلحاح</label>
                            <select wire:model="form.urgency_level" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition">
                                @foreach (App\Enums\UrgencyLevel::cases() as $level)
                                    <option value="{{ $level->value }}">{{ $level->label() }}</option>
                                @endforeach
                            </select>
                            @error('form.urgency_level') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط العرض</label>
                            <input wire:model="form.location_lat" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition">
                            @error('form.location_lat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">خط الطول</label>
                            <input wire:model="form.location_lng" type="text" step="any" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition">
                            @error('form.location_lng') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">رقم الاتصال</label>
                        <input wire:model="form.contact_phone" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-100/50 transition">
                        @error('form.contact_phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                        <button type="submit" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-amber-600 to-amber-700 text-sm font-semibold text-white shadow-lg shadow-amber-500/20 hover:shadow-amber-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            {{ $editingId ? 'تعديل' : 'إرسال' }}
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
                <h3 class="text-lg font-semibold text-slate-800 mb-2">حذف الطلب؟</h3>
                <p class="text-sm text-slate-500 mb-6">لا يمكن التراجع عن هذا الإجراء.</p>
                <div class="flex items-center justify-center gap-3">
                    <button wire:click="cancelDelete" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                    <button wire:click="delete" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-red-600 to-red-700 text-sm font-semibold text-white shadow-lg shadow-red-500/20 hover:shadow-red-500/30 hover:-translate-y-0.5 transition-all duration-200">حذف</button>
                </div>
            </div>
        </div>
    @endif
</div>
