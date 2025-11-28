<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;

/*
|--------------------------------------------------------------------------
| API Routes with Role-Based Authorization
|--------------------------------------------------------------------------
| Step 2: API routes with auth:sanctum middleware and role-based access
| These routes return JSON responses for API consumers
*/

// Public API routes (no authentication required)
Route::get('/status', function () {
    return response()->json([
        'status' => 'API is working',
        'timestamp' => now(),
        'version' => '1.0'
    ]);
});

// Protected API routes - require authentication
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Routes accessible by both managers and visitors
    // These routes check for basic authentication only
    Route::get('/products', [ProductApiController::class, 'index'])
         ->middleware('can:view-products');
    
    Route::get('/products/{product}', [ProductApiController::class, 'show'])
         ->middleware('can:view-products');
    
    // Routes accessible only by managers (write operations)
    Route::middleware(['can:write-products'])->group(function () {
        Route::post('/products', [ProductApiController::class, 'store']);
        Route::put('/products/{product}', [ProductApiController::class, 'update']);
        Route::patch('/products/{product}', [ProductApiController::class, 'update']);
    });
    
    // Routes accessible only by managers (delete operations)
    Route::middleware(['can:delete-products'])->group(function () {
        Route::delete('/products/{product}', [ProductApiController::class, 'destroy']);
    });
    
    // User profile routes
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'roles' => [
                'is_manager' => $request->user()->is_manager,
                'is_visitor' => $request->user()->is_visitor
            ],
            'permissions' => [
                'can_view_products' => $request->user()->can('view-products'),
                'can_write_products' => $request->user()->can('write-products'),
                'can_delete_products' => $request->user()->can('delete-products')
            ]
        ]);
    });
});
