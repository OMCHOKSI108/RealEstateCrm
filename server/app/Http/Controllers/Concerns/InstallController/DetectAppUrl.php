<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait DetectAppUrl
{
    /**
     * Normalize the current request into the URL that should be stored as APP_URL.
     */
    private function detectAppUrl(\Illuminate\Http\Request $request): string
    {
        $baseUrl = rtrim((string) $request->getBaseUrl(), '/');
        if ($baseUrl !== '' && str_ends_with(strtolower($baseUrl), '/public')) {
            $baseUrl = substr($baseUrl, 0, -7);
        }
        return rtrim($request->getSchemeAndHttpHost() . $baseUrl, '/');
    }
}
