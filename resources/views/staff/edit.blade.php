<x-app-layout>
    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-8">
        <div class="rounded-[2.5rem] border border-white/30 bg-white/15 p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[2rem] bg-[#F4F7F0]/90 p-5 text-[#1B1613] backdrop-blur-2xl sm:p-7 lg:p-8">
                <header>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">LATELY CAFÉ / MANAGEMENT</p>
                    <h1 class="mt-1 font-serif text-2xl font-bold sm:text-3xl">Edit Staff Account</h1>
                    <p class="mt-1 text-xs text-[#5A6352] sm:text-sm">Update this staff member's profile and access.</p>
                </header>

                @include('staff.partials.form', ['staff' => $staff])
            </section>
        </div>
    </div>
</x-app-layout>
