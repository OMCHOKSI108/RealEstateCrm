<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait DetectInstallContext
{
    /**
     * Detect whether the installer is being accessed from a root install,
     * subdirectory install, or a direct /public URL that should not be saved.
     */
    private function detectInstallContext(\Illuminate\Http\Request $request): array
    {
        $rawBaseUrl = rtrim((string) $request->getBaseUrl(), '/');
        $servedFromPublic = $rawBaseUrl !== '' && str_ends_with(strtolower($rawBaseUrl), '/public');
        $normalizedBaseUrl = $servedFromPublic ? substr($rawBaseUrl, 0, -7) : $rawBaseUrl;
        $displayBasePath = $normalizedBaseUrl === '' ? '/' : $normalizedBaseUrl;
        return ['detected_app_url' => $this->detectAppUrl($request), 'display_base_path' => $displayBasePath, 'raw_base_url' => $rawBaseUrl === '' ? '/' : $rawBaseUrl, 'is_subdirectory' => $normalizedBaseUrl !== '', 'served_from_public' => $servedFromPublic];
    }
}
