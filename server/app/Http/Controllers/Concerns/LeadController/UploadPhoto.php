<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait UploadPhoto
{
    public function uploadPhoto(\Illuminate\Http\Request $request, \App\Models\Lead $lead)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
        $request->validate(['photos' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_MAX_10_8308ff82'], 'photos.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:10240', 'captions' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'captions.*' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf']]);
        $uploaded = 0;
        foreach ($request->file('photos') as $i => $file) {
            $filename = uniqid('photo_') . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs("lead-photos/{$lead->id}", $filename, 'public');
            \App\Models\LeadPhoto::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $lead->id, 'uploaded_by' => auth()->id(), 'filename' => $filename, 'original_name' => $file->getClientOriginalName(), 'path' => $path, 'mime_type' => $file->getMimeType(), 'size' => $file->getSize(), 'caption' => $request->input("captions.{$i}")]);
            $uploaded++;
        }
        return redirect()->route('leads.show', $lead)->with('success', "{$uploaded} photo(s) uploaded.");
    }
}
