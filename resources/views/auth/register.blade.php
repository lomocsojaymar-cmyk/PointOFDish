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
                        <i class="fas fa-user-plus me-2"></i>{{ __('Create Account') }}
                    </h3>
                </div>

                <div class="card-body auth-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input id="name" type="text" class="form-control auth-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Enter your full name">

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Enter your email address">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">{{ __('Account Type') }}</label>
                            <select id="role" class="form-select auth-input @error('role') is-invalid @enderror" name="role" required>
                                <option value="cashier">Cashier</option>
                                <option value="admin">Admin</option>
                            </select>

                            @error('role')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Create a password">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                            <input id="password-confirm" type="password" class="form-control auth-input" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password">
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary auth-btn">
                                {{ __('Register') }}
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer auth-footer">
                    <p class="mb-0">Already have an account? <a href="{{ route('login') }}" class="auth-link">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
