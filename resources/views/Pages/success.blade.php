@extends('layouts.app')

@section('title','Order Success')
@section('content')
<div class="container my-40">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow">
                <div class="card-body py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    <h2 class="mt-4 text-success">Payment Successful!</h2>
                    <p class="lead">Thank you for your purchase.</p>
                    <p>Your order has been confirmed.</p>
                    
                    <a href="{{ route('user.home') }}" class="btn btn-primary mt-3">
                        Back to Home
                    </a>
                    <a href="#" class="btn btn-outline-secondary mt-3">
                        View Order Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection