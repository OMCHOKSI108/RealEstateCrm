<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedRealEstateOperation
{
    private function seedRealEstate($tenantId, $faker, $isRealEstate, $agentIds, $allLeads, $lead, $property, $deal)
    {
        // ── Real Estate: Showings, Open Houses, Checklists, Offers ──
        if ($isRealEstate) {
            // ── Showings (30 showings spread across recent weeks) ──
            $showingDeals = \App\Models\Deal::withoutGlobalScopes()->where('tenant_id', $tenantId)->take(\App\Support\Constants::QUERY_LIMITS['TAKE_30'])->get();
            $showingTimes = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];
            $showingFeedback = ['Buyers loved the kitchen and open floor plan.', 'Concerned about the roof age, may request inspection.', 'Great first impression, scheduling second showing.', 'Price seems high for the neighborhood.', 'Buyers are very interested, discussing with their lender.', 'Nice curb appeal but interior needs updating.', 'Perfect size for the family, very enthusiastic.', 'Location is ideal but want to compare with other listings.'];
            foreach ($showingDeals as $idx => $deal) {
                $lead = \App\Models\Lead::withoutGlobalScopes()->find($deal->lead_id);
                if (!$lead) {
                    continue;
                }
                $property = \App\Models\Property::withoutGlobalScopes()->where('lead_id', $lead->id)->first();
                if (!$property) {
                    continue;
                }
                $showingDate = \Carbon\Carbon::now()->subWeeks(3)->addDays($idx);
                $isPast = $showingDate->isPast();
                \App\Models\Showing::create(['tenant_id' => $tenantId, 'property_id' => $property->id, 'lead_id' => $lead->id, 'agent_id' => $deal->agent_id, 'deal_id' => $deal->id, 'showing_date' => $showingDate->toDateString(), 'showing_time' => $faker->randomElement($showingTimes), 'duration_minutes' => $faker->randomElement([30, 60]), \App\Support\Constants::ENUM_STATUS => $isPast ? $faker->randomElement([\App\Support\Constants::ENUM_COMPLETED, \App\Support\Constants::ENUM_COMPLETED, \App\Support\Constants::ENUM_COMPLETED, \App\Support\Constants::ENUM_NO_SHOW]) : \App\Support\Constants::ENUM_SCHEDULED, 'feedback' => $isPast ? $faker->randomElement($showingFeedback) : null, 'outcome' => $isPast ? $faker->randomElement([\App\Support\Constants::ENUM_INTERESTED, \App\Support\Constants::ENUM_NOT_INTERESTED, \App\Support\Constants::ENUM_MADE_OFFER, \App\Support\Constants::ENUM_NEEDS_SECOND_SHOWING]) : null]);
            }
            // ── Open Houses (8 open houses with attendees) ──
            $openHouseLeads = array_slice($allLeads, 50, 40);
            $openHouseCount = min(8, count($openHouseLeads));
            for ($oh = 0; $oh < $openHouseCount; $oh++) {
                $ohLead = $openHouseLeads[$oh * 5];
                // spread across the slice
                $ohProperty = \App\Models\Property::withoutGlobalScopes()->where('lead_id', $ohLead->id)->first();
                if (!$ohProperty) {
                    continue;
                }
                $eventDate = \Carbon\Carbon::now()->subWeeks(2)->addDays($oh * 4);
                // spread from -2 weeks to +2 weeks
                $isPast = $eventDate->isPast();
                $startTime = $faker->randomElement(['10:00', '13:00']);
                $endHour = (int) substr($startTime, 0, 2) + 2;
                $endTime = str_pad($endHour, 2, '0', STR_PAD_LEFT) . ':00';
                $openHouse = \App\Models\OpenHouse::create(['tenant_id' => $tenantId, 'property_id' => $ohProperty->id, 'agent_id' => $faker->randomElement($agentIds), 'event_date' => $eventDate->toDateString(), 'start_time' => $startTime, 'end_time' => $endTime, \App\Support\Constants::ENUM_STATUS => $isPast ? \App\Support\Constants::ENUM_COMPLETED : \App\Support\Constants::ENUM_SCHEDULED, 'description' => $faker->sentence(), 'attendee_count' => 0]);
                // Create 3-8 attendees per open house
                $attendeeCount = rand(3, 8);
                $createdAttendees = 0;
                for ($a = 0; $a < $attendeeCount; $a++) {
                    $isInterested = $faker->boolean(40);
                    $attendee = \App\Models\OpenHouseAttendee::create(['tenant_id' => $tenantId, 'open_house_id' => $openHouse->id, 'first_name' => $faker->firstName, 'last_name' => $faker->lastName, \App\Support\Constants::ENUM_EMAIL => $faker->unique()->safeEmail, 'phone' => $faker->phoneNumber, \App\Support\Constants::ENUM_INTERESTED => $isInterested, \App\Support\Constants::ENUM_NOTES => $faker->optional(0.5)->sentence()]);
                    $createdAttendees++;
                    // ~40% of attendees auto-create a lead (open house lead capture)
                    if ($faker->boolean(40)) {
                        $ohNotes = ['Attended open house, very interested in the property. Wants to schedule a private showing.', 'Walk-in from open house. Currently renting, lease ends in 2 months. Pre-approved buyer.', 'Visited open house with partner. Liked the kitchen and yard. Asking about comparable sales.', 'Open house attendee — first-time buyer, has many questions about the buying process.', 'Came to open house, interested but wants to see similar homes in the area before deciding.', 'Serious buyer from open house. Already pre-approved, looking to move quickly.'];
                        $capturedLead = \App\Models\Lead::create(['tenant_id' => $tenantId, 'agent_id' => $openHouse->agent_id, 'first_name' => $attendee->first_name, 'last_name' => $attendee->last_name, \App\Support\Constants::ENUM_EMAIL => $attendee->email, 'phone' => $attendee->phone, 'lead_source' => \App\Support\Constants::ENUM_OPEN_HOUSE, 'temperature' => $faker->randomElement([\App\Support\Constants::ENUM_WARM, \App\Support\Constants::ENUM_WARM, \App\Support\Constants::ENUM_HOT]), \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_NEW, \App\Support\Constants::ENUM_NOTES => $faker->randomElement($ohNotes)]);
                        $attendee->update(['lead_id' => $capturedLead->id]);
                    }
                }
                $openHouse->update(['attendee_count' => $createdAttendees]);
            }
            // ── Transaction Checklists (for deals in under_contract+ stages) ──
            $checklistStages = [\App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_INSPECTION, \App\Support\Constants::ENUM_APPRAISAL, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED_WON];
            $checklistDeals = \App\Models\Deal::withoutGlobalScopes()->where('tenant_id', $tenantId)->whereIn('stage', $checklistStages)->get();
            foreach ($checklistDeals as $deal) {
                $baseDate = $deal->contract_date ? \Carbon\Carbon::parse($deal->contract_date) : \Carbon\Carbon::parse($deal->created_at);
                foreach (\App\Models\TransactionChecklist::DEFAULT_ITEMS as $item) {
                    $deadline = $baseDate->copy()->addDays($item[\App\Support\Constants::ENUM_SORT_ORDER] * 5);
                    $status = \App\Support\Constants::ENUM_PENDING;
                    $completedAt = null;
                    // Later stages have more completed items
                    if (in_array($deal->stage, [\App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED_WON])) {
                        // closing/closed_won: first 6 items completed, rest pending or in_progress
                        if ($item[\App\Support\Constants::ENUM_SORT_ORDER] <= 6) {
                            $status = \App\Support\Constants::ENUM_COMPLETED;
                            $completedAt = $baseDate->copy()->addDays($item[\App\Support\Constants::ENUM_SORT_ORDER] * 4);
                        } elseif ($item[\App\Support\Constants::ENUM_SORT_ORDER] <= 8) {
                            $status = $faker->randomElement([\App\Support\Constants::ENUM_IN_PROGRESS, \App\Support\Constants::ENUM_COMPLETED]);
                            if ($status === \App\Support\Constants::ENUM_COMPLETED) {
                                $completedAt = $baseDate->copy()->addDays($item[\App\Support\Constants::ENUM_SORT_ORDER] * 4);
                            }
                        }
                    } elseif (in_array($deal->stage, [\App\Support\Constants::ENUM_INSPECTION, \App\Support\Constants::ENUM_APPRAISAL])) {
                        // inspection/appraisal: first 2-3 items in_progress or completed
                        if ($item[\App\Support\Constants::ENUM_SORT_ORDER] <= 2) {
                            $status = $faker->randomElement([\App\Support\Constants::ENUM_IN_PROGRESS, \App\Support\Constants::ENUM_COMPLETED]);
                            if ($status === \App\Support\Constants::ENUM_COMPLETED) {
                                $completedAt = $baseDate->copy()->addDays($item[\App\Support\Constants::ENUM_SORT_ORDER] * 4);
                            }
                        } elseif ($item[\App\Support\Constants::ENUM_SORT_ORDER] === 3) {
                            $status = $faker->randomElement([\App\Support\Constants::ENUM_PENDING, \App\Support\Constants::ENUM_IN_PROGRESS]);
                        }
                    }
                    // under_contract: all stay pending (default)
                    \App\Models\TransactionChecklist::create(['tenant_id' => $tenantId, 'deal_id' => $deal->id, \App\Support\Constants::ENUM_ITEM_KEY => $item[\App\Support\Constants::ENUM_ITEM_KEY], \App\Support\Constants::ENUM_LABEL => $item[\App\Support\Constants::ENUM_LABEL], \App\Support\Constants::ENUM_SORT_ORDER => $item[\App\Support\Constants::ENUM_SORT_ORDER], \App\Support\Constants::ENUM_STATUS => $status, 'deadline' => $deadline->toDateString(), 'completed_at' => $completedAt]);
                }
            }
            // ── Offers (for deals in offer_received or active_listing stages) ──
            $offerDeals = \App\Models\Deal::withoutGlobalScopes()->where('tenant_id', $tenantId)->whereIn('stage', [\App\Support\Constants::ENUM_OFFER_RECEIVED, \App\Support\Constants::ENUM_ACTIVE_LISTING])->get();
            $allContingencies = [\App\Support\Constants::ENUM_INSPECTION, \App\Support\Constants::ENUM_APPRAISAL, \App\Support\Constants::ENUM_FINANCING, 'sale_of_home'];
            foreach ($offerDeals as $deal) {
                $offerCount = rand(2, 4);
                $hasAccepted = false;
                for ($o = 0; $o < $offerCount; $o++) {
                    $basePrice = $deal->contract_price ?: $faker->numberBetween(200000, 600000);
                    $offerPrice = round($basePrice * $faker->randomFloat(2, 0.9, 1.05), 2);
                    // Determine status: one accepted for offer_received deals, rest mixed
                    if ($deal->stage === \App\Support\Constants::ENUM_OFFER_RECEIVED && !$hasAccepted && $o === $offerCount - 1) {
                        // Last offer is accepted if none accepted yet
                        $offerStatus = \App\Support\Constants::ENUM_ACCEPTED;
                        $hasAccepted = true;
                    } elseif ($deal->stage === \App\Support\Constants::ENUM_OFFER_RECEIVED && !$hasAccepted && $faker->boolean(30)) {
                        $offerStatus = \App\Support\Constants::ENUM_ACCEPTED;
                        $hasAccepted = true;
                    } else {
                        $offerStatus = $faker->randomElement([\App\Support\Constants::ENUM_PENDING, \App\Support\Constants::ENUM_PENDING, \App\Support\Constants::ENUM_COUNTERED, \App\Support\Constants::ENUM_REJECTED]);
                    }
                    // Random subset of contingencies
                    $numContingencies = rand(1, 3);
                    $contingencies = $faker->randomElements($allContingencies, $numContingencies);
                    $hasBuyerAgent = $faker->boolean(70);
                    \App\Models\DealOffer::create(['tenant_id' => $tenantId, 'deal_id' => $deal->id, 'buyer_name' => $faker->name, 'buyer_agent_name' => $hasBuyerAgent ? $faker->name : null, 'buyer_agent_phone' => $hasBuyerAgent ? $faker->phoneNumber : null, 'buyer_agent_email' => $hasBuyerAgent ? $faker->safeEmail : null, 'offer_price' => $offerPrice, 'earnest_money' => $faker->numberBetween(1000, 10000), 'financing_type' => $faker->randomElement([\App\Support\Constants::ENUM_CASH, \App\Support\Constants::ENUM_CONVENTIONAL, \App\Support\Constants::ENUM_FHA, \App\Support\Constants::ENUM_VA]), 'contingencies' => $contingencies, 'expiration_date' => \Carbon\Carbon::parse($deal->created_at)->addDays(rand(3, 7)), \App\Support\Constants::ENUM_STATUS => $offerStatus]);
                }
            }
        }
        return [$tenantId ?? null];
    }
}
