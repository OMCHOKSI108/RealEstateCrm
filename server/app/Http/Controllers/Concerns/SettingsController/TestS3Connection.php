<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait TestS3Connection
{
    /**
     * Test S3 connection with the provided or saved credentials.
     */
    public function testS3Connection(\Illuminate\Http\Request $request)
    {
        $request->validate(['s3_key' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 's3_region' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 's3_bucket' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 's3_secret' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 's3_url' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        // Check if the S3 driver package is installed
        if (!class_exists(\Aws\S3\S3Client::class)) {
            return response()->json(['success' => false, 'message' => __('The S3 storage driver is missing from this deployment. Run composer install to install the packaged dependencies, then try again.')], 422);
        }
        $tenant = auth()->user()->tenant;
        $options = $tenant->custom_options ?? [];
        // Use provided secret, or fall back to saved encrypted secret
        $secret = $request->s3_secret;
        if (empty($secret) && !empty($options['s3_secret'])) {
            try {
                $secret = decrypt($options['s3_secret']);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => __('Saved secret could not be decrypted. Please re-enter your Secret Access Key.')], 422);
            }
        }
        if (empty($secret)) {
            return response()->json(['success' => false, 'message' => __('Secret Access Key is required to test the connection.')], 422);
        }
        try {
            $config = ['driver' => \App\Support\Constants::ENUM_S3, 'key' => $request->s3_key, 'secret' => $secret, 'region' => $request->s3_region, 'bucket' => $request->s3_bucket, 'throw' => true];
            if ($request->filled('s3_url')) {
                $config['endpoint'] = $request->s3_url;
                $config['use_path_style_endpoint'] = true;
            }
            // Build a temporary S3 disk and attempt to write/read/delete a test file
            $disk = \Illuminate\Support\Facades\Storage::build($config);
            $testFile = '.rrrgroupcrm-connection-test-' . uniqid();
            $disk->put($testFile, 'ok');
            $content = $disk->get($testFile);
            $disk->delete($testFile);
            if ($content !== 'ok') {
                return response()->json(['success' => false, 'message' => __('Connected but read/write verification failed.')], 422);
            }
            return response()->json(['success' => true, 'message' => __('Connection successful! Bucket is accessible and writable.')]);
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            // Provide friendlier messages for common errors
            if (str_contains($msg, 'InvalidAccessKeyId') || str_contains($msg, 'SignatureDoesNotMatch')) {
                $msg = __('Invalid credentials. Check your Access Key and Secret.');
            } elseif (str_contains($msg, 'NoSuchBucket')) {
                $msg = __('Bucket does not exist. Check the bucket name and region.');
            } elseif (str_contains($msg, 'AccessDenied')) {
                $msg = __('Access denied. The credentials lack permission for this bucket.');
            } elseif (str_contains($msg, 'Could not resolve host') || str_contains($msg, 'cURL error')) {
                $msg = __('Could not reach the S3 endpoint. Check the URL and your network.');
            }
            return response()->json(['success' => false, 'message' => $msg], 422);
        }
    }
}
