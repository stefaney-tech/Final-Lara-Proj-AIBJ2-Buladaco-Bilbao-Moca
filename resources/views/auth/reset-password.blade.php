@extends('layouts.guest')

@section('content')

<h2 class="font-['Playfair_Display',Georgia,serif] text-3xl font-bold text-white">Set new password</h2>

<p class="mt-2 text-sm leading-relaxed text-white/75">
    Choose a new password for your Lately Café account.
</p>

<form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
    @csrf

    {{-- Password reset token --}}
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    {{-- Email --}}
    <div>
        <label for="email" class="mb-1.5 block text-xs font-semibold text-white">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}"
            required autofocus autocomplete="username" inputmode="email" autocapitalize="none"
            class="glass-input w-full rounded-full border {{ $errors->has('email') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 text-base text-white placeholder-white/60 focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0 sm:text-sm">
        @error('email')
            <p class="mt-2 px-4 text-xs font-medium text-[#FFC2B0]">{{ $message }}</p>
        @enderror
    </div>

    {{-- New password --}}
    <div>
        <label for="password" class="mb-1.5 block text-xs font-semibold text-white">New password</label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
            class="glass-input w-full rounded-full border {{ $errors->has('password') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 text-base text-white placeholder-white/60 focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0 sm:text-sm">
        @error('password')
            <p class="mt-2 px-4 text-xs font-medium text-[#FFC2B0]">{{ $message }}</p>
        @enderror
    </div>

    {{-- Confirm password --}}
    <div>
        <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold text-white">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
            class="glass-input w-full rounded-full border {{ $errors->has('password_confirmation') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 text-base text-white placeholder-white/60 focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0 sm:text-sm">
        @error('password_confirmation')
            <p class="mt-2 px-4 text-xs font-medium text-[#FFC2B0]">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
        class="relative w-full rounded-full bg-gradient-to-r from-[#88B063] to-[#5F7B47] px-10 py-3.5 text-sm font-semibold text-white shadow-lg transition hover:brightness-105 focus:outline-none focus:ring-2 focus:ring-white/60">
        Reset Password
        <span class="absolute right-5 top-1/2 h-2.5 w-2.5 -translate-y-1/2 rounded-full bg-[#E3F2D3] shadow-[0_0_10px_#E3F2D3]"></span>
    </button>

    <div class="text-center">
        <a href="{{ route('login') }}" class="inline-block py-1 text-xs font-semibold text-white/85 hover:text-white hover:underline">
            ← Back to Log in
        </a>
    </div>
</form>

@endsection
