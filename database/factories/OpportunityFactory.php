<?php

namespace Database\Factories;

use App\Enums\OpportunityStatus;
use App\Enums\OpportunityType;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OpportunityFactory extends Factory
{
    protected $model = Opportunity::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'type' => fake()->randomElement(OpportunityType::cases()),
            'location_text' => fake()->address(),
            'location_lat' => fake()->latitude(),
            'location_lng' => fake()->longitude(),
            'requirements' => fake()->paragraph(),
            'expiry_date' => fake()->dateTimeBetween('+1 month', '+6 months'),
            'status' => OpportunityStatus::Active,
        ];
    }
}
