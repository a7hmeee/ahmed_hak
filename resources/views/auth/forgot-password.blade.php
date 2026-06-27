<x-layouts.auth>
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Reset password</h1>
        <p class="text-sm text-slate-500 mt-1">We'll send you a reset link</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-700 px-4 py-3">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                class="block w-full rounded-lg border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition">
            @error('email')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition">
            Send reset link
        </button>

        <p class="text-center text-sm text-slate-500">
            <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700 font-medium transition">Back to sign in</a>
        </p>
    </form>
</x-layouts.auth>
