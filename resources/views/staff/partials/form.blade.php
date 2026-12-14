@php
    $editing = isset($staff);
    $preview = $editing ? $staff->avatar_url : null;
@endphp

<div x-data="{
        preview: @js($preview),
        removePhoto: @js((bool) old('remove_avatar', false)),
        previewPhoto(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.removePhoto = false;
            const reader = new FileReader();
            reader.onload = () => { this.preview = reader.result; };
            reader.readAsDataURL(file);
        }
    }"
    class="mt-6 rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 p-5 sm:p-7">
    <form method="POST" action="{{ $editing ? route('staff.update', $staff) : route('staff.store') }}"
        enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_16rem]">
            <div class="space-y-5">
                <div>
                    <x-input-label for="name" value="Name" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full {{ $errors->has('name') ? 'border-[#D95D39]' : '' }}"
                        :value="old('name', $staff->name ?? '')" required autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full {{ $errors->has('email') ? 'border-[#D95D39]' : '' }}"
                        :value="old('email', $staff->email ?? '')" required autocomplete="email" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div>
                    <x-input-label for="password" :value="$editing ? 'New Password (optional)' : 'Password'" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full {{ $errors->has('password') ? 'border-[#D95D39]' : '' }}"
                        :required="! $editing" autocomplete="new-password" />
                    <x-input-error class="mt-2" :messages="$errors->get('password')" />
                    @if ($editing)
                        <p class="field-help mt-1">Leave blank to keep the current password.</p>
                    @endif
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Confirm Password" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                        class="mt-1 block w-full {{ $errors->has('password_confirmation') ? 'border-[#D95D39]' : '' }}" :required="! $editing" autocomplete="new-password" />
                </div>

                <div>
                    <input type="hidden" name="is_active" value="0">
                    <label for="is_active" class="inline-flex items-center gap-3 text-sm font-medium text-[#1B1613]">
                        <input id="is_active" type="checkbox" name="is_active" value="1"
                            @checked((bool) old('is_active', $staff->is_active ?? true))
                            class="rounded border-[#1B1613]/20 text-[#5F7B47] focus:ring-[#88B063]/40">
                        Active account
                    </label>
                    <x-input-error class="mt-2" :messages="$errors->get('is_active')" />
                </div>
            </div>

            <div>
                <x-input-label for="avatar" value="Profile Photo" />
                <div class="mt-2 flex min-h-48 flex-col items-center justify-center rounded-2xl border border-dashed border-[#1B1613]/20 bg-white/55 p-5">
                    <img x-show="preview && !removePhoto" x-cloak x-bind:src="preview" alt="Profile photo preview"
                        class="h-24 w-24 rounded-full object-cover ring-2 ring-white/70">
                    <span x-show="!preview || removePhoto" x-cloak
                        class="flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-[#98C370] to-[#5F7B47] text-2xl font-bold text-white">
                        {{ isset($staff) ? $staff->initials : 'S' }}
                    </span>
                    <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        @change="previewPhoto($event)" class="peer sr-only">
                    <label for="avatar" class="mt-4 cursor-pointer rounded-full border border-[#1B1613]/15 bg-white/80 px-4 py-2 text-xs font-semibold text-[#1B1613] transition hover:bg-white peer-focus-visible:ring-2 peer-focus-visible:ring-[#88B063]">
                        Choose Photo
                    </label>
                    <p class="field-help mt-2 text-center">JPG, JPEG, PNG or WebP. Maximum 2 MB.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('avatar')" />

                    @if ($editing)
                        <label class="mt-4 inline-flex items-center gap-2 text-xs text-[#9A3412]">
                            <input type="checkbox" name="remove_avatar" value="1" x-model="removePhoto"
                                class="rounded border-[#D95D39]/40 text-[#D95D39] focus:ring-[#D95D39]/30">
                            Remove photo
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3 border-t border-[#1B1613]/[0.07] pt-5">
            <a href="{{ route('staff.index') }}" class="btn-secondary">
                Cancel
            </a>
            <x-primary-button>{{ $editing ? 'Save Changes' : 'Create Staff Account' }}</x-primary-button>
        </div>
    </form>
</div>
