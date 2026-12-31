<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

trait RandomDateInRangeOperation
{
    private function randomDateInRange(\Carbon\Carbon $start, \Carbon\Carbon $end): \Carbon\Carbon
    {
        $min = $start->timestamp;
        $max = $end->timestamp;
        if ($max <= $min) {
            return $start->copy();
        }
        return \Carbon\Carbon::createFromTimestamp(rand($min, $max));
    }
}
