@php
    $initialRole = old('login_as', 'staff');
    $selectedStaff = $staffAccounts->firstWhere('id', old('staff_id'));
    $loginProfiles = $staffAccounts->map(fn ($staff) => [
        'id' => (string) $staff->id,
        'firstName' => $staff->first_name,
        'avatarUrl' => $staff->avatar_url,
        'initials' => $staff->initials,
    ])->values();
@endphp

<x-guest-layout>
    <div x-data="{
            role: @js($initialRole),
            staffId: @js((string) ($selectedStaff?->id ?? '')),
            staffProfiles: @js($loginProfiles)
        }">
        <h1 class="font-serif text-4xl font-bold text-white">Log in</h1>
        <p class="mt-1 text-sm text-white/75"
            x-text="role === 'admin' ? 'Sign in to access your café workspace.' : `Who's working today?`">
            {{ $initialRole === 'admin' ? 'Sign in to access your café workspace.' : "Who's working today?" }}
        </p>

        @if (session('status'))
            <div role="status" class="mt-4 rounded-2xl border border-white/25 bg-white/[0.12] px-4 py-2.5 text-sm text-white">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="login_as" class="block text-sm font-medium text-white">Log in as</label>
                <div class="relative mt-2">
                    <select id="login_as" name="login_as" x-model="role" @change="staffId = ''"
                        class="block w-full appearance-none rounded-full border {{ $errors->has('login_as') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 pr-12 text-sm text-white focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0">
                        <option value="admin" class="bg-white text-[#1B1613]">Admin</option>
                        <option value="staff" class="bg-white text-[#1B1613]">Staff</option>
                    </select>
                    <svg aria-hidden="true" class="pointer-events-none absolute right-5 top-1/2 h-4 w-4 -translate-y-1/2 text-white/75"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                    </svg>
                </div>
                @error('login_as')
                    <p class="mt-1.5 pl-2 text-xs font-medium text-[#FFB59E]">{{ $message }}</p>
                @enderror
            </div>

            <section x-show="role === 'admin'" x-cloak class="space-y-5">
                <div>
                    <label for="email" class="block text-sm font-medium text-white">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        :disabled="role !== 'admin'" required autocomplete="username"
                        placeholder="Enter your email address"
                        class="mt-2 block w-full rounded-full border {{ $errors->has('email') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 text-sm text-white placeholder-white/60 focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0">
                    @error('email')
                        <p class="mt-1.5 pl-2 text-xs font-medium text-[#FFB59E]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admin-password" class="block text-sm font-medium text-white">Password</label>
                    <input id="admin-password" type="password" name="password" :disabled="role !== 'admin'"
                        required autocomplete="current-password" placeholder="Enter your password"
                        class="mt-2 block w-full rounded-full border {{ $errors->has('password') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 text-sm text-white placeholder-white/60 focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0">
                    @error('password')
                        <p class="mt-1.5 pl-2 text-xs font-medium text-[#FFB59E]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-3">
                    <label for="admin-remember" class="inline-flex items-center gap-2 text-sm text-white/85">
                        <input id="admin-remember" type="checkbox" name="remember" value="1"
                            :disabled="role !== 'admin'"
                            class="rounded border-white/40 bg-white/10 text-[#88B063] focus:ring-0 focus:ring-offset-0">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-white/75 underline-offset-4 transition hover:text-white hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit"
                    class="relative flex w-full items-center justify-center rounded-full bg-gradient-to-r from-[#88B063] to-[#5F7B47] px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:brightness-105">
                    Continue
                    <span aria-hidden="true" class="absolute right-4 h-2 w-2 rounded-full bg-[#DDEFC8] shadow-[0_0_8px_rgba(221,239,200,0.9)]"></span>
                </button>
            </section>

            <section x-show="role === 'staff' && !staffId" x-cloak>
                <p class="mb-3 text-sm font-medium text-white">Who's working today?</p>
                @if ($staffAccounts->isEmpty())
                    <p class="rounded-2xl border border-white/20 bg-white/[0.08] p-4 text-sm text-white/75">
                        No active staff accounts yet. Please ask your administrator.
                    </p>
                @else
                    <div class="grid max-h-64 grid-cols-2 gap-3 overflow-y-auto p-1 sm:grid-cols-3">
                        @foreach ($staffAccounts as $staff)
                            <button type="button" @click="staffId = '{{ $staff->id }}'; $nextTick(() => $refs.staffPassword.focus())"
                                :aria-pressed="staffId === '{{ $staff->id }}'"
                                :class="staffId === '{{ $staff->id }}' ? 'ring-2 ring-[#98C370]' : ''"
                                class="flex flex-col items-center rounded-3xl border border-white/25 bg-white/[0.10] p-4 text-white transition hover:-translate-y-0.5 hover:bg-white/[0.18] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#98C370]">
                                @if ($staff->avatar_url)
                                    <img src="{{ $staff->avatar_url }}" alt=""
                                        class="h-20 w-20 rounded-full object-cover ring-2 ring-white/40">
                                @else
                                    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-[#98C370] to-[#5F7B47] text-xl font-bold text-white ring-2 ring-white/40">
                                        {{ $staff->initials }}
                                    </span>
                                @endif
                                <span class="mt-3 max-w-full truncate text-sm font-semibold">{{ $staff->first_name }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
                @error('staff_id')
                    <p class="mt-2 pl-2 text-xs font-medium text-[#FFB59E]">{{ $message }}</p>
                @enderror
            </section>

            <section x-show="role === 'staff' && staffId" x-cloak
                x-effect="if (role === 'staff' && staffId) $nextTick(() => $refs.staffPassword.focus())"
                class="space-y-4">
                <template x-for="staffProfile in staffProfiles" :key="staffProfile.id">
                    <div x-show="staffId === staffProfile.id" class="flex flex-col items-center text-center">
                        <img x-show="staffProfile.avatarUrl" :src="staffProfile.avatarUrl" alt=""
                            class="h-20 w-20 rounded-full object-cover ring-2 ring-white/40">
                        <span x-show="!staffProfile.avatarUrl"
                            class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-[#98C370] to-[#5F7B47] text-xl font-bold text-white ring-2 ring-white/40"
                            x-text="staffProfile.initials"></span>
                        <h2 class="mt-3 font-serif text-2xl font-bold text-white">
                            Welcome back, <span x-text="staffProfile.firstName"></span>
                        </h2>
                    </div>
                </template>

                <input type="hidden" name="staff_id" x-model="staffId"
                    :disabled="role !== 'staff' || !staffId">

                <div>
                    <label for="staff-password" class="block text-sm font-medium text-white">Password</label>
                    <input id="staff-password" x-ref="staffPassword" type="password" name="password"
                        :disabled="role !== 'staff' || !staffId" required autocomplete="current-password"
                        placeholder="Enter your password"
                        class="mt-2 block w-full rounded-full border {{ $errors->has('password') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-5 py-3 text-sm text-white placeholder-white/60 focus:border-[#98C370] focus:bg-white/[0.14] focus:ring-0">
                    @error('password')
                        <p class="mt-1.5 pl-2 text-xs font-medium text-[#FFB59E]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-3">
                    <label for="staff-remember" class="inline-flex items-center gap-2 text-sm text-white/85">
                        <input id="staff-remember" type="checkbox" name="remember" value="1"
                            :disabled="role !== 'staff' || !staffId"
                            class="rounded border-white/40 bg-white/10 text-[#88B063] focus:ring-0 focus:ring-offset-0">
                        Remember me
                    </label>
                    <button type="button" @click="staffId = ''; $refs.staffPassword.value = ''"
                        class="text-sm text-white/75 underline underline-offset-4 transition hover:text-white">
                        Not you? Switch profile
                    </button>
                </div>

                <p class="text-xs text-white/75">Forgot your password? Ask your administrator.</p>

                <button type="submit"
                    class="relative flex w-full items-center justify-center rounded-full bg-gradient-to-r from-[#88B063] to-[#5F7B47] px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:brightness-105">
                    Continue
                    <span aria-hidden="true" class="absolute right-4 h-2 w-2 rounded-full bg-[#DDEFC8] shadow-[0_0_8px_rgba(221,239,200,0.9)]"></span>
                </button>
            </section>
        </form>

        <p class="mt-6 text-center text-xs text-white/85">Authorized personnel only • Lately Café</p>
    </div>
</x-guest-layout>
