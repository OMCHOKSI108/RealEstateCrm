<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Buyer;
use App\Models\BuyerTransaction;
use App\Services\BuyerScoreService;
use Illuminate\Http\Request;
class BuyerTransactionController extends Controller
{
    /**
     * Store a new transaction for a buyer.
     */
    public function store(Request $request, Buyer $buyer)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $buyer);
        $data = $request->validate(['property_address' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'purchase_price' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_NUMERIC_MIN_0_d716793c'], 'close_date' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_DATE_4fb7e51e'], 'days_to_close' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'deal_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_EXISTS_DEALS_ID_c2d31301'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_1000_388e0f3e']]);
        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['buyer_id'] = $buyer->id;
        $transaction = BuyerTransaction::create($data);
        // Recalculate buyer score and stats
        BuyerScoreService::recalculate($buyer);
        AuditLog::log('buyer_transaction.created', $transaction);
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => __('Transaction added successfully.'), 'transaction' => $transaction, 'buyer_score' => $buyer->fresh()->buyer_score]);
        }
        return redirect()->route('buyers.show', $buyer)->with('success', __('Transaction added successfully.'));
    }
    /**
     * Delete a buyer transaction.
     */
    public function destroy(BuyerTransaction $transaction)
    {
        $buyer = $transaction->buyer;
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $buyer);
        AuditLog::log('buyer_transaction.deleted', $transaction);
        $transaction->delete();
        // Recalculate buyer score and stats
        BuyerScoreService::recalculate($buyer);
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => __('Transaction removed.'), 'buyer_score' => $buyer->fresh()->buyer_score]);
        }
        return redirect()->route('buyers.show', $buyer)->with('success', __('Transaction removed.'));
    }
}
