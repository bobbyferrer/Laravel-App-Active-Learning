<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

{{-- Custom 500 Server Error Page --}}
{{-- This page is shown when there's an internal server error --}}
@extends('layouts.app')

@section('title', 'Server Error - 500')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center p-5">
                    {{-- Large 500 Display --}}
                    <h1 class="display-1 text-danger mb-4">
                        <i class="fas fa-server"></i> 500
                    </h1>
                    
                    {{-- Error Message --}}
                    <h2 class="h3 mb-3 text-dark">Internal Server Error</h2>
                    <p class="lead text-muted mb-4">
                        Something went wrong on our end. We're working to fix this issue.
                        Please try again later.
                    </p>
                    
                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <button onclick="location.reload()" class="btn btn-outline-warning btn-lg">
                            <i class="fas fa-redo"></i> Try Again
                        </button>
                        
                        <a href="{{ route('welcome') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-home"></i> Go to Homepage
                        </a>
                    </div>
                    
                    {{-- Error ID for support (in production) --}}
                    <div class="mt-5 pt-4 border-top">
                        <p class="small text-muted">
                            Error ID: {{ Str::random(8) }} | Time: {{ now()->format('Y-m-d H:i:s') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
    
</body>
</html>