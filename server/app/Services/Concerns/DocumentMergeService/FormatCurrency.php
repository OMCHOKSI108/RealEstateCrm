<?php

namespace App\Services\Concerns\DocumentMergeService;

trait FormatCurrency
{
    /**
     * Format a monetary value using Fmt::currency().
     */
    protected function formatCurrency($value): string
    {
        if ($value === null || $value === '' || $value === 0) {
            return '';
        }
        return \Fmt::currency($value);
    }
}
