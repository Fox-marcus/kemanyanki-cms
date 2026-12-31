@extends('admin.layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.profile.edit') }}" class="text-decoration-none small">
            <i class="fas fa-arrow-left me-1"></i> Back to profile
        </a>
        <h1 class="h3 mb-1 mt-2">Two-Factor Authentication</h1>
        <p class="text-muted mb-0">Add an extra layer of security to your account.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    @if ($enabled)
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <div style="width:48px; height:48px; background:#DCFCE7; border-radius:12px; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-shield-halved fa-lg" style="color:#16A34A;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-1">Two-factor authentication is <span class="badge bg-success">Enabled</span></h5>
                                <p class="text-muted mb-3 small">
                                    Your account is protected. You will need a code from your authenticator app when signing in.
                                </p>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('admin.2fa.recovery.show') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-key me-1"></i> View Recovery Codes
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#disableForm">
                                        <i class="fas fa-times me-1"></i> Disable 2FA
                                    </button>
                                </div>

                                <div class="collapse mt-3" id="disableForm">
                                    <form method="POST" action="{{ route('admin.2fa.disable') }}" class="border rounded p-3 bg-light">
                                        @csrf
                                        @method('DELETE')
                                        <p class="small mb-2"><strong>Confirm with your password:</strong></p>
                                        <div class="input-group">
                                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Your current password" required>
                                            <button type="submit" class="btn btn-danger">Disable 2FA</button>
                                        </div>
                                        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <div style="width:48px; height:48px; background:#FEF3C7; border-radius:12px; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-shield-halved fa-lg" style="color:#D97706;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-1">Two-factor authentication is <span class="badge bg-secondary">Disabled</span></h5>
                                <p class="text-muted mb-3 small">
                                    We strongly recommend enabling 2FA. You'll need an authenticator app like Google Authenticator, Authy, or Microsoft Authenticator.
                                </p>
                                <form method="POST" action="{{ route('admin.2fa.enable') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-shield-halved me-1"></i> Enable 2FA
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">How it works</h6>
                    <ol class="small mb-0 ps-3">
                        <li>Install an authenticator app</li>
                        <li>Scan the QR code</li>
                        <li>Enter the 6-digit code</li>
                        <li>Save your recovery codes</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection