@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <!-- Header -->
                    <div class="text-center mb-4">
                        <i class="fas fa-envelope-open-text text-primary fa-3x mb-3"></i>
                        <h3 class="fw-bold">Verify Your Email</h3>
                    </div>

                    <!-- Verification Message -->
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>
                            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                        </small>
                    </div>

                    <!-- Success Message -->
                    @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <small>
                                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                            </small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Resend Verification Email
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link text-decoration-none small">
                                <i class="fas fa-sign-out-alt me-1"></i>Log Out
                            </button>
                        </form>
                    </div>

                    <!-- Additional Info -->
                    <div class="mt-4 pt-3 border-top text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Check your spam folder if you don't see the email
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.min-vh-100 {
    min-height: 100vh;
}

.card {
    border-radius: 10px;
}

.btn-primary {
    padding: 0.5rem 1.5rem;
}

.alert-info {
    background-color: #cfe2ff;
    border-color: #b6d4fe;
    color: #084298;
}
</style>
@endsection