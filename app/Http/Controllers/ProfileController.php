<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'canDeleteAccount' => $user->isAdmin()
                && User::query()->where('role', 'admin')->count() > 1,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $oldAvatar = $user->avatar;

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->storeAvatar($request->file('avatar'));
        } elseif (($data['remove_avatar'] ?? false) === true || ($data['remove_avatar'] ?? null) === '1') {
            $data['avatar'] = null;
        }

        unset($data['remove_avatar']);

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($oldAvatar && $oldAvatar !== $user->avatar) {
            $this->deleteAvatar($oldAvatar);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if (User::query()->where('role', 'admin')->count() <= 1) {
            return Redirect::route('profile.edit')
                ->with('error', 'The only administrator account cannot be deleted.');
        }

        $avatar = $user->avatar;
        Auth::logout();

        $user->delete();

        if ($avatar) {
            $this->deleteAvatar($avatar);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    private function storeAvatar(\Illuminate\Http\UploadedFile $avatar): string
    {
        $path = $avatar->store('avatars', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('The profile photo could not be stored.');
        }

        return $path;
    }

    private function deleteAvatar(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('The profile photo could not be removed.');
        }
    }
}
