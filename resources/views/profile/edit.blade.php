<x-app-layout>
    <div class="mx-auto max-w-[1600px] px-6 py-8 lg:px-10">
        <div class="rounded-[2.5rem] border border-white/30 bg-white/15 p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
                <section class="rounded-[2rem] bg-[#F4F7F0]/86 p-6 text-[#1B1613] backdrop-blur-2xl lg:p-8">
                    @if ($user->isStaff())
                        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">LATELY CAFÉ / MANAGEMENT</p>
                                <h1 class="mt-1 font-serif text-3xl font-bold text-[#1B1613]">My Profile</h1>
                                <p class="mt-1 text-sm text-[#5A6352]">Your account information.</p>
                            </div>
                            <span class="inline-flex self-start rounded-full bg-[#88B063]/20 px-3 py-1.5 text-xs font-semibold capitalize text-[#2A3A1D] sm:self-center">
                                {{ $user->role }}
                            </span>
                        </header>

                        <section class="mt-6 rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 p-6 lg:p-8">
                            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                                <x-user-avatar :user="$user" class="h-28 w-28 shrink-0 text-3xl" />
                                <div class="min-w-0">
                                    <h2 class="font-serif text-2xl font-bold text-[#1B1613]">{{ $user->name }}</h2>
                                    <p class="mt-1 break-all text-sm text-[#5A6352]">{{ $user->email }}</p>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <span class="rounded-full bg-[#88B063]/20 px-3 py-1 text-xs font-semibold capitalize text-[#2A3A1D]">{{ $user->role }}</span>
                                        <span class="rounded-full bg-[#88B063]/20 px-3 py-1 text-xs font-semibold text-[#2A3A1D]">Active</span>
                                    </div>
                                    <p class="mt-3 text-xs text-[#5A6352]">Member since {{ $user->created_at->format('F j, Y') }}</p>
                                </div>
                            </div>
                            <p class="mt-6 rounded-2xl border border-[#88B063]/20 bg-[#88B063]/10 p-4 text-sm leading-relaxed text-[#2A3A1D]">
                                Your account is managed by an administrator. To change your name, email, photo or password, please contact your admin.
                            </p>
                        </section>
                    @else
                        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">LATELY CAFÉ / MANAGEMENT</p>
                                <h1 class="mt-1 font-serif text-3xl font-bold text-[#1B1613]">Profile Settings</h1>
                                <p class="mt-1 text-sm text-[#5A6352]">Manage your account details and security.</p>
                            </div>
                            <span class="inline-flex self-start rounded-full bg-[#88B063]/20 px-3 py-1.5 text-xs font-semibold capitalize text-[#2A3A1D] sm:self-center">
                                {{ $user->role }}
                            </span>
                        </header>

                        @if (session('error'))
                            <div role="alert" class="mt-5 rounded-2xl bg-[#D95D39]/15 px-4 py-3 text-sm font-medium text-[#9A3412]">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                            <section id="profile-information" class="scroll-mt-28 rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 p-6 lg:p-8">
                                @include('profile.partials.update-profile-information-form')
                            </section>

                            <section id="update-password" class="scroll-mt-28 rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 p-6 lg:p-8">
                                @include('profile.partials.update-password-form')
                            </section>
                        </div>

                        <section class="mt-6 rounded-2xl border border-[#D95D39]/25 bg-[#D95D39]/[0.06] p-6 lg:p-8">
                            @include('profile.partials.delete-user-form')
                        </section>
                    @endif
                </section>
            </section>
        </div>

    </div>
</x-app-layout>
