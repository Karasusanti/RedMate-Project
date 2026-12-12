<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'username' => fake()->unique()->lexify('usr????'),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password123'),
            'role' => 'murid',
            'grade_class' => fake()->randomElement(['PPLG X-1', 'PPLG XI-1', 'TJKT XI-2', 'DKV X-1', 'PMN X-1']),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function pelatih(): static
    {
        return $this->state(fn () => [
            'role' => 'pelatih',
            'grade_class' => 'Pembina PMR',
        ]);
    }

    public function guestRole(): static
    {
        return $this->state(fn () => [
            'role' => 'guest',
            'grade_class' => null,
        ]);
    }
}
