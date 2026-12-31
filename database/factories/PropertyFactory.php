<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;
class PropertyFactory extends Factory
{
    protected $model = Property::class;
    public function definition(): array
    {
        $estimatedValue = fake()->numberBetween(80000, 500000);
        $repairEstimate = fake()->numberBetween(5000, 80000);
        $arv = $estimatedValue + $repairEstimate + fake()->numberBetween(10000, 100000);
        $askingPrice = fake()->numberBetween(intval($estimatedValue * 0.6), $estimatedValue);
        $ourOffer = fake()->numberBetween(intval($askingPrice * 0.7), $askingPrice);
        $allDistressMarkers = [\App\Support\Constants::ENUM_TAX_DELINQUENT, \App\Support\Constants::ENUM_CODE_VIOLATION, \App\Support\Constants::ENUM_ABSENTEE_OWNER, \App\Support\Constants::ENUM_PROBATE, \App\Support\Constants::ENUM_PRE_FORECLOSURE, \App\Support\Constants::ENUM_DIVORCE, \App\Support\Constants::ENUM_OUT_OF_STATE_OWNER, \App\Support\Constants::ENUM_UTILITY_SHUTOFF, \App\Support\Constants::ENUM_FIRE_DAMAGE, \App\Support\Constants::ENUM_VACANT];
        $distressCount = fake()->numberBetween(0, 3);
        $distressMarkers = $distressCount > 0 ? fake()->randomElements($allDistressMarkers, $distressCount) : [];
        return ['address' => fake()->streetAddress(), 'city' => fake()->city(), 'state' => fake()->stateAbbr(), 'zip_code' => fake()->postcode(), 'property_type' => fake()->randomElement([\App\Support\Constants::ENUM_SINGLE_FAMILY, \App\Support\Constants::ENUM_MULTI_FAMILY, \App\Support\Constants::ENUM_COMMERCIAL, \App\Support\Constants::ENUM_LAND, \App\Support\Constants::ENUM_OTHER]), 'bedrooms' => fake()->numberBetween(1, 6), 'bathrooms' => fake()->numberBetween(1, 4), 'square_footage' => fake()->numberBetween(800, 4000), 'year_built' => fake()->numberBetween(1950, 2023), 'lot_size' => fake()->randomFloat(2, 0.1, 5.0), \App\Support\Constants::ENUM_CONDITION => fake()->randomElement([\App\Support\Constants::ENUM_EXCELLENT, \App\Support\Constants::ENUM_GOOD, \App\Support\Constants::ENUM_FAIR, \App\Support\Constants::ENUM_POOR, \App\Support\Constants::ENUM_DISTRESSED]), 'distress_markers' => $distressMarkers, 'estimated_value' => $estimatedValue, 'repair_estimate' => $repairEstimate, \App\Support\Constants::ENUM_AFTER_REPAIR_VALUE => $arv, 'asking_price' => $askingPrice, \App\Support\Constants::ENUM_OUR_OFFER => $ourOffer, \App\Support\Constants::ENUM_NOTES => fake()->optional(0.5)->sentence(8)];
    }
}
