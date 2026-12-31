@extends('admin.layouts.app')

@section('title', 'Recovery Codes')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.2fa.index') }}" class="text-decoration-none small">
            <i class="fas fa-arrow-left me-1"></i> Back to 2FA settings
        </a>
        <h1 class="h3 mb-1 mt-2">Recovery Codes</h1>
        @if ($fresh)
            <p class="text-muted mb-0">Two-factor authentication is now enabled. Save these codes somewhere safe.</p>
        @else
            <p class="text-muted mb-0">Use these codes if you lose access to your authenticator app.</p>
        @endif
    </div>

    @if ($fresh)
        <div class="alert alert-warning">
            <strong><i class="fas fa-exclamation-triangle me-1"></i> Important:</strong>
            These recovery codes will not be shown again. Save them somewhere safe — a password manager or printed paper. Each code can be used only once.
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="row g-2" id="recovery-codes">
                @foreach ($recoveryCodes as $code)
                    <div class="col-md-6">
                        <code class="d-block p-2 bg-light border rounded text-center" style="font-size: 1rem; letter-spacing: 1px;">{{ $code }}</code>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="copyCodes()">
                    <i class="fas fa-copy me-1"></i> Copy all codes
                </button>
                @if (!$fresh)
                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="collapse" data-bs-target="#regenForm">
                        <i class="fas fa-rotate me-1"></i> Regenerate codes
                    </button>
                @endif
            </div>

            @if (!$fresh)
                <div class="collapse mt-3" id="regenForm">
                    <form method="POST" action="{{ route('admin.2fa.recovery.regenerate') }}" class="border rounded p-3 bg-light">
                        @csrf
                        <p class="small mb-2"><strong>Confirm with your password:</strong></p>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" placeholder="Your current password" required>
                            <button type="submit" class="btn btn-warning">Regenerate</button>
                        </div>
                    </form>
                </div>
            @endif

            @if ($fresh)
                <div class="mt-3">
                    <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i> I've saved my recovery codes
                    </a>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function copyCodes() {
            const codes = Array.from(document.querySelectorAll('#recovery-codes code')).map(c => c.textContent).join('\n');
            navigator.clipboard.writeText(codes).then(() => {
                const btn = event.target.closest('button');
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
                setTimeout(() => btn.innerHTML = orig, 2000);
            });
        }
    </script>
    @endpush
@endsection