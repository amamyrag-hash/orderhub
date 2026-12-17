<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
<<<<<<< HEAD
=======
            'password' => static::$password ??= Hash::make('password'),
>>>>>>> database
        ];
    }

    public function whitoutContact()
    {
        return $this->state(fn () => [
            'phone' => null,
            'address' => null,
        ]);
    }
}
