<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

trait RunOperation
{
    public function run(): void
    {
        [$startDate, $endDate] = $this->initialize();
        [$yearMonth, $year, $month, $monthStart, $monthEnd, $endDate, $i, $lead, $createdAt] = $this->redistributeRedistributeLeadsacrossmonthswithgrowthcurve($endDate ?? null);
        [$endDate] = $this->redistributeRedistributeDealsacrossmonths($endDate ?? null, $yearMonth ?? null, $year ?? null, $month ?? null, $monthStart ?? null, $monthEnd ?? null, $i ?? null, $createdAt ?? null);
        [$lead, $baseDate, $startDate, $endDate] = $this->redistributeRedistributeActivitiesacrossfulldaterange($startDate ?? null, $endDate ?? null, $lead ?? null);
        $this->redistributeRedistributeTasks($startDate ?? null, $endDate ?? null, $lead ?? null, $baseDate ?? null);
        $this->redistributeUpdatePropertiescreatedattomatchtheirleads();
    }
}
