<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait SetupDealWithPropertyOperation
{
    private function setupDealWithProperty(array $propertyAttrs, array $dealAttrs = []): \App\Models\Deal
    {
        $lead = $this->createLead();
        $this->createProperty(array_merge(['lead_id' => $lead->id], $propertyAttrs));
        return $this->createDeal(array_merge(['lead_id' => $lead->id], $dealAttrs));
    }
}
