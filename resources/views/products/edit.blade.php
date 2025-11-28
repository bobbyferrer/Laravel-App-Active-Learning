<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $product->description }} - Laravel CRUD</title>
    <style>
        /* Same styling as create form */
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
            border-bottom: 2px solid #ffc107;
            padding-bottom: 15px;
        }
        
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
            border-color: #ffc107;
            box-shadow: 0 0 0 3px rgba(255,193,7,0.1);
        }
        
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
        
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .btn-warning:hover {
            background-color: #e0a800;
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
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #c3e6cb;
            margin-bottom: 20px;
        }
        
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
        <h1>Edit Product: {{ $product->description }}</h1>
        
        {{-- Display success message if redirected back with success --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- 
            Step 3: Edit form using route model binding
            action uses the 'products.update' route with the product model
            method="POST" with @method('PUT') creates a PUT request for updates
        --}}
        <form action="{{ route('products.update', $product) }}" method="POST">
            {{-- CSRF protection token --}}
            @csrf
            
            {{-- 
                Method spoofing: HTML forms only support GET/POST
                @method('PUT') tells Laravel this is actually a PUT request
                PUT is the standard HTTP method for updates
            --}}
            @method('PUT')
            
            {{-- Description Field --}}
            <div class="form-group">
                <label for="description">Product Description *</label>
                {{-- 
                    Pre-populate form with existing data using old() or model data
                    old() takes precedence (for validation errors)
                    $product->description is the fallback (for initial load)
                --}}
                <input 
                    type="text" 
                    id="description" 
                    name="description" 
                    value="{{ old('description', $product->description) }}"
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                    placeholder="Enter product description"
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
                    value="{{ old('size', $product->size) }}"
                    class="{{ $errors->has('size') ? 'is-invalid' : '' }}"
                    placeholder="Enter product size"
                >
                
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
                    value="{{ old('price', $product->price) }}"
                    class="{{ $errors->has('price') ? 'is-invalid' : '' }}"
                    placeholder="Enter price"
                    min="1"
                    max="100000"
                    step="0.01"
                >
                
                @error('price')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            {{-- Form Buttons --}}
            <div class="btn-container">
                {{-- Update Button --}}
                <button type="submit" class="btn btn-warning">
                    💾 Update Product
                </button>
                
                {{-- Cancel Button - go back to product details --}}
                <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">
                    ❌ Cancel
                </a>
            </div>
        </form>
        
        {{-- Navigation Links --}}
        <div class="nav-links">
            <a href="{{ route('products.show', $product) }}">← Back to Product</a>
            <a href="{{ route('products.index') }}">← Back to Products</a>
            <a href="/">← Back to Home</a>
        </div>
        
        {{-- Debug information --}}
        <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 12px; color: #666;">
            <strong>Debug Info:</strong><br>
            Form Action: PUT {{ route('products.update', $product) }}<br>
            Product ID: {{ $product->id }}<br>
            Current Values: {{ json_encode($product->only(['description', 'size', 'price'])) }}<br>
            @if($errors->any())
                Validation Errors: {{ $errors->count() }}<br>
            @endif
        </div>
    </div>
</body>
</html>
