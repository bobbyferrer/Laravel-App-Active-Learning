<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Laravel Authentication Exercise</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container { 
            max-width: 600px; 
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
        }
        
        .logo {
            font-size: 3em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
            text-decoration: underline;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        /* Authentication status section */
        .auth-status {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .auth-status.authenticated {
            border-left: 5px solid #28a745;
            background: #d4edda;
        }
        
        .auth-status.guest {
            border-left: 5px solid #ffc107;
            background: #fff3cd;
        }
        
        .visit-counter {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            border-left: 5px solid #28a745;
        }
        
        .counter-text {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .counter-number {
            font-size: 2em;
            font-weight: bold;
            color: #28a745;
        }
        
        .action-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin: 30px 0;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .reset-link {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s ease;
            margin-top: 20px;
        }
        
        .reset-link:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .user-info {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">Grocerific</div>
        <div class="subtitle">
            (+632) 736-8128<br>
            2F Home Studio Building, 63 Connecticut St., Northeast Greendale, San Juan, Philippines
        </div>
        
        {{-- Step 4: Authentication Status Display --}}
        @auth
            {{-- User is authenticated (logged in) --}}
            <div class="auth-status authenticated">
                <h3>✅ Welcome back, {{ Auth::user()->name }}!</h3>
                <p>You are currently logged in.</p>
                
                <div class="user-info">
                    <strong>User Details:</strong><br>
                    Name: {{ Auth::user()->name }}<br>
                    Email: {{ Auth::user()->email }}<br>
                    Registered: {{ Auth::user()->created_at->format('M d, Y') }}
                </div>
            </div>
            
            <div class="action-links">
                {{-- Step 4: Continue link to protected products --}}
                <a href="{{ route('products.index') }}" class="btn btn-success">
                    🛍️ Continue to Products
                </a>
                
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    📊 Dashboard
                </a>
                
                {{-- Logout form --}}
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        🚪 Logout
                    </button>
                </form>
            </div>
        @else
            {{-- User is not authenticated (guest) --}}
            <div class="auth-status guest">
                <h3>👋 Welcome, Guest!</h3>
                <p>Please login or register to access the products section.</p>
            </div>
            
            <div class="action-links">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    🔑 Login
                </a>
                
                <a href="{{ route('register') }}" class="btn btn-success">
                    📝 Register
                </a>
                
                {{-- This link will redirect to login since products requires auth --}}
                <a href="{{ route('products.index') }}" class="btn btn-warning">
                    🛍️ Try Products (Login Required)
                </a>
            </div>
        @endauth
        
        {{-- Visit counter from previous exercises --}}
        <div class="visit-counter">
            <div class="counter-text">
                @if($visits == 1)
                    You have visited this page <span class="counter-number">{{ $visits }}</span> time
                @else
                    You have visited this page <span class="counter-number">{{ $visits }}</span> times
                @endif
            </div>
        </div>
        
        <a href="/reset-visits" class="reset-link">Reset Visits</a>
        
        {{-- Debug information --}}
        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 12px; color: #666;">
            <strong>Debug Info:</strong><br>
            Authentication Status: {{ Auth::check() ? 'Logged In' : 'Guest' }}<br>
            @auth
                User ID: {{ Auth::id() }}<br>
                User Name: {{ Auth::user()->name }}<br>
            @endauth
            Current visits: {{ $visits }}<br>
        </div>
    </div>
</body>
</html>
