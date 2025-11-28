<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    {{-- Custom CSS for 404 page --}}
<style>
    .display-1 {
        font-size: 8rem;
        font-weight: bold;
    }
    
    .card {
        border-radius: 15px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .btn-lg {
        padding: 12px 30px;
        border-radius: 25px;
    }
    
    .gap-3 {
        gap: 1rem;
    }
</style>
</head>
<body>

{{-- Custom 404 Error Page --}}
{{-- This file is automatically loaded by Laravel when a 404 error occurs --}}
@extends('layouts.app')

@section('title', 'Page Not Found - 404')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Error Card Container --}}
            <div class="card shadow-lg border-0">
                <div class="card-body text-center p-5">
                    {{-- Large 404 Display --}}
                    <h1 class="display-1 text-primary mb-4">
                        <i class="fas fa-exclamation-triangle"></i> 404
                    </h1>
                    
                    {{-- Error Message --}}
                    <h2 class="h3 mb-3 text-dark">Oops! Page Not Found</h2>
                    <p class="lead text-muted mb-4">
                        The page you are looking for might have been removed, 
                        had its name changed, or is temporarily unavailable.
                    </p>
                    
                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        {{-- Go Back Button --}}
                        <button onclick="history.back()" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-arrow-left"></i> Go Back
                        </button>
                        
                        {{-- Home Button --}}
                        <a href="{{ route('welcome') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-home"></i> Go to Homepage
                        </a>
                        
                        {{-- Products Button (if user is authenticated) --}}
                        @auth
                            <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">
                                <i class="fas fa-box"></i> View Products
                            </a>
                        @endauth
                    </div>
                    
                    {{-- Additional Help Information --}}
                    <div class="mt-5 pt-4 border-top">
                        <h5 class="text-muted">Need Help?</h5>
                        <p class="small text-muted">
                            If you believe this is an error, please contact our support team.
                        </p>
                        
                        {{-- Display URL that caused the error (for debugging) --}}
                        @if(config('app.debug'))
                            <div class="alert alert-info mt-3">
                                <small><strong>Debug Info:</strong> Requested URL: {{ request()->url() }}</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
    
</body>
</html>