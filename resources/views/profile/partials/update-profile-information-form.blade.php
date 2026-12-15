<section>
    <header>
        <h2 class="font-serif text-xl font-bold text-[#1B1613]">
            {{ __('Profile Information') }}
        </h2>

        <p class="field-help mt-1">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data"
        class="mt-6 space-y-6"
        x-data="{
            preview: @js($user->avatar_url),
            removePhoto: @js((bool) old('remove_avatar', false)),
            previewPhoto(event) {
                const file = event.target.files[0];
                if (!file) return;
                this.removePhoto = false;
                const reader = new FileReader();
                reader.onload = () => { this.preview = reader.result; };
                reader.readAsDataURL(file);
            }
        }">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full {{ $errors->has('name') ? 'border-[#D95D39]' : '' }}" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full {{ $errors->has('email') ? 'border-[#D95D39]' : '' }}" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm text-[#1B1613]">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="rounded-full text-sm text-[#1B1613] underline hover:text-[#4A6636] focus:outline-none focus:ring-2 focus:ring-[#88B063] focus:ring-offset-2">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p role="status" class="mt-2 inline-flex rounded-full bg-[#88B063]/20 px-3 py-1 text-xs font-semibold text-[#2A3A1D]">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="avatar" value="Profile Photo" />
            <div class="mt-2 flex flex-wrap items-center gap-4">
                <span x-show="!preview || removePhoto" x-cloak
                    class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#F4F7F0] text-lg font-bold text-[#1B1613]">
                    {{ $user->initials }}
                </span>
                <img x-show="preview && !removePhoto" x-cloak x-bind:src="preview" alt="Profile photo preview"
                    class="h-16 w-16 rounded-full object-cover ring-2 ring-white/70">
                <div class="min-w-0 flex-1">
                    <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        @change="previewPhoto($event)" class="peer sr-only">
                    <label for="avatar" class="inline-flex cursor-pointer rounded-full border border-[#1B1613]/15 bg-white/70 px-4 py-2 text-xs font-semibold text-[#1B1613] transition hover:bg-white peer-focus-visible:ring-2 peer-focus-visible:ring-[#88B063]">
                        Choose Photo
                    </label>
                    <p class="field-help mt-1">JPG, JPEG, PNG or WebP. Maximum 2 MB.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                    @if ($user->avatar)
                        <label class="mt-2 inline-flex items-center gap-2 text-xs text-[#9A3412]">
                            <input type="checkbox" name="remove_avatar" value="1" x-model="removePhoto"
                                class="rounded border-[#D95D39]/40 text-[#D95D39] focus:ring-[#D95D39]/30">
                            Remove photo
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    role="status"
                    class="rounded-full bg-[#88B063]/20 px-3 py-1 text-xs font-semibold text-[#2A3A1D]"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
