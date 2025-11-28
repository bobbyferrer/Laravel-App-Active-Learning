<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProductsController;


/*
|--------------------------------------------------------------------------
| Exercise 13: Protected Routes with Authentication
|--------------------------------------------------------------------------
*/

// Step 2: Apply 'auth' middleware to products controller
// The 'auth' middleware ensures users must be logged in to access these routes
// If not authenticated, users are automatically redirected to /login
Route::middleware(['auth'])->group(function () {
    
    // All product routes now require authentication
    // Users must login before they can:
    // - View products list
    // - Create new products  
    // - Edit existing products
    // - Delete products
    Route::resource('products', ProductsController::class);
});

// Alternative syntax (same functionality):
// Route::resource('products', ProductsController::class)->middleware('auth');

/*
|--------------------------------------------------------------------------
| Dashboard Route (added by Breeze)
|--------------------------------------------------------------------------
*/


Route::get('/', function () {
    // Retrieve current count (default 0) and increment
    $visits = session()->get('visits', 0) + 1;
    session()->put('visits', $visits);

    // Track last visit as a human-readable string
    $lastVisit = session()->get('last_visit');
    session()->put('last_visit', now()->format('Y-m-d H:i:s'));

    // Maintain a simple visit history (timestamps)
    $visitHistory = session()->get('visit_history', []);
    $visitHistory[] = now()->format('Y-m-d H:i:s');
    // Keep only the latest 20 entries to avoid unbounded growth
    $visitHistory = array_slice($visitHistory, -20);
    session()->put('visit_history', $visitHistory);

    return view('welcome', compact('visits', 'lastVisit', 'visitHistory'));

    /*
    |--------------------------------------------------------------------------
    | Exercise 11: Completing CRUD Functionality Routes
    |--------------------------------------------------------------------------
    */

    // Step 1: Enable full resource routes for complete CRUD functionality
    // This creates all RESTful routes:
    // GET    /products           -> index   (list all products)
    // GET    /products/create    -> create  (show create form)
    // POST   /products           -> store   (save new product)
    // GET    /products/{product} -> show    (show single product)
    // GET    /products/{product}/edit -> edit (show edit form)
    // PUT    /products/{product} -> update  (update product)
    // DELETE /products/{product} -> destroy (delete product)
    Route::resource('products', ProductsController::class);
    // Route::resource('products', ProductsController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
});

// Reset the visits-related session state and redirect back to home with a flash message
Route::get('/reset-visits', function () {
    session()->forget(['visits', 'last_visit', 'visit_history']);
    return redirect('/')->with('success', 'Visit counter has been reset!');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



