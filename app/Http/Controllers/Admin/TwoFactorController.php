<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function index(): View
    {
        return view('admin.profile.two-factor', [
            'user' => auth()->user(),
            'enabled' => auth()->user()->two_factor_confirmed_at !== null,
        ]);
    }

    public function enable(Request $request)
    {
        $user = auth()->user();

        if ($user->two_factor_confirmed_at) {
            return redirect()->route('admin.2fa.index')
                ->with('error', 'Two-factor authentication is already enabled.');
        }

        $google2fa = app('pragmarx.google2fa');
        $secret = $google2fa->generateSecretKey();

        session(['2fa:setup_secret' => $secret]);

        return view('admin.profile.two-factor-setup', [
            'secret' => $secret,
            'qrSvg' => $this->makeQrSvg($user->email, $secret),
            'email' => $user->email,
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'size:6']]);

        $user = auth()->user();
        $secret = session('2fa:setup_secret');

        if (!$secret) {
            return redirect()->route('admin.2fa.index')
                ->with('error', 'Setup session expired. Please try again.');
        }

        $google2fa = app('pragmarx.google2fa');
        if (!$google2fa->verifyKey($secret, $request->input('code'))) {
            return back()->withErrors(['code' => 'Invalid code. Check your authenticator app and try again.']);
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => now(),
        ])->save();

        session()->forget('2fa:setup_secret');
        AuditLog::record('2fa_enabled', 'auth', $user);

        return view('admin.profile.two-factor-recovery', [
            'recoveryCodes' => $recoveryCodes,
            'fresh' => true,
        ]);
    }

    public function showRecoveryCodes(): View
    {
        $user = auth()->user();
        if (!$user->two_factor_recovery_codes) {
            return redirect()->route('admin.2fa.index')
                ->with('error', 'Two-factor authentication is not enabled.');
        }

        $codes = json_decode(decrypt($user->two_factor_recovery_codes), true);

        return view('admin.profile.two-factor-recovery', [
            'recoveryCodes' => $codes,
            'fresh' => false,
        ]);
    }

    public function regenerateRecovery(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);

        $user = auth()->user();
        if (!$user->two_factor_confirmed_at) {
            return redirect()->route('admin.2fa.index');
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ])->save();

        AuditLog::record('2fa_recovery_regenerated', 'auth', $user);

        return view('admin.profile.two-factor-recovery', [
            'recoveryCodes' => $recoveryCodes,
            'fresh' => true,
        ]);
    }

    public function disable(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);

        $user = auth()->user();

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        AuditLog::record('2fa_disabled', 'auth', $user);

        return redirect()->route('admin.2fa.index')
            ->with('success', 'Two-factor authentication disabled.');
    }

    private function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
        }
        return $codes;
    }

    private function makeQrSvg(string $email, string $secret): ?string
    {
        try {
            if (!class_exists('\BaconQrCode\Writer')) {
                return null;
            }

            $google2fa = app('pragmarx.google2fa');
            $url = $google2fa->getQRCodeUrl(config('app.name'), $email, $secret);

            $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(220),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
            );
            $writer = new \BaconQrCode\Writer($renderer);
            return $writer->writeString($url);
        } catch (\Throwable $e) {
            return null;
        }
    }
}