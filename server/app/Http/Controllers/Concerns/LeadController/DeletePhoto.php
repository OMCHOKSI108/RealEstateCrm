<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait DeletePhoto
{
    public function deletePhoto(\App\Models\Lead $lead, \App\Models\LeadPhoto $photo)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
        if ($photo->lead_id !== $lead->id || $photo->tenant_id !== auth()->user()->tenant_id) {
            abort(404);
        }
        \Illuminate\Support\Facades\Storage::disk('public')->delete($photo->path);
        if ($photo->thumbnail_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($photo->thumbnail_path);
        }
        $photo->delete();
        return redirect()->route('leads.show', $lead)->with('success', 'Photo deleted.');
    }
}
