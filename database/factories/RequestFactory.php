<?php

namespace Database\Factories;

use App\Enums\Category;
use App\Enums\RequestStatus;
use App\Enums\UrgencyLevel;
use App\Models\Request;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequestFactory extends Factory
{
    protected $model = Request::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(Category::cases()),
            'urgency_level' => fake()->randomElement(UrgencyLevel::cases()),
            'location_lat' => fake()->latitude(),
            'location_lng' => fake()->longitude(),
            'status' => RequestStatus::Open,
            'contact_phone' => fake()->phoneNumber(),
        ];
    }
}
