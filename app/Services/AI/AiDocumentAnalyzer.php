<?php

namespace App\Services\AI;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Document;
use App\Models\Supplier;
use App\Services\AI\Contracts\AiDocumentAnalyzerInterface;
use App\Services\AI\Providers\MockAiProvider;
use App\Services\AI\Providers\QwenProvider;

class AiDocumentAnalyzer
{
    protected AiDocumentAnalyzerInterface $provider;

    public function __construct()
    {
        $providerName = env('AI_PROVIDER', 'qwen');

        $this->provider = match (strtolower($providerName)) {
            'qwen' => new QwenProvider(),
            default => new MockAiProvider(),
        };
    }

    /**
     * Analyze a Document model and normalize metadata with database entity suggestions.
     */
    public function processDocument(Document $document): array
    {
        $document->update(['analysis_status' => 'analyzing']);

        $result = $this->provider->analyze($document->file_path, $document->mime_type);

        // Entity matching logic
        $suggestedCustomerId = null;
        $suggestedSupplierId = null;
        $suggestedCategoryId = null;

        if (!empty($result['party'])) {
            $partyName = trim($result['party']);

            if ($result['type'] === 'income') {
                $customer = Customer::where('user_id', $document->user_id)
                    ->where('name', 'LIKE', "%{$partyName}%")
                    ->first();
                $suggestedCustomerId = $customer?->id;
            } elseif ($result['type'] === 'expense') {
                $supplier = Supplier::where('user_id', $document->user_id)
                    ->where('name', 'LIKE', "%{$partyName}%")
                    ->first();
                $suggestedSupplierId = $supplier?->id;
            }
        }

        if (!empty($result['category'])) {
            $categoryName = trim($result['category']);
            $categoryQuery = Category::where(function ($q) use ($document) {
                $q->where('user_id', $document->user_id)->orWhereNull('user_id');
            })->where('name', 'LIKE', "%{$categoryName}%");

            if (in_array($result['type'], ['income', 'expense'])) {
                $categoryQuery->where('type', $result['type']);
            }

            $suggestedCategoryId = $categoryQuery->first()?->id;
        }

        $result['suggested_customer_id'] = $suggestedCustomerId;
        $result['suggested_supplier_id'] = $suggestedSupplierId;
        $result['suggested_category_id'] = $suggestedCategoryId;

        $document->update([
            'analysis_status' => 'completed',
            'ai_extracted_data' => $result,
            'ai_confidence' => $result['confidence'] ?? 90.0,
        ]);

        return $result;
    }
}
