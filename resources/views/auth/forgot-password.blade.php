<x-guest-layout>
    <h1 class="font-serif text-3xl font-bold text-white">Forgot password?</h1>
    <p class="mt-1 text-sm text-white/75">
        Enter your email address and we'll send you a link to reset your password.
    </p>

    @if (session('status'))
        <div class="mt-4 rounded-2xl border border-white/25 bg-white/[0.12] px-4 py-2.5 text-sm text-white">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-white">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                required autofocus
                placeholder="Enter your email address"
                class="mt-2 block w-full rounded-full border {{ $errors->has('email') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 text-sm text-white placeholder-white/60 focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0">
            @error('email')
                <p class="mt-1.5 pl-2 text-xs font-medium text-[#FFB59E]">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="flex w-full items-center justify-center gap-3 rounded-full bg-gradient-to-r from-[#88B063] to-[#5F7B47] px-6 py-3.5 text-sm font-semibold text-white shadow-lg transition hover:brightness-105">
            Email Password Reset Link
            <span class="h-2 w-2 rounded-full bg-[#DDEFC8] shadow-[0_0_8px_rgba(221,239,200,0.9)]"></span>
        </button>

        <p class="text-center text-sm">
            <a href="{{ route('login') }}" class="text-white/75 underline-offset-4 transition hover:text-white hover:underline">
                Back to log in
            </a>
        </p>
    </form>

    <p class="mt-6 text-center text-xs text-white/85">Authorized personnel only • Lately Café</p>
</x-guest-layout>
