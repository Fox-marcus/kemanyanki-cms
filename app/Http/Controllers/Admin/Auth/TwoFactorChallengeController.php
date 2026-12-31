<?php
namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function show(): View
    {
        if (!session('2fa:user_id')) {
            abort(403, 'No pending two-factor authentication.');
        }

        return view('admin.auth.two-factor-challenge');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'size:6']]);

        $user = $this->getPendingUser();
        if (!$user) {
            return redirect()->route('admin.login');
        }

        try {
            $secret = decrypt($user->two_factor_secret);
        } catch (\Throwable $e) {
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Two-factor configuration error. Please contact admin.']);
        }

        $google2fa = app('pragmarx.google2fa');
        if (!$google2fa->verifyKey($secret, $request->input('code'))) {
            return back()->withErrors(['code' => 'Invalid code. Please try again.']);
        }

        return $this->completeLogin($user, $request, 'login_2fa');
    }

    public function recoveryForm(): View
    {
        if (!session('2fa:user_id')) {
            abort(403, 'No pending two-factor authentication.');
        }

        return view('admin.auth.two-factor-recovery');
    }

    public function verifyRecovery(Request $request)
    {
        $request->validate(['code' => ['required', 'string']]);

        $user = $this->getPendingUser();
        if (!$user || !$user->two_factor_recovery_codes) {
            return redirect()->route('admin.login');
        }

        try {
            $codes = json_decode(decrypt($user->two_factor_recovery_codes), true) ?? [];
        } catch (\Throwable $e) {
            return redirect()->route('admin.login');
        }

        $input = strtoupper(trim($request->input('code')));
        $codes = array_map('strtoupper', $codes);

        $index = array_search($input, $codes, true);
        if ($index === false) {
            return back()->withErrors(['code' => 'Invalid recovery code. Please try again.']);
        }

        unset($codes[$index]);
        $codes = array_values($codes);

        $user->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($codes)),
        ])->save();

        return $this->completeLogin($user, $request, 'login_2fa_recovery');
    }

    private function getPendingUser(): ?User
    {
        $userId = session('2fa:user_id');
        if (!$userId) return null;

        $user = User::find($userId);
        if (!$user || !$user->two_factor_confirmed_at || !$user->two_factor_secret) {
            session()->forget(['2fa:user_id', '2fa:remember']);
            return null;
        }

        return $user;
    }

    private function completeLogin(User $user, Request $request, string $auditAction)
    {
        $remember = session('2fa:remember', false);

        Auth::login($user, $remember);
        session()->forget(['2fa:user_id', '2fa:remember']);
        $request->session()->regenerate();

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        AuditLog::record($auditAction, 'auth', $user);

        return redirect()->intended(route('admin.dashboard'));
    }
}