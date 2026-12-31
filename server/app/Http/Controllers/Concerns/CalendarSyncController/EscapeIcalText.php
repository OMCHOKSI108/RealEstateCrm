<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait EscapeIcalText
{
    /**
     * Escape text for iCal format (RFC 5545).
     */
    protected function escapeIcalText(string $text): string
    {
        $text = str_replace('\\', '\\\\', $text);
        $text = str_replace(';', '\;', $text);
        $text = str_replace(',', '\,', $text);
        $text = str_replace("\n", '\n', $text);
        return $text;
    }
}
