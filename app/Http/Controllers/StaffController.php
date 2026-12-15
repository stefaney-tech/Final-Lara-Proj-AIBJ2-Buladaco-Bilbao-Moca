<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $staff = User::query()
            ->where('role', 'staff')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
        $totalStaff = User::query()->where('role', 'staff')->count();

        return view('staff.index', compact('staff', 'search', 'totalStaff'));
    }

    public function create(): View
    {
        return view('staff.create');
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->storeAvatar($request->file('avatar'));
        }

        $data['role'] = 'staff';

        User::create($data);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function edit(User $staff): View
    {
        $this->ensureStaffAccount($staff);

        return view('staff.edit', compact('staff'));
    }

    public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        $this->ensureStaffAccount($staff);
        $data = $request->validated();
        $oldAvatar = $staff->avatar;

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->storeAvatar($request->file('avatar'));
        } elseif (($data['remove_avatar'] ?? false) === true || ($data['remove_avatar'] ?? null) === '1') {
            $data['avatar'] = null;
        }

        unset($data['remove_avatar'], $data['password_confirmation']);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if (! (bool) $data['is_active'] && $staff->is($request->user())) {
            return back()->withInput()->with('error', 'You cannot deactivate your own account.');
        }

        $data['role'] = 'staff';
        $staff->fill($data)->save();

        if ($oldAvatar && $oldAvatar !== $staff->avatar) {
            $this->deleteAvatar($oldAvatar);
        }

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff account updated successfully.');
    }

    public function toggle(Request $request, User $staff): RedirectResponse
    {
        $this->ensureStaffAccount($staff);

        if ($staff->is($request->user()) && $staff->is_active) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $staff->is_active = ! $staff->is_active;
        $staff->save();

        return back()->with(
            'success',
            $staff->is_active
                ? 'Staff account activated successfully.'
                : 'Staff account deactivated successfully.'
        );
    }

    public function destroy(Request $request, User $staff): RedirectResponse
    {
        $this->ensureStaffAccount($staff);

        if ($staff->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($staff->sales()->exists() || $staff->inventoryMovements()->exists()) {
            return back()->with('error', 'This staff has recorded transactions. Deactivate the account instead.');
        }

        $avatar = $staff->avatar;
        $staff->delete();

        if ($avatar) {
            $this->deleteAvatar($avatar);
        }

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff account deleted successfully.');
    }

    private function ensureStaffAccount(User $user): void
    {
        abort_unless($user->isStaff(), 404);
    }

    private function storeAvatar(\Illuminate\Http\UploadedFile $avatar): string
    {
        $path = $avatar->store('avatars', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('The staff photo could not be stored.');
        }

        return $path;
    }

    private function deleteAvatar(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('The staff photo could not be removed.');
        }
    }
}
