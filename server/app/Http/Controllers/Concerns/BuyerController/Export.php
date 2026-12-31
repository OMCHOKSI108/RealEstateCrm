<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Export
{
    /**
     * Export buyers as CSV.
     */
    public function export(\Illuminate\Http\Request $request)
    {
        $this->authorize('export', \App\Models\Buyer::class);
        $query = \App\Models\Buyer::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%")->orWhere('company', 'like', "%{$search}%")->orWhere(\App\Support\Constants::ENUM_EMAIL, 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%");
            });
        }
        if ($request->filled('preferred_property_types')) {
            $types = $request->preferred_property_types;
            $query->where(function ($q) use ($types) {
                foreach ((array) $types as $type) {
                    $q->orWhereJsonContains('preferred_property_types', $type);
                }
            });
        }
        $buyers = $query->latest()->get();
        return response()->streamDownload(function () use ($buyers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [__('First Name'), __('Last Name'), __('Company'), __('Phone'), __('Email'), __('Max Purchase Price'), __('Preferred Property Types'), __('Preferred States'), __('Preferred Zip Codes')]);
            foreach ($buyers as $buyer) {
                fputcsv($handle, [$buyer->first_name, $buyer->last_name, $buyer->company, $buyer->phone, $buyer->email, $buyer->max_purchase_price, is_array($buyer->preferred_property_types) ? implode(', ', $buyer->preferred_property_types) : $buyer->preferred_property_types, is_array($buyer->preferred_states) ? implode(', ', $buyer->preferred_states) : $buyer->preferred_states, is_array($buyer->preferred_zip_codes) ? implode(', ', $buyer->preferred_zip_codes) : $buyer->preferred_zip_codes]);
            }
            fclose($handle);
        }, (\App\Services\BusinessModeService::isRealEstate() ? 'clients' : \App\Support\Constants::ENUM_BUYERS) . '-export-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
