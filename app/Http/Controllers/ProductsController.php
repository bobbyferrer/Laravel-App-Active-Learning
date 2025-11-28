<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Import the Product model
use Illuminate\Support\Facades\Gate;

/**
 * ProductsController - Complete CRUD Implementation
 * 
 * This controller now implements full CRUD functionality:
 * - Create: store() method
 * - Read: index() and show() methods  
 * - Update: edit() and update() methods
 * - Delete: destroy() method
 */

/**
 * ProductsController - Handles all product-related HTTP requests
 * 
 * This controller now uses Eloquent ORM methods instead of raw database queries
 * Eloquent provides a more elegant and object-oriented way to interact with the database
 */
class ProductsController extends Controller
{
    /**
     * Display a listing of all products
     * Step 3: Modified to use Eloquent ORM instead of Query Builder
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        
        // OLD WAY: Using Query Builder (raw database queries)
        // $products = DB::table('products')->get();

        // NEW WAY: Using Eloquent ORM - Step 3 Implementation
        // Product::all() uses Eloquent to retrieve all records from products table
        // This returns a Collection of Product model instances (objects)
        // Each object has properties and methods defined in the Product model
        $products = Product::all();

        
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     * (Unchanged from previous exercises)
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Step 2: Check if user can create products
        // Only managers can create new products
        if (!Gate::allows('write-products')) {
            abort(403, 'You do not have permission to create products.');
        }
        // return view('products.create');
        return view('products.create');
    }

    /**
     * Store a newly created product in the database
     * Step 3: Enhanced to use Eloquent ORM for creating records
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Step 2: Check if user can create products
        if (!Gate::allows('write-products')) {
            abort(403, 'You do not have permission to create products.');
        }
        // Validate the form data (same as before)
        $validatedData = $request->validate([
            'description' => ['required', 'string', 'max:255', 'min:3'],
            'size' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:1', 'max:100000']
        ], [
            // Custom error messages
            'description.required' => 'Product description is required.',
            'description.min' => 'Product description must be at least 3 characters.',
            'size.required' => 'Product size is required.',
            'price.required' => 'Product price is required.',
            'price.numeric' => 'Product price must be a number.',
            'price.min' => 'Product price must be at least 1.',
            'price.max' => 'Product price cannot exceed 100,000.'
        ]);

  

        // Approach 1: Mass assignment (recommended)
        // Uses the $fillable array in the model to determine which fields can be assigned
        $product = Product::create($validatedData);

        // Redirect to products index with success message
        return redirect()->route('products.index')
                        ->with('success', 'Product "' . $product->description . '" created successfully!');
    }

    /**
     * Additional methods to demonstrate Eloquent capabilities
     * These are bonus methods you can show your class
     */

    /**
     * Get products statistics using Eloquent aggregates
     * 
     * @return array
     */
    public function getStatistics()
    {
        return [
            'total_products' => Product::count(),
            'average_price' => Product::avg('price'),
            'highest_price' => Product::max('price'),
            'lowest_price' => Product::min('price'),
            'total_value' => Product::sum('price'),
            'expensive_products' => Product::where('price', '>', 15)->count(),
            'cheap_products' => Product::where('price', '<=', 15)->count(),
        ];
    }

    /**
     * Search products by description
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function search(Request $request)
    {
        $searchTerm = $request->input('search');
        
        if ($searchTerm) {
            // Using Eloquent to search
            $products = Product::where('description', 'like', '%' . $searchTerm . '%')
                              ->orderBy('description')
                              ->get();
        } else {
            $products = Product::all();
        }

        return view('products.index', compact('products'));
    }

    /**
     * Display the specified product
     * Step 1: Modified to use Route Model Binding
     * 
     * @param  \App\Models\Product  $product - Laravel automatically finds the product by ID
     * @return \Illuminate\View\View
     */
    public function show(Product $product)
    {
         // Step 2: Check if user can view products
        if (!Gate::allows('view-products')) {
            abort(403, 'You do not have permission to view this product.');
        }

        // Pass the product model to the view
        // We don't need to pass $id anymore since we have the full model
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     * Major Step 3: New method for displaying edit form
     * 
     * @param  \App\Models\Product  $product - Auto-loaded via route model binding
     * @return \Illuminate\View\View
     */
    public function edit(Product $product)
    {
       // Step 2: Check if user can edit products
        // Only managers can edit products
        if (!Gate::allows('write-products')) {
            abort(403, 'You do not have permission to edit products.');
        }

        // Pass the product to the edit view so form can be pre-populated
        // return view('products.edit', compact('product'));
        return view('products.form', compact('product'));
    }

    /**
     * Update the specified product in storage
     * Major Step 3: New method for handling form updates
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product - Auto-loaded via route model binding
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        // Step 2: Check if user can update products
        if (!Gate::allows('write-products')) {
            abort(403, 'You do not have permission to update products.');
        }
        // Step 3a: Validate the updated form data (same rules as store method)
        $validatedData = $request->validate([
            'description' => ['required', 'string', 'max:255', 'min:3'],
            'size' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:1', 'max:100000']
        ], [
            // Same custom error messages as store method
            'description.required' => 'Product description is required.',
            'description.min' => 'Product description must be at least 3 characters.',
            'size.required' => 'Product size is required.',
            'price.required' => 'Product price is required.',
            'price.numeric' => 'Product price must be a valid number.',
            'price.min' => 'Product price must be at least $1.',
            'price.max' => 'Product price cannot exceed $100,000.'
        ]);

        // Step 3a: Save the updated values to database
        // Using update() method which updates only the changed fields
        $product->update($validatedData);

        // Alternative way to update:
        // $product->description = $validatedData['description'];
        // $product->size = $validatedData['size'];
        // $product->price = $validatedData['price'];
        // $product->save();

        // Step 3b: Redirect to Products Listing page with success message
        return redirect()->route('products.index')
                        ->with('success', 'Product "' . $product->description . '" was updated successfully!');
    }

    /**
     * Remove the specified product from storage
     * Major Step 4: New method for deleting products
     * 
     * @param  \App\Models\Product  $product - Auto-loaded via route model binding
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        // Step 2: Check if user can delete products
        // Only managers can delete products (most restrictive permission)
        if (!Gate::allows('delete-products')) {
            abort(403, 'You do not have permission to delete products.');
        }
        // Store the product description for the success message before deletion
        $productDescription = $product->description;

        // Step 4a: Delete the product from database
        // The delete() method removes the record from the database
        $product->delete();

        // Alternative deletion methods:
        // Product::destroy($product->id);        // Delete by ID
        // Product::where('id', $product->id)->delete(); // Delete using query

        // Step 4b: Redirect to index with success message
        return redirect()->route('products.index')
                        ->with('success', 'Product "' . $productDescription . '" was deleted successfully!');
    }
}
