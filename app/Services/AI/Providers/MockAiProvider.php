<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AiDocumentAnalyzerInterface;
use Illuminate\Support\Facades\Storage;

class MockAiProvider implements AiDocumentAnalyzerInterface
{
    public function analyze(string $filePath, string $mimeType): array
    {
        $filename = basename($filePath);
        $absolutePath = Storage::disk('local')->exists($filePath)
            ? Storage::disk('local')->path($filePath)
            : $filePath;

        $rawText = '';
        if (file_exists($absolutePath)) {
            $content = @file_get_contents($absolutePath) ?: '';
            // Extract readable ASCII/UTF-8 words and numbers from document stream
            preg_match_all('/[a-zA-Z0-9\$\,\.\/\:\-]{3,}/', $content, $matches);
            $rawText = implode(' ', array_slice($matches[0] ?? [], 0, 500));
        }

        $combinedText = strtolower($filename . ' ' . $rawText);

        // 1. Detect Currency (VES vs USD)
        $currency = 'USD';
        if (preg_match('/(bs\.?|bolivar|bolívares|ves)/i', $combinedText)) {
            $currency = 'VES';
        } elseif (preg_match('/(\$|usd|dolar|dólares)/i', $combinedText)) {
            $currency = 'USD';
        }

        // 2. Detect Movement Type (income vs expense)
        $type = 'expense';
        if (preg_match('/(factura de venta|cobro|ingreso|venta|cliente|recibo de pago|abono)/i', $combinedText)) {
            $type = 'income';
        }

        // 3. Extract Reference Number
        $reference = null;
        if (preg_match('/(fac|inv|ref|bill|factura|folio|nro|no\.?)\s*[:#-]?\s*([a-z0-9-]+)/i', $combinedText, $refMatches)) {
            $reference = strtoupper($refMatches[1] . '-' . $refMatches[2]);
        } else {
            $reference = 'REF-' . strtoupper(substr(md5($filename), 0, 6));
        }

        // 4. Extract Amount from text stream
        $amount = null;
        if (preg_match_all('/(?:bs\.?|\$)?\s*(\d{1,3}(?:[\.,]\d{3})*(?:[\.,]\d{2})?)/i', $rawText, $amountMatches)) {
            foreach ($amountMatches[1] as $numStr) {
                $cleanNum = $numStr;
                if (str_contains($cleanNum, ',') && str_contains($cleanNum, '.')) {
                    if (strrpos($cleanNum, ',') > strrpos($cleanNum, '.')) {
                        $cleanNum = str_replace('.', '', $cleanNum);
                        $cleanNum = str_replace(',', '.', $cleanNum);
                    } else {
                        $cleanNum = str_replace(',', '', $cleanNum);
                    }
                } elseif (str_contains($cleanNum, ',')) {
                    $cleanNum = str_replace(',', '.', $cleanNum);
                }
                $val = (float) $cleanNum;
                if ($val > 0 && $val < 100000000) {
                    $amount = $val;
                    break;
                }
            }
        }

        // If no text amount found, check filename numbers
        if ($amount === null) {
            if (preg_match('/(\d+[\.,]?\d*)/', $filename, $numMatch)) {
                $amount = (float) str_replace(',', '.', $numMatch[1]);
            }
        }

        // 5. Extract Party (Supplier/Customer)
        $party = null;
        if (preg_match('/(office depot|aws|amazon|santander|banesco|acme|starlight)/i', $combinedText, $partyMatch)) {
            $party = ucwords($partyMatch[1]);
        }

        return [
            'type' => $type,
            'amount' => $amount ?: 100.00,
            'currency' => $currency,
            'date' => now()->format('Y-m-d'),
            'party' => $party ?: ($type === 'income' ? 'Cliente Detectado' : 'Proveedor Detectado'),
            'reference' => $reference,
            'description' => 'Comprobante procesado (' . $filename . ')',
            'category' => $type === 'income' ? 'Venta de Productos' : 'Materiales y Suministros',
            'confidence' => 88.00,
            'raw_response' => ['provider' => 'mock_heuristic', 'extracted_from_text' => !empty($rawText)],
        ];
    }
}
