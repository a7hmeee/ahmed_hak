<div class="space-y-6">
    {{-- Flash --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-3 text-sm font-medium">{{ session('success') }}</div>
    @endif

    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <h1 class="text-lg font-bold text-slate-800">إدارة المستخدمين</h1>
                <p class="text-sm text-slate-500">جميع مستخدمي المنصة</p>
            </div>
            <div class="flex items-center gap-3">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="بحث عن مستخدم..."
                    class="w-64 rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500/30 transition">
                <select wire:model.live="filterRole" class="rounded-xl border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-500/30">
                    <option value="">جميع الأدوار</option>
                    <option value="admin">مدير</option>
                    <option value="provider">مقدم خدمة</option>
                    <option value="resident">مقيم</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/60">
                        <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500">المستخدم</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500">الدور</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500">الهاتف</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500">تاريخ التسجيل</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500">الحالة</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.users.profile', $user) }}" class="flex items-center gap-3 group">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shrink-0">
                                        <span class="text-xs font-bold text-emerald-600">{{ $user->initials() }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800 group-hover:text-emerald-600 transition">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                    </div>
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full bg-{{ $user->role->color() }}-50 px-2.5 py-0.5 text-xs font-medium text-{{ $user->role->color() }}-600 border border-{{ $user->role->color() }}-200/50">
                                    {{ $user->role->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600 text-xs">{{ $user->phone ?? '--' }}</td>
                            <td class="px-4 py-3 text-slate-600 text-xs">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1 text-xs font-medium {{ $user->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                    {{ $user->is_active ? 'نشط' : 'معطل' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('admin.users.profile', $user) }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-emerald-600 transition" title="الملف">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                    </a>
                                    <button wire:click="toggleActive({{ $user->id }})" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-amber-600 transition" title="{{ $user->is_active ? 'تعطيل' : 'تفعيل' }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                                    </button>
                                    <button wire:click="confirmDelete({{ $user->id }})" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-red-600 transition" title="حذف">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->isEmpty())
            <div class="text-center py-12">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </div>
                <p class="text-sm text-slate-500">لا يوجد مستخدمون مطابقون.</p>
            </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if ($users->hasPages())
        <div class="bg-white rounded-2xl border border-slate-200/60 p-4">
            {{ $users->links() }}
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if ($confirmingDeleteId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6 max-w-sm w-full mx-4">
                <h3 class="text-sm font-bold text-slate-800 mb-2">تأكيد الحذف</h3>
                <p class="text-sm text-slate-500 mb-4">هل أنت متأكد من حذف هذا المستخدم؟ لا يمكن التراجع عن هذا الإجراء.</p>
                <div class="flex justify-end gap-2">
                    <button wire:click="cancelDelete" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-medium text-slate-600 hover:bg-slate-200 transition">إلغاء</button>
                    <button wire:click="delete" class="px-4 py-2 rounded-xl bg-gradient-to-br from-red-500 to-red-600 text-sm font-semibold text-white shadow-sm hover:shadow-md transition">حذف</button>
                </div>
            </div>
        </div>
    @endif
</div>