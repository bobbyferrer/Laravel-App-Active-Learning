<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product - Laravel Forms Exercise</title>
    <style>
        /* Professional form styling */
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 40px;
            background-color: #f8f9fa; 
        }
        
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h1 { 
            color: #333; 
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 15px;
        }
        
        /* Form styling */
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        
        /* Error styling */
        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }
        
        input.is-invalid {
            border-color: #dc3545;
            background-color: #f8d7da;
        }
        
        /* Button styling */
        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        /* Success message styling */
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #c3e6cb;
            margin-bottom: 20px;
        }
        
        /* Navigation links */
        .nav-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .nav-links a {
            color: #007bff;
            text-decoration: none;
            margin: 0 15px;
            font-size: 14px;
        }
        
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Product</h1>
        
        {{-- Display success message if redirected back with success --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- 
            Step 3: Create HTML form for product creation
            action="/products" - Form submits to POST /products route
            method="POST" - Uses POST HTTP method for form submission
            @csrf - Laravel CSRF protection token (prevents cross-site request forgery)
        --}}
        <form action="/products" method="POST">
            {{-- 
                CSRF Token - CRITICAL for security
                Laravel requires this token for all POST/PUT/DELETE requests
                Protects against Cross-Site Request Forgery attacks
            --}}
            @csrf
            
            {{-- Description Field --}}
            <div class="form-group">
                <label for="description">Product Description *</label>
                {{-- 
                    old('description') repopulates the field with previously entered data
                    This happens when validation fails and user is redirected back
                    $errors->has('description') checks if this field has validation errors
                --}}
                <input 
                    type="text" 
                    id="description" 
                    name="description" 
                    value="{{ old('description') }}"
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                    placeholder="Enter product description (e.g., Coke Can)"
                >
                
                {{-- Display validation error for description field --}}
                @error('description')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            {{-- Size Field --}}
            <div class="form-group">
                <label for="size">Product Size *</label>
                <input 
                    type="text" 
                    id="size" 
                    name="size" 
                    value="{{ old('size') }}"
                    class="{{ $errors->has('size') ? 'is-invalid' : '' }}"
                    placeholder="Enter product size (e.g., 330ml, Large, 500g)"
                >
                
                {{-- Display validation error for size field --}}
                @error('size')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            {{-- Price Field --}}
            <div class="form-group">
                <label for="price">Product Price *</label>
                <input 
                    type="number" 
                    id="price" 
                    name="price" 
                    value="{{ old('price') }}"
                    class="{{ $errors->has('price') ? 'is-invalid' : '' }}"
                    placeholder="Enter price (1 - 100,000)"
                    min="1"
                    max="100000"
                    step="0.01"
                >
                
                {{-- Display validation error for price field --}}
                @error('price')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            {{-- Form Buttons --}}
            <div class="btn-container">
                {{-- Submit Button --}}
                <button type="submit" class="btn btn-primary">
                    Save Product
                </button>
                
                {{-- 
                    Step 4: Cancel Button with JavaScript
                    Uses window.location.href to redirect to products index
                    This is client-side navigation (happens in browser)
                --}}
                <input 
                    type="button" 
                    onclick="window.location.href = '/products';" 
                    value="Cancel" 
                    class="btn btn-secondary"
                >
                
                {{-- Alternative cancel button implementations --}}
                {{-- <a href="/products" class="btn btn-secondary">Cancel</a> --}}
                {{-- <button type="button" onclick="history.back()" class="btn btn-secondary">Cancel</button> --}}
            </div>
        </form>
        
        {{-- Navigation Links --}}
        <div class="nav-links">
            <a href="/products">← Back to Products</a>
            <a href="/">← Back to Home</a>
        </div>
        
        {{-- Debug information (for educational purposes) --}}
        <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 12px; color: #666;">
            <strong>Debug Info:</strong><br>
            Form Action: POST /products<br>
            CSRF Token: {{ csrf_token() }}<br>
            @if($errors->any())
                Validation Errors: {{ $errors->count() }}<br>
            @endif
            Old Input: {{ json_encode(old()) }}
        </div>
    </div>
</body>
</html>
