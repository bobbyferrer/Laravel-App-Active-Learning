<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Product Model
 * This model represents the products table in the database
 * Eloquent ORM automatically maps this model to the 'products' table
 */
class Product extends Model
{
    use HasFactory;

    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * The table associated with the model.
     * Laravel automatically assumes 'products' based on class name
     * but it's good practice to be explicit
     *
     * @var string
     */
    protected $table = 'products';

     /**
     * The primary key for the model
     * 
     * Laravel assumes the primary key is 'id' by default
     * We specify it explicitly for documentation purposes
     * 
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     * These fields can be filled using create() or fill() methods
     * This protects against mass assignment vulnerabilities
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'description',  // Product description
        'size',         // Product size  
        'price',        // Product price
    ];

    /**
     * The attributes that should be cast to native types.
     * This ensures data types are correct when retrieved from database
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',      // Ensure ID is always an integer
        'price' => 'float', 
        'description' => 'string', // Ensure description is always a string
        'size' => 'string',     // Ensure size is always a string          // Ensure price is always a float
        'created_at' => 'datetime',   // Ensure timestamps are Carbon instances
        'updated_at' => 'datetime',
    ];

    /**
     * Get the route key for the model
     * 
     * This defines which field to use when the model is used in route model binding
     * By default, it uses the primary key (id)
     * 
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'id';
    }

    // You can add custom methods here for business logic
    // For example:

    /**
     * Get the formatted price with currency symbol
     * 
     * @return string
     */
    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Scope to filter products by price range
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param float $min
     * @param float $max
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    /**
     * Scope to search products by description
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $term
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $term)
    {
        return $query->where('description', 'like', '%' . $term . '%');
    }
}
