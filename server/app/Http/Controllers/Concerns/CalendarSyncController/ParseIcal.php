<?php

namespace App\Http\Controllers\Concerns\CalendarSyncController;

trait ParseIcal
{
    /**
     * Parse raw iCal content and extract VEVENT entries.
     * Returns an array of ['summary' => ..., 'dtstart' => ...].
     */
    protected function parseIcal(string $content): array
    {
        $events = [];
        // Unfold iCal line continuations (lines starting with space/tab are continuations)
        $content = preg_replace('/\r?\n[ \t]/', '', $content);
        // Split into lines
        $lines = preg_split('/\r?\n/', $content);
        $inEvent = false;
        $currentEvent = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === 'BEGIN:VEVENT') {
                $inEvent = true;
                $currentEvent = ['summary' => null, 'dtstart' => null];
                continue;
            }
            if ($line === 'END:VEVENT') {
                if ($inEvent && $currentEvent['dtstart']) {
                    $events[] = $currentEvent;
                }
                $inEvent = false;
                continue;
            }
            if (!$inEvent) {
                continue;
            }
            // Parse SUMMARY
            if (str_starts_with($line, 'SUMMARY:')) {
                $currentEvent['summary'] = substr($line, 8);
            }
            // Parse DTSTART (handle both date and datetime formats)
            if (str_starts_with($line, 'DTSTART')) {
                $value = $line;
                // Remove parameter prefix like DTSTART;VALUE=DATE: or DTSTART;TZID=...:
                if (($colonPos = strpos($value, ':')) !== false) {
                    $value = substr($value, $colonPos + 1);
                }
                // Parse the date value (YYYYMMDD or YYYYMMDDTHHmmss or YYYYMMDDTHHmmssZ)
                $value = trim($value);
                try {
                    if (strlen($value) === 8) {
                        // Date only: YYYYMMDD
                        $currentEvent['dtstart'] = \Carbon\Carbon::createFromFormat('Ymd', $value)->toDateString();
                    } elseif (strlen($value) >= 15) {
                        // DateTime: YYYYMMDDTHHmmss or YYYYMMDDTHHmmssZ
                        $clean = rtrim($value, 'Z');
                        $currentEvent['dtstart'] = \Carbon\Carbon::createFromFormat('Ymd\THis', $clean)->toDateString();
                    }
                } catch (\Throwable $e) {
                    // Skip events with unparseable dates
                    $currentEvent['dtstart'] = null;
                }
            }
        }
        return $events;
    }
}
