<?php

namespace App\Services\AI\Contracts;

interface AiDocumentAnalyzerInterface
{
    /**
     * Analyze a document file and return structured financial metadata.
     *
     * @param string $filePath Absolute or relative storage path to file
     * @param string $mimeType File MIME type
     * @return array
     */
    public function analyze(string $filePath, string $mimeType): array;
}
