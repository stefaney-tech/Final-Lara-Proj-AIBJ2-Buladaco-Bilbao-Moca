<x-app-layout>
    <div x-data="{
            deleteOpen: false,
            deleteAction: '',
            deleteName: '',
            deleteTrigger: null,
            openDelete(detail, trigger) {
                this.deleteAction = detail.action;
                this.deleteName = detail.name;
                this.deleteTrigger = trigger;
                this.deleteOpen = true;
                this.$nextTick(() => this.$refs.cancelDelete.focus());
            },
            closeDelete() {
                this.deleteOpen = false;
                if (this.deleteTrigger) this.$nextTick(() => this.deleteTrigger.focus());
            }
        }"
        @open-staff-delete.window="openDelete($event.detail, $event.target)"
        @keydown.escape.window="if (deleteOpen) closeDelete()"
        class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-10 lg:py-8">
        <div class="rounded-[2.5rem] border border-white/30 bg-white/15 p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[2rem] bg-[#F4F7F0]/90 p-5 text-[#1B1613] backdrop-blur-2xl sm:p-7 lg:p-8">
                <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">LATELY CAFÉ / MANAGEMENT</p>
                        <h1 class="mt-1 font-serif text-2xl font-bold sm:text-3xl">Staff Accounts</h1>
                        <p class="mt-1 text-xs text-[#5A6352] sm:text-sm">Create and manage staff logins.</p>
                    </div>
                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <span class="rounded-full border border-[#1B1613]/10 bg-white/60 px-3 py-1.5 text-xs font-semibold text-[#1B1613]">
                            Total Staff: {{ number_format($totalStaff) }}
                        </span>
                        <a href="{{ route('staff.create') }}"
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#1B1613] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#26201C]">
                            <span aria-hidden="true" class="text-base leading-none">+</span>
                            Add Staff
                        </a>
                    </div>
                </header>

                @if (session('success'))
                    <div role="status" class="mt-4 rounded-full bg-[#88B063]/20 px-4 py-2.5 text-xs font-semibold text-[#2A3A1D]">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mt-4 rounded-2xl bg-[#D95D39]/15 px-4 py-2.5 text-xs font-medium text-[#9A3412]">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="GET" action="{{ route('staff.index') }}"
                    class="mt-5 flex flex-col gap-2 rounded-2xl border border-white/70 bg-white/55 p-2 sm:flex-row sm:items-center">
                    <label for="staff-search" class="sr-only">Search staff name or email</label>
                    <input id="staff-search" type="search" name="search" value="{{ $search }}"
                        placeholder="Search name or email..."
                        class="field-input min-w-0 flex-1 py-2.5 text-sm">
                    <div class="flex gap-2">
                        <button type="submit" class="rounded-full bg-[#1B1613] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#26201C]">
                            Search
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('staff.index') }}" class="rounded-full border border-[#1B1613]/15 bg-white/70 px-5 py-2.5 text-sm font-medium text-[#1B1613] transition hover:bg-white">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>

                <div class="mt-4 overflow-hidden rounded-2xl border border-white/70 bg-white/55">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left">
                            <thead class="bg-[#1B1613]/[0.035]">
                                <tr class="border-b border-[#1B1613]/[0.07]">
                                    <th class="px-4 py-3 text-[10px] font-semibold uppercase tracking-wider text-[#5A6352]">Staff</th>
                                    <th class="px-4 py-3 text-[10px] font-semibold uppercase tracking-wider text-[#5A6352]">Email</th>
                                    <th class="px-4 py-3 text-[10px] font-semibold uppercase tracking-wider text-[#5A6352]">Status</th>
                                    <th class="px-4 py-3 text-[10px] font-semibold uppercase tracking-wider text-[#5A6352]">Date Created</th>
                                    <th class="px-4 py-3 text-right text-[10px] font-semibold uppercase tracking-wider text-[#5A6352]">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($staff as $account)
                                    <tr class="border-b border-[#1B1613]/[0.06] transition hover:bg-white/50">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <x-user-avatar :user="$account" class="h-10 w-10 shrink-0" />
                                                <span class="truncate text-sm font-semibold">{{ $account->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-[#5A6352]">{{ $account->email }}</td>
                                        <td class="px-4 py-3">
                                            @if ($account->is_active)
                                                <span class="rounded-full bg-[#88B063]/20 px-3 py-1 text-xs font-semibold text-[#2A3A1D]">Active</span>
                                            @else
                                                <span class="rounded-full bg-[#D95D39]/15 px-3 py-1 text-xs font-semibold text-[#9A3412]">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-xs text-[#5A6352]">{{ $account->created_at->format('M d, Y') }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-1.5">
                                                <a href="{{ route('staff.edit', $account) }}"
                                                    class="rounded-full border border-[#1B1613]/15 bg-white/70 px-3 py-1.5 text-xs font-medium text-[#1B1613] transition hover:bg-white">
                                                    Edit
                                                </a>
                                                <form method="POST" action="{{ route('staff.toggle', $account) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="rounded-full border border-[#1B1613]/15 bg-white/70 px-3 py-1.5 text-xs font-medium text-[#1B1613] transition hover:bg-white">
                                                        {{ $account->is_active ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </form>
                                                <button type="button"
                                                    @click="$dispatch('open-staff-delete', { action: '{{ route('staff.destroy', $account) }}', name: @js($account->name) })"
                                                    class="rounded-full border border-[#D95D39]/25 bg-[#D95D39]/10 px-3 py-1.5 text-xs font-medium text-[#9A3412] transition hover:bg-[#D95D39]/20">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-sm text-[#5A6352]">
                                            {{ $search !== '' ? 'No staff accounts match your search.' : 'No staff accounts have been created yet.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-col gap-2 border-t border-[#1B1613]/[0.06] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-[#5A6352]">
                            Showing {{ $staff->firstItem() ?? 0 }} to {{ $staff->lastItem() ?? 0 }} of {{ number_format($staff->total()) }} staff
                        </p>
                        {{ $staff->links('vendor.pagination.glass') }}
                    </div>
                </div>
            </section>
        </div>

        <div x-show="deleteOpen" x-cloak x-transition
            class="glass-modal-backdrop fixed inset-0 z-[100] flex items-center justify-center p-4"
            @click.self="closeDelete()" role="presentation">
            <section role="dialog" aria-modal="true" aria-labelledby="delete-staff-title"
                @keydown.tab.prevent="$event.shiftKey ? (document.activeElement === $refs.cancelDelete ? $refs.confirmDelete.focus() : $refs.cancelDelete.focus()) : (document.activeElement === $refs.confirmDelete ? $refs.cancelDelete.focus() : $refs.confirmDelete.focus())"
                class="glass-modal w-full max-w-md"
                @click.stop>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 id="delete-staff-title" class="font-serif text-xl font-bold">Delete staff account?</h2>
                        <p class="mt-2 text-sm text-[#5A6352]">
                            Delete <span class="font-semibold text-[#1B1613]" x-text="deleteName"></span>? This action cannot be undone.
                        </p>
                    </div>
                    <button type="button" @click="closeDelete()" aria-label="Close delete staff dialog"
                        class="shrink-0 rounded-full p-2 text-[#1B1613] transition hover:bg-[#1B1613]/10">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" x-ref="cancelDelete" @click="closeDelete()"
                        class="btn-secondary">
                        Cancel
                    </button>
                    <form method="POST" :action="deleteAction">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            x-ref="confirmDelete"
                            class="btn-danger">
                            Delete Account
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
