<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($product) ? 'Edit' : 'Create' }} Product - Laravel CRUD</title>
    <style>
        /* Same styling as edit form */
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
            padding-bottom: 15px;
        }
        
        .create-mode {
            border-bottom: 2px solid #28a745;
        }
        
        .edit-mode {
            border-bottom: 2px solid #ffc107;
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
            border-color: {{ isset($product) ? '#ffc107' : '#28a745' }};
            box-shadow: 0 0 0 3px rgba({{ isset($product) ? '255,193,7' : '40,167,69' }},0.1);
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
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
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
    </style>
</head>
<body>
    <div class="container">
        {{-- 
            Bonus: Unified form that works for both create and edit
            Check if $product exists to determine if we're creating or editing
        --}}
        <h1 class="{{ isset($product) ? 'edit-mode' : 'create-mode' }}">
            {{ isset($product) ? 'Edit Product: ' . $product->description : 'Create New Product' }}
        </h1>
        
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- 
            Dynamic form action and method based on create vs edit mode
            Create: POST to products.store
            Edit: PUT to products.update with product model
        --}}
        <form action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}" method="POST">
            @csrf
            
            {{-- Only add method spoofing for edit mode --}}
            @if(isset($product))
                @method('PUT')
            @endif
            
            {{-- Description Field --}}
            <div class="form-group">
                <label for="description">Product Description *</label>
                <input 
                    type="text" 
                    id="description" 
                    name="description" 
                    value="{{ old('description', isset($product) ? $product->description : '') }}"
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                    placeholder="Enter product description"
                >
                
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
                    value="{{ old('size', isset($product) ? $product->size : '') }}"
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
                    value="{{ old('price', isset($product) ? $product->price : '') }}"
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
            
            {{-- Dynamic buttons based on mode --}}
            <div class="btn-container">
                @if(isset($product))
                    {{-- Edit mode buttons --}}
                    <button type="submit" class="btn btn-warning">
                        💾 Update Product
                    </button>
                    
                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">
                        ❌ Cancel
                    </a>
                @else
                    {{-- Create mode buttons --}}
                    <button type="submit" class="btn btn-success">
                        ➕ Create Product
                    </button>
                    
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        ❌ Cancel
                    </a>
                @endif
            </div>
        </form>
        
        {{-- Dynamic navigation based on mode --}}
        <div class="nav-links">
            @if(isset($product))
                <a href="{{ route('products.show', $product) }}">← Back to Product</a>
            @endif
            <a href="{{ route('products.index') }}">← Back to Products</a>
            <a href="/">← Back to Home</a>
        </div>
    </div>
</body>
</html>
