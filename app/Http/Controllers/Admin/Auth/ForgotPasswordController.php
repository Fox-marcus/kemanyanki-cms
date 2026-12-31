<?php
namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AdminResetPasswordNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function show(): View
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'max:255']]);

        $user = User::where('email', $request->input('email'))
            ->where('status', 'active')
            ->first();

        if ($user) {
            $token = Password::createToken($user);
            $user->notify(new AdminResetPasswordNotification($token));
        }

        // Always return same message (anti-enumeration)
        return back()->with('status', 'If an account exists with that email, a password reset link has been sent.');
    }
}