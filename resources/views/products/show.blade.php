<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->description }} - Product Details</title>
    <style>
        /* Similar styling as index page */
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 40px;
            background-color: #f8f9fa; 
        }
        
        .container { 
            max-width: 700px; 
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
            border-bottom: 3px solid #007bff;
            padding-bottom: 15px;
        }
        
        .role-indicator {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
        
        .role-manager {
            background: #d4edda;
            color: #155724;
        }
        
        .role-visitor {
            background: #fff3cd;
            color: #856404;
        }
        
        .product-card {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            border-left: 5px solid #28a745;
            margin: 30px 0;
        }
        
        .product-detail {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            padding: 15px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .detail-label {
            font-weight: bold;
            color: #495057;
            font-size: 16px;
        }
        
        .detail-value {
            color: #6c757d;
            font-size: 16px;
        }
        
        .price-highlight {
            font-size: 28px;
            color: #28a745;
            font-weight: bold;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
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
        
        .btn-primary { background-color: #007bff; color: white; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-warning { background-color: #ffc107; color: #212529; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn-disabled { 
            background-color: #6c757d; 
            color: white; 
            cursor: not-allowed; 
            opacity: 0.6; 
        }
        
        .btn:hover:not(.btn-disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .unauthorized-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 14px;
            text-align: center;
        }
        
        .nav-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        
        .nav-links a {
            color: #6c757d;
            text-decoration: none;
            margin: 0 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $product->description }}</h1>
        
        {{-- Role indicator --}}
        <div class="role-indicator {{ Auth::user()->is_manager ? 'role-manager' : 'role-visitor' }}">
            Viewing as: {{ Auth::user()->is_manager ? 'Manager' : 'Visitor' }} 
            ({{ Auth::user()->name }})
        </div>
        
        <div class="product-card">
            <div class="product-detail">
                <span class="detail-label">Product ID:</span>
                <span class="detail-value">{{ $product->id }}</span>
            </div>
            
            <div class="product-detail">
                <span class="detail-label">Description:</span>
                <span class="detail-value">{{ $product->description }}</span>
            </div>
            
            <div class="product-detail">
                <span class="detail-label">Size:</span>
                <span class="detail-value">{{ $product->size }}</span>
            </div>
            
            <div class="product-detail">
                <span class="detail-label">Price:</span>
                <span class="detail-value price-highlight">${{ number_format($product->price, 2) }}</span>
            </div>
            
            @if($product->created_at)
                <div class="product-detail">
                    <span class="detail-label">Created:</span>
                    <span class="detail-value">{{ $product->created_at->format('F d, Y \a\t h:i A') }}</span>
                </div>
            @endif
            
            @if($product->updated_at)
                <div class="product-detail">
                    <span class="detail-label">Last Updated:</span>
                    <span class="detail-value">{{ $product->updated_at->format('F d, Y \a\t h:i A') }}</span>
                </div>
            @endif
        </div>
        
        {{-- Step 1: Role-based action buttons --}}
        <div class="action-buttons">
            {{-- Back to products button - always available --}}
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                📋 View All Products
            </a>
            
            {{-- Edit button - only for managers --}}
            @can('write-products')
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                    ✏️ Edit Product
                </a>
            @else
                <span class="btn btn-disabled" title="Manager role required to edit products">
                    ✏️ Edit Product (Manager Only)
                </span>
            @endcan
            
            {{-- Delete button - only for managers --}}
            @can('delete-products')
                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this product?')">
                        🗑️ Delete Product
                    </button>
                </form>
            @else
                <span class="btn btn-disabled" title="Manager role required to delete products">
                    🗑️ Delete Product (Manager Only)
                </span>
            @endcan
        </div>
        
        {{-- Show authorization message for visitors --}}
        @if(!Auth::user()->is_manager)
            <div class="unauthorized-message">
                ⚠️ You are viewing as a Visitor. Only Managers can edit or delete products.
                Contact your administrator to upgrade your role for full access.
            </div>
        @endif
        
        <div class="nav-links">
            <a href="{{ route('products.index') }}">← Back to Products</a>
            <a href="/">← Back to Home</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </div>
    </div>
</body>
</html>
