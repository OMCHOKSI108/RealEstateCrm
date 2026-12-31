<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Index
{
    /**
     * Display a paginated list of buyers/clients with search and filters.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $this->authorize('viewAny', \App\Models\Buyer::class);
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
        $buyers = $query->latest()->paginate(\App\Support\Constants::QUERY_LIMITS['PAGINATE_25']);
        return view('buyers.index', compact(\App\Support\Constants::ENUM_BUYERS));
    }
}
