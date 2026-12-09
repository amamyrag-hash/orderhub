<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function before(Customer $customer , string $ability): ?bool
    {
        return $customer->isAdmin() ? true : null;

    }
    
    public function viewAny(Customer $customer): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Customer $customer, Product $product): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Customer $customer): bool
    {
        if($customer->isAdmin()){
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Customer $customer, Product $product): bool
    {
       if($customer->isAdmin()){
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Customer $customer, Product $product): bool
    {
        if($customer->isAdmin()){
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Customer $customer, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Customer $customer ,  Product $product): bool
    {
        return false;
    }
}
