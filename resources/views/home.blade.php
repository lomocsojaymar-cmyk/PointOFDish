@extends('layouts.app')

@section('styles')
<style>
    .welcome-card {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .welcome-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .welcome-header {
        background: rgba(255, 255, 255, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
    }

    .welcome-body {
        color: white;
        padding: 3rem 2rem;
        text-align: center;
    }

    .welcome-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        opacity: 0.9;
    }

    .welcome-title {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .welcome-text {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 2rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .welcome-btn {
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-primary-custom {
        background: white;
        color: #6a11cb;
        border: none;
    }

    .btn-primary-custom:hover {
        background: rgba(255, 255, 255, 0.9);
        transform: translateY(-2px);
    }

    .btn-secondary-custom {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .btn-secondary-custom:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="welcome-card">
                <div class="welcome-header p-4">
                    <h4 class="mb-0">{{ __('Welcome to Point of Dish') }}</h4>
                </div>

                <div class="welcome-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <i class="fas fa-utensils welcome-icon"></i>
                    <h2 class="welcome-title">{{ __('Where Every Dish Tells a Story!') }}</h2>
                    <p class="welcome-text">{{ __('Ready to serve up excellence? Your culinary journey begins here. Transform every order into a masterpiece with our powerful kitchen management tools.') }}</p>
                    
                    <div class="action-buttons">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="welcome-btn btn-primary-custom">
                                <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                            </a>
                            <a href="{{ route('admin.products') }}" class="welcome-btn btn-secondary-custom">
                                <i class="fas fa-box me-2"></i>Manage Products
                            </a>
                        @elseif(auth()->user()->isCashier())
                            <a href="{{ route('cashier.dashboard') }}" class="welcome-btn btn-primary-custom">
                                <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                            </a>
                            <a href="{{ route('cashier.pos') }}" class="welcome-btn btn-secondary-custom">
                                <i class="fas fa-cash-register me-2"></i>Open POS
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
