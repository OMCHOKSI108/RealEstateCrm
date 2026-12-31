<?php

namespace App\Services\Concerns\AiService;

trait SuggestCsvMapping
{
    public function suggestCsvMapping(array $headers, array $sampleRows): array
    {
        return $this->insights()->suggestCsvMapping($headers, $sampleRows);
    }
}
