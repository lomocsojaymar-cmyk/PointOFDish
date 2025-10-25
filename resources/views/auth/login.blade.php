@extends('layouts.app')


@section('styles')
<style>
    .auth-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
    }
    
    .auth-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .auth-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    
    .auth-header {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        padding: 20px;
        text-align: center;
        border-bottom: none;
    }
    
    .auth-title {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }
    
    .auth-body {
        padding: 30px;
    }
    
    .auth-input {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e1e1e1;
        transition: all 0.3s ease;
    }
    
    .auth-input:focus {
        border-color: #6a11cb;
        box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
    }
    
    .auth-btn {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .auth-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
    }
    
    .auth-link {
        color: #6a11cb;
        transition: all 0.3s ease;
    }
    
    .auth-link:hover {
        color: #2575fc;
        text-decoration: none;
    }
    
    .auth-footer {
        background-color: #f8f9fa;
        border-top: none;
        text-align: center;
        padding: 15px;
    }
</style>
@endsection

@section('content')
<div class="container auth-container">
    <div class="row justify-content-center w-100">
        <div class="col-md-6">
            <div class="card auth-card">
                <div class="card-header auth-header">
                    <h3 class="auth-title">
                        <i class="fas fa-sign-in-alt me-2"></i>{{ __('Login to HubHub') }}
                    </h3>
                </div>

                <div class="card-body auth-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-primary auth-btn">
                                {{ __('Login') }}
                            </button>
                        </div>

                        <div class="text-center">
                            @if (Route::has('password.request'))
                                <a class="auth-link" href="{{ route('password.request') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
                
                <div class="card-footer auth-footer">
                    <p class="mb-0">Don't have an account? <a href="{{ route('register') }}" class="auth-link">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
