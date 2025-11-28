<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Role-Based Access</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 40px;
            background-color: #f8f9fa; 
        }
        
        .container { 
            max-width: 800px; 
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
        
        /* User role indicator */
        .role-indicator {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .role-manager {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .role-visitor {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .btn-disabled {
            background-color: #6c757d;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .product-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .product-item {
            background: #f8f9fa;
            margin: 15px 0;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
            transition: transform 0.2s;
            position: relative;
        }
        
        .product-item:hover {
            transform: translateX(5px);
            background: #e9ecef;
        }
        
        .product-link {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            font-size: 18px;
            display: block;
            margin-bottom: 10px;
        }
        
        .product-link:hover {
            color: #0056b3;
            text-decoration: underline;
        }
        
        .product-details {
            color: #666;
            font-size: 14px;
        }
        
        .product-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .action-btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-edit {
            background: #ffc107;
            color: #212529;
        }
        
        .btn-edit:hover {
            background: #e0a800;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .unauthorized-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 12px;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Products Catalog</h1>
        
        {{-- Step 1: Display current user role and permissions --}}
        <div class="role-indicator {{ Auth::user()->is_manager ? 'role-manager' : 'role-visitor' }}">
            <strong>👤 Current User:</strong> {{ Auth::user()->name }}<br>
            <strong>📧 Email:</strong> {{ Auth::user()->email }}<br>
            <strong>🎭 Role:</strong> 
            @if(Auth::user()->is_manager)
                Manager (Full Access) ✅
            @elseif(Auth::user()->is_visitor)
                Visitor (Read Only) 👁️
            @else
                No Role Assigned ❌
            @endif
            <br>
            <strong>🔐 Permissions:</strong>
            @can('view-products') View @else <del>View</del> @endcan |
            @can('write-products') Create/Edit @else <del>Create/Edit</del> @endcan |
            @can('delete-products') Delete @else <del>Delete</del> @endcan
        </div>
        
        {{-- Display success message --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- Step 1: Show Add Product button only if user can write products --}}
        <div style="text-align: center; margin-bottom: 30px;">
            @can('write-products')
                {{-- User has permission to create products --}}
                <a href="{{ route('products.create') }}" class="btn">
                    ➕ Add New Product
                </a>
            @else
                {{-- User doesn't have permission - show disabled button with explanation --}}
                <span class="btn btn-disabled" title="You need Manager role to create products">
                    ➕ Add New Product (Manager Only)
                </span>
                <div class="unauthorized-message">
                    ⚠️ You need Manager role to create new products. Contact your administrator for access.
                </div>
            @endcan
        </div>
        
        {{-- Step 1: Display products list --}}
        @if($products->count() > 0)
            <ul class="product-list">
                @foreach($products as $product)
                    <li class="product-item">
                        {{-- Product link - available to everyone who can view products --}}
                        <a href="{{ route('products.show', $product) }}" class="product-link">
                            {{ $product->description }}
                        </a>
                        
                        <div class="product-details">
                            <strong>ID:</strong> {{ $product->id }} |
                            <strong>Size:</strong> {{ $product->size }} |
                            <strong>Price:</strong> ${{ number_format($product->price, 2) }}
                            
                            {{-- Display timestamps if available --}}
                            @if($product->created_at)
                                <br><small>Added: {{ $product->created_at->format('M d, Y') }}</small>
                            @endif
                        </div>
                        
                        {{-- Step 1: Role-based action buttons --}}
                        <div class="product-actions">
                            {{-- Edit button - only for managers --}}
                            @can('write-products')
                                <a href="{{ route('products.edit', $product) }}" class="action-btn btn-edit">
                                    ✏️ Edit
                                </a>
                            @else
                                <span class="action-btn btn-disabled" title="Manager role required">
                                    ✏️ Edit (Manager Only)
                                </span>
                            @endcan
                            
                            {{-- Delete button - only for managers --}}
                            @can('delete-products')
                                <form method="POST" action="{{ route('products.destroy', $product) }}" 
                                      style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete" 
                                            onclick="return confirm('Are you sure you want to delete {{ $product->description }}?')">
                                        🗑️ Delete
                                    </button>
                                </form>
                            @else
                                <span class="action-btn btn-disabled" title="Manager role required">
                                    🗑️ Delete (Manager Only)
                                </span>
                            @endcan
                            
                            {{-- Role indicator for this product's actions --}}
                            <small style="margin-left: 10px; color: #6c757d;">
                                @if(Auth::user()->is_manager)
                                    (Full Access)
                                @else
                                    (View Only)
                                @endif
                            </small>
                        </div>
                    </li>
                @endforeach
            </ul>
            
            <div style="text-align: center; margin-top: 20px; color: #666;">
                Total Products: {{ $products->count() }}
            </div>
        @else
            <div style="text-align: center; color: #dc3545; padding: 40px;">
                <h3>No products found!</h3>
                @can('write-products')
                    <p><a href="{{ route('products.create') }}">Add the first product</a></p>
                @else
                    <p>No products are available. Contact a Manager to add products.</p>
                @endcan
            </div>
        @endif
        
        <div class="nav-links">
            <a href="/">← Back to Home</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            
            {{-- Logout form --}}
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #007bff; cursor: pointer; text-decoration: underline;">
                    Logout
                </button>
            </form>
        </div>
    </div>
</body>
</html>
