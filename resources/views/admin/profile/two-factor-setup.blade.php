@extends('admin.layouts.app')

@section('title', 'Set Up Two-Factor Authentication')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.2fa.index') }}" class="text-decoration-none small">
            <i class="fas fa-arrow-left me-1"></i> Back to 2FA settings
        </a>
        <h1 class="h3 mb-1 mt-2">Set Up Two-Factor Authentication</h1>
        <p class="text-muted mb-0">Step 1 of 2: Scan the QR code with your authenticator app.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-3">Scan QR Code</h5>
                    @if ($qrSvg)
                        <div class="mb-3 d-inline-block p-3 bg-white border rounded">
                            {!! $qrSvg !!}
                        </div>
                    @else
                        <div class="alert alert-warning small text-start">
                            QR code unavailable. Use the manual entry code below in your authenticator app.
                        </div>
                    @endif

                    <p class="small text-muted mb-2">Or enter this code manually:</p>
                    <div class="d-flex justify-content-center">
                        <code class="px-3 py-2 bg-light border rounded" style="font-size: 1rem; letter-spacing: 1px;">{{ $secret }}</code>
                    </div>
                    <p class="small text-muted mt-2 mb-0">Email: {{ $email }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Verify Code</h5>
                    <p class="text-muted small">Enter the 6-digit code from your authenticator app.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.2fa.confirm') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="code" class="form-label">6-digit code</label>
                            <input type="text" name="code" id="code" class="form-control form-control-lg text-center"
                                   inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code"
                                   placeholder="000000" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-check me-1"></i> Verify and Enable 2FA
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection