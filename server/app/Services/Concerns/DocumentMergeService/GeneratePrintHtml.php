<?php

namespace App\Services\Concerns\DocumentMergeService;

trait GeneratePrintHtml
{
    /**
     * Generate a print-ready HTML page from rendered content.
     * Users print to PDF via the browser's print dialog.
     */
    public function generatePrintHtml(string $content, string $documentName = '', string $companyName = ''): string
    {
        return view('documents.print', ['content' => $content, 'documentName' => $documentName, 'companyName' => $companyName])->render();
    }
}
