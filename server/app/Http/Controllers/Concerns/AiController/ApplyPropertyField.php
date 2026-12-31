<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ApplyPropertyField
{
    // ── AI Apply Actions ──────────────────────
    /**
     * POST /ai/apply-property-field
     * Update a property field from AI suggestion.
     */
    public function applyPropertyField(\Illuminate\Http\Request $request)
    {
        $request->validate(['property_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'field' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN_NOTES_AFTER_REPAIR_VALUE_OUR_OFFER_LIST_PRICE_169012a1'], 'value' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'append' => 'boolean']);
        $property = \App\Models\Property::findOrFail($request->property_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $property);
        $field = $request->field;
        $value = $request->value;
        if ($request->boolean('append') && $field === \App\Support\Constants::ENUM_NOTES) {
            $existing = $property->notes ?? '';
            $value = $existing ? $existing . "\n\n--- " . __('AI Generated') . " ---\n" . $value : $value;
        }
        if (in_array($field, [\App\Support\Constants::ENUM_AFTER_REPAIR_VALUE, \App\Support\Constants::ENUM_OUR_OFFER, \App\Support\Constants::ENUM_LIST_PRICE])) {
            $value = (float) preg_replace('/[^0-9.]/', '', $value);
        }
        $property->update([$field => $value]);
        return response()->json(['success' => true, 'message' => __('Property updated successfully.')]);
    }
}
