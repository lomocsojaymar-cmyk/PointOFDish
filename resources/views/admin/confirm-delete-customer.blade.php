@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Customer Deletion</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-slash fa-4x text-danger mb-3"></i>
                        <h5 class="mb-3">Are you sure you want to delete this customer?</h5>
                        <div class="alert alert-warning">
                            <p>Customer: <strong>{{ $customer->name }}</strong></p>
                            <p>Phone Number: <strong>{{ $customer->phone_number }}</strong></p>
                            <p class="mb-0">This action can be undone by an administrator if needed.</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.customers.delete', $customer->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('admin.customers') }}" class="btn btn-secondary me-2">
                                <i class="fas fa-arrow-left me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>Delete Customer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 