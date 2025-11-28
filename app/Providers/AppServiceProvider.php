<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\User;

/**
 * AppServiceProvider - Application-wide services and authorization gates
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     * Define gates for product operations here so they're always registered.
     */
    public function boot()
    {
        // Step 2: Define authorization gates for different user roles
        
        /**
         * Manager Gate - Allows full product management
         * Managers can: create, edit, update, delete products
         */
        Gate::define('manage-products', function (User $user) {
            // Return true if user has manager role
            return $user->is_manager === true;
        });

        /**
         * Write Products Gate - Allows creating and editing products
         * This is a more granular permission than full management
         */
        Gate::define('write-products', function (User $user) {
            // Managers can write, and we could add other roles here
            return $user->is_manager === true;
        });

        /**
         * View Products Gate - Allows viewing products
         * Both managers and visitors can view products
         */
        Gate::define('view-products', function (User $user) {
            // Both managers and visitors can view products
            return $user->is_manager === true || $user->is_visitor === true;
        });

        /**
         * Delete Products Gate - Allows deleting products
         * Only managers can delete products (most restrictive)
         */
        Gate::define('delete-products', function (User $user) {
            // Only managers can delete products
            return $user->is_manager === true;
        });

        // Optional: More complex gates with additional logic
        Gate::define('edit-own-profile', function (User $user, $profileUserId) {
            // Users can only edit their own profiles
            return $user->id === $profileUserId;
        });
    }
}
