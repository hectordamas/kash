<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AiDocumentAnalyzerInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class QwenProvider implements AiDocumentAnalyzerInterface
{
    protected string $apiKey;
    protected string $model;
    protected string $endpoint;

    public function __construct()
    {
        $this->apiKey = config('services.ai.api_key', env('AI_API_KEY', ''));
        $this->model = config('services.ai.model', env('AI_MODEL', 'google/gemini-2.5-flash'));
        $this->endpoint = config('services.ai.endpoint', env('AI_ENDPOINT', 'https://openrouter.ai/api/v1/chat/completions'));
    }

    public function analyze(string $filePath, string $mimeType): array
    {
        if (empty($this->apiKey)) {
            return (new MockAiProvider())->analyze($filePath, $mimeType);
        }

        try {
            $absolutePath = Storage::disk('local')->exists($filePath)
                ? Storage::disk('local')->path($filePath)
                : $filePath;

            if (!file_exists($absolutePath)) {
                return (new MockAiProvider())->analyze($filePath, $mimeType);
            }

            $prompt = <<<PROMPT
Eres un asistente experto en extracción de datos financieros de comprobantes, capturas de Pago Móvil, recibos y facturas de Venezuela e internacionales.
Analiza detenidamente el comprobante provisto y extrae los datos exactos en el siguiente formato estricto JSON:
{
    "type": "income|expense",
    "amount": 0.00,
    "currency": "USD|VES",
    "date": "YYYY-MM-DD",
    "party": "Nombre del emisor, beneficiario o banco",
    "reference": "Número de referencia o folio",
    "description": "Breve descripción del pago o transferencia",
    "category": "Categoría sugerida",
    "confidence": 95.0
}
Reglas estrictas de extracción:
1. Para comprobantes en Bolívares (ej. "Bs.", "Monto (Bs.): 88.350,00", "Tpago", "Pago Móvil"), el campo currency DEBE ser "VES" y el monto DEBE ser un número decimal flotante (ej. 88350.00).
2. Si el comprobante muestra una fecha como "11/05/2026", conviértela al formato YYYY-MM-DD "2026-05-11".
3. Extrae el número de referencia exacto (ej. "38941480").
4. Responde UNICAMENTE el JSON sin envoltorios markdown adicionales.
PROMPT;

            $userContent = [['type' => 'text', 'text' => $prompt]];

            $isImage = str_starts_with(strtolower($mimeType), 'image/');

            if ($isImage) {
                $fileData = base64_encode(file_get_contents($absolutePath));
                $dataUrl = "data:{$mimeType};base64,{$fileData}";
                $userContent[] = ['type' => 'image_url', 'image_url' => ['url' => $dataUrl]];
            } else {
                $fileContent = @file_get_contents($absolutePath) ?: '';
                preg_match_all('/[a-zA-Z0-9\$\,\.\/\:\-]{3,}/', $fileContent, $matches);
                $extractedText = implode(' ', array_slice($matches[0] ?? [], 0, 800));
                $userContent[] = ['type' => 'text', 'text' => "Texto extraído: " . $extractedText];
            }

            $headers = [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'HTTP-Referer' => 'http://localhost:8000',
                'X-Title' => 'Financer App',
            ];

            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->post($this->endpoint, [
                    'model' => $this->model,
                    'max_tokens' => 600,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $userContent,
                        ],
                    ],
                    'temperature' => 0.1,
                ]);

            Log::info('OpenRouter API Response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                $cleanJson = preg_replace('/^```(json)?\s*|\s*```$/m', '', trim($content));
                $parsed = json_decode($cleanJson, true);

                if (is_array($parsed)) {
                    return [
                        'type' => in_array($parsed['type'] ?? '', ['income', 'expense']) ? $parsed['type'] : 'expense',
                        'amount' => isset($parsed['amount']) ? (float) $parsed['amount'] : null,
                        'currency' => in_array(strtoupper($parsed['currency'] ?? ''), ['VES', 'USD']) ? strtoupper($parsed['currency']) : 'VES',
                        'date' => $parsed['date'] ?? now()->format('Y-m-d'),
                        'party' => $parsed['party'] ?? null,
                        'reference' => $parsed['reference'] ?? null,
                        'description' => $parsed['description'] ?? 'Comprobante procesado por IA',
                        'category' => $parsed['category'] ?? null,
                        'confidence' => isset($parsed['confidence']) ? (float) $parsed['confidence'] : 95.0,
                        'raw_response' => $parsed,
                    ];
                }
            }

            Log::warning('OpenRouter QwenProvider API response non-JSON', ['body' => $response->body()]);
        } catch (\Throwable $e) {
            Log::error('OpenRouter QwenProvider Exception: ' . $e->getMessage());
        }

        return (new MockAiProvider())->analyze($filePath, $mimeType);
    }
}
