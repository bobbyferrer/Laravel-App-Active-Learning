<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
           // Step 1: Add boolean columns for different user roles
            // These columns determine what actions users can perform
            
            // is_manager: Can manage products (create, edit, delete)
            // Default: false (regular users cannot manage products)
            $table->boolean('is_manager')->default(false);
            
            // is_visitor: Basic access level (can only view products)
            // Default: true (new users are visitors by default)
            $table->boolean('is_visitor')->default(true);
            
            // Optional: Add more roles as needed
            // $table->boolean('is_admin')->default(false);
            // $table->boolean('is_moderator')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
             // Remove the role columns if rolling back
             $table->dropColumn(['is_manager', 'is_visitor']);
        });
    }
};
