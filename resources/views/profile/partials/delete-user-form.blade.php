<section class="space-y-6">
    <header>
        <h2 class="font-serif text-xl font-bold text-[#1B1613]">
            {{ __('Delete Account') }}
        </h2>

        <p class="field-help mt-1">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    @if ($canDeleteAccount)
        <button type="button"
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="rounded-full border border-[#D95D39]/25 bg-[#D95D39]/15 px-5 py-2.5 text-sm font-semibold text-[#9A3412] transition hover:bg-[#D95D39] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D95D39] focus-visible:ring-offset-2">
            {{ __('Delete Account') }}
        </button>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-[#1B1613]">
                            {{ __('Are you sure you want to delete your account?') }}
                        </h2>

                        <p class="mt-1 text-sm text-[#5A6352]">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>
                    </div>
                    <button type="button" x-on:click="$dispatch('close')" aria-label="Close delete account dialog"
                        class="shrink-0 rounded-full p-2 text-[#1B1613] transition hover:bg-[#1B1613]/10">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="mt-6">
                    <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="mt-1 block w-full {{ $errors->userDeletion->has('password') ? 'border-[#D95D39]' : '' }}"
                        placeholder="{{ __('Password') }}"
                    />

                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>

                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button>
                        {{ __('Delete Account') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    @else
        <p class="rounded-2xl bg-[#D95D39]/10 p-4 text-sm text-[#9A3412]">
            The only administrator account cannot be deleted.
        </p>
    @endif
</section>
