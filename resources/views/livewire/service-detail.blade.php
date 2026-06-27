<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <div class="max-w-4xl mx-auto px-4 py-8 md:py-12">
        <nav class="flex items-center gap-2 text-sm text-slate-400 mb-8">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">الرئيسية</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
            <span class="text-slate-600">{{ $service->title }}</span>
        </nav>

        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-5 py-4 text-sm font-medium">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 text-sm font-medium">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm shadow-slate-200/60 border border-slate-200/60 overflow-hidden">
            <div class="bg-gradient-to-br from-emerald-600 via-emerald-700 to-slate-800 p-6 md:p-8">
                <div class="flex items-start justify-between">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 flex-wrap">
                            <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-semibold text-emerald-200 border border-white/10 backdrop-blur-sm">{{ $service->category->label() }}</span>
                            <span class="px-3 py-1 rounded-full bg-{{ $service->availability_status->color() }}-500/20 text-xs font-semibold text-{{ $service->availability_status->color() }}-200 border border-white/10">{{ $service->availability_status->label() }}</span>
                            @if ($service->ratings_count > 0)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-200 text-xs border border-white/10">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-3 h-3 {{ $i <= round($service->ratings_avg_rating) ? 'fill-amber-300 text-amber-300' : 'fill-none text-amber-400/40' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    @endfor
                                    <span>({{ $service->ratings_count }})</span>
                                </span>
                            @endif
                        </div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">{{ $service->title }}</h1>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8 space-y-6">
                <div>
                    <h2 class="text-sm font-semibold text-slate-700 mb-3">عن الخدمة</h2>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $service->description }}</p>
                </div>

                @if ($service->user)
                    <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/60">
                        <h2 class="text-sm font-semibold text-slate-700 mb-3">مقدم الخدمة</h2>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                                <span class="text-sm font-bold text-emerald-600">{{ $service->user->initials() }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $service->user->name }}</p>
                                @if ($service->user->phone)<p class="text-xs text-slate-400">{{ $service->user->phone }}</p>@endif
                            </div>
                        </div>
                    </div>
                @endif

                @if ($service->contact_phone)
                    <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/60">
                        <h2 class="text-sm font-semibold text-slate-700 mb-3">معلومات الاتصال</h2>
                        <div class="flex items-center gap-2 text-sm text-slate-600">
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                            <span dir="ltr">{{ $service->contact_phone }}</span>
                        </div>
                    </div>
                @endif

                @if ($service->location_lat && $service->location_lng)
                    <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/60">
                        <h2 class="text-sm font-semibold text-slate-700 mb-3">الموقع</h2>
                        <div class="aspect-[2/1] rounded-xl overflow-hidden bg-slate-200">
                            <img src="https://tile.openstreetmap.org/static/{{ $service->location_lat }},{{ $service->location_lng }},13/400x200.png?markers=true" alt="خريطة" class="w-full h-full object-cover">
                        </div>
                    </div>
                @endif

                @auth
                    @php
                        $hasPendingRequest = auth()->user()->requests()->where('service_id', $service->id)->whereIn('status', ['open', 'in_progress'])->exists();
                        $hasCompletedRequest = auth()->user()->requests()->where('service_id', $service->id)->where('status', 'resolved')->exists();
                    @endphp

                    @if ($hasPendingRequest)
                        <div class="bg-emerald-50 rounded-2xl p-5 border border-emerald-200 text-center">
                            <p class="text-sm font-semibold text-emerald-700">✅ تم إرسال طلبك لهذه الخدمة مسبقاً. يمكنك متابعته في ملفك الشخصي.</p>
                        </div>
                    @elseif (!$showRequestForm)
                        <button wire:click="openRequestForm" class="w-full py-3.5 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                            طلب هذه الخدمة
                        </button>
                    @endif

                    @if ($showRequestForm)
                        <div class="bg-white rounded-2xl border border-slate-200/60 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-base font-semibold text-slate-800">طلب الخدمة</h3>
                                <button wire:click="closeRequestForm" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all duration-150">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <form wire:submit="submitRequest" class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1.5">عنوان الطلب</label>
                                    <input wire:model="requestTitle" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition" placeholder="مثال: أحتاج مساعدة في...">
                                    @error('requestTitle') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1.5">وصف الطلب</label>
                                    <textarea wire:model="requestDescription" rows="4" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition" placeholder="اشرح ما تحتاجه بالتفصيل..."></textarea>
                                    @error('requestDescription') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1.5">مستوى الأهمية</label>
                                        <select wire:model="requestUrgency" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition">
                                            @foreach (App\Enums\UrgencyLevel::cases() as $level)
                                                <option value="{{ $level->value }}">{{ $level->label() }}</option>
                                            @endforeach
                                        </select>
                                        @error('requestUrgency') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1.5">رقم الاتصال <span class="text-slate-400 font-normal">(اختياري)</span></label>
                                        <input wire:model="requestContactPhone" type="text" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-emerald-300 focus:outline-none focus:ring-2 focus:ring-emerald-100/50 transition" placeholder="05xxxxxxxx">
                                        @error('requestContactPhone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="flex items-center justify-end gap-3 pt-2">
                                    <button type="button" wire:click="closeRequestForm" class="px-4 py-2 rounded-2xl text-sm font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition-all duration-150">إلغاء</button>
                                    <button type="submit" class="px-6 py-2 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">إرسال الطلب</button>
                                </div>
                            </form>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block text-center w-full py-3.5 rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 hover:-translate-y-0.5 transition-all duration-200">
                        سجل الدخول لطلب الخدمة
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
