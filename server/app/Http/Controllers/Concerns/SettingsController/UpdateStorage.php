<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateStorage
{
    public function updateStorage(\Illuminate\Http\Request $request)
    {
        $request->validate(['storage_disk' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_LOCAL_S3_6136c558'], 's3_key' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 's3_secret' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 's3_region' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 's3_bucket' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 's3_url' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_URL_MAX_500_d9883a3a']]);
        $tenant = auth()->user()->tenant;
        $options = $tenant->custom_options ?? [];
        if ($request->storage_disk === \App\Support\Constants::ENUM_S3) {
            $options['s3_key'] = $request->s3_key;
            // Only update secret if a new one was provided
            if ($request->filled('s3_secret')) {
                $options['s3_secret'] = encrypt($request->s3_secret);
            }
            $options['s3_region'] = $request->s3_region ?? 'us-east-1';
            $options['s3_bucket'] = $request->s3_bucket;
            $options['s3_url'] = $request->s3_url;
        }
        $tenant->update(['storage_disk' => $request->storage_disk, 'custom_options' => $options]);
        \App\Models\AuditLog::log('settings.storage_updated', $tenant, ['disk' => $request->storage_disk]);
        return redirect()->route('settings.index', ['tab' => 'storage'])->with('success', __('Storage settings updated.'));
    }
}
