<?php

namespace Database\Factories;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;
class ActivityFactory extends Factory
{
    protected $model = Activity::class;
    public function definition(): array
    {
        $loggedAt = fake()->dateTimeBetween('-6 months', 'now');
        return [\App\Support\Constants::ENUM_TYPE => fake()->randomElement([\App\Support\Constants::ENUM_CALL, \App\Support\Constants::ENUM_SMS, \App\Support\Constants::ENUM_EMAIL, \App\Support\Constants::ENUM_NOTE, \App\Support\Constants::ENUM_MEETING]), 'subject' => fake()->sentence(4), 'body' => fake()->paragraph(2), 'logged_at' => $loggedAt, 'created_at' => $loggedAt, 'updated_at' => $loggedAt];
    }
}
