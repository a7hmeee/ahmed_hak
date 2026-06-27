<?php

namespace Database\Factories;

use App\Enums\Category;
use App\Enums\ServiceStatus;
use App\Enums\VerificationStatus;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(Category::cases()),
            'location_lat' => fake()->latitude(),
            'location_lng' => fake()->longitude(),
            'contact_phone' => fake()->phoneNumber(),
            'availability_status' => ServiceStatus::Active,
            'verification_status' => VerificationStatus::Pending,
        ];
    }
}
