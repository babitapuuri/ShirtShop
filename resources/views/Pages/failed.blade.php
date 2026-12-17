@extends('layouts.app')

@section('title','Order failed')
@section('content')
<div class="container my-40">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow">
                <div class="card-body py-5">
                    <i class="fas fa-times-circle text-danger" style="font-size: 80px;"></i>
                    <h2 class="mt-4 text-danger">Payment Failed / Cancelled</h2>
                    <p class="lead">Sorry, your payment could not be processed.</p>
                    
                    <a href="{{ route('checkout.index') }}" class="btn btn-warning mt-3">
                        Try Again
                    </a>
                    <a href="{{ route('user.home') }}" class="btn btn-secondary mt-3">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection