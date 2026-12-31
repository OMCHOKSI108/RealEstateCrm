<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Services\CustomFieldService;
use Illuminate\Database\Eloquent\Factories\Factory;
class LeadFactory extends Factory
{
    protected $model = Lead::class;
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-6 months', '-1 day');
        return ['first_name' => fake()->firstName(), 'last_name' => fake()->lastName(), 'phone' => fake()->phoneNumber(), \App\Support\Constants::ENUM_EMAIL => fake()->safeEmail(), 'lead_source' => fake()->randomElement([\App\Support\Constants::ENUM_COLD_CALL, \App\Support\Constants::ENUM_DIRECT_MAIL, \App\Support\Constants::ENUM_WEBSITE, \App\Support\Constants::ENUM_REFERRAL, \App\Support\Constants::ENUM_DRIVING_FOR_DOLLARS, \App\Support\Constants::ENUM_LIST_IMPORT, \App\Support\Constants::ENUM_OTHER]), \App\Support\Constants::ENUM_STATUS => fake()->randomElement(CustomFieldService::getValidSlugs('lead_status')), 'temperature' => fake()->randomElement([\App\Support\Constants::ENUM_HOT, \App\Support\Constants::ENUM_WARM, \App\Support\Constants::ENUM_COLD]), 'motivation_score' => fake()->numberBetween(0, 100), \App\Support\Constants::ENUM_DO_NOT_CONTACT => fake()->boolean(5), \App\Support\Constants::ENUM_NOTES => fake()->optional(0.7)->sentence(10), 'created_at' => $createdAt, 'updated_at' => fake()->dateTimeBetween($createdAt, 'now')];
    }
}
