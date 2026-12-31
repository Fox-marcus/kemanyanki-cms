<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangePasswordRequest;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.index', [
            'user' => auth()->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $data = $request->validated();

        $changes = [];
        foreach ($data as $key => $value) {
            if ($user->$key !== $value) {
                $changes[$key] = ['old' => $user->$key, 'new' => $value];
            }
        }

        $user->fill($data);
        $user->save();

        if (!empty($changes)) {
            AuditLog::record('profile_updated', 'auth', $user, $changes);
        }

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $user = auth()->user();

        $user->forceFill([
            'password' => Hash::make($request->input('password')),
        ])->save();

        AuditLog::record('password_changed', 'auth', $user);

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Password changed successfully.');
    }
}