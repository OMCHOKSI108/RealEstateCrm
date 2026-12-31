<?php

namespace App\Http\Controllers\Concerns\ListController;

trait Preview
{
    /**
     * Preview CSV headers and first rows for column mapping.
     */
    public function preview(\Illuminate\Http\Request $request)
    {
        $request->validate(['file' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_FILE_MIMES_CSV_TXT_MAX_5120_65ee7e48']]);
        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        $headers = fgetcsv($handle);
        $rows = [];
        $count = 0;
        while (($row = fgetcsv($handle)) !== false && $count < 5) {
            $rows[] = $row;
            $count++;
        }
        fclose($handle);
        return response()->json(['headers' => $headers, 'rows' => $rows]);
    }
}
