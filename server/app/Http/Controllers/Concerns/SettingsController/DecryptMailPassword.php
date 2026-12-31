<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait DecryptMailPassword
{
    /**
     * Decrypt an encrypted mail password, returning the original string if decryption fails.
     */
    private function decryptMailPassword(string $value): string
    {
        if (empty($value)) {
            return '';
        }
        try {
            return decrypt($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Value was stored before encryption was added — return as-is
            return $value;
        }
    }
}
