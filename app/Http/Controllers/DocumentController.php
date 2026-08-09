<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\AI\AiDocumentAnalyzer;
use App\Services\DuplicateDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Handle document upload via Drag & Drop or file select, run AI analysis, check duplicates.
     */
    public function upload(Request $request, AiDocumentAnalyzer $analyzer, DuplicateDetector $duplicateDetector)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // max 10MB
        ]);

        $file = $request->file('document');
        $path = $file->store('documents', 'local');

        $document = Document::create([
            'user_id' => auth()->id(),
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'analysis_status' => 'pending',
        ]);

        // Run AI Document Analysis
        $extracted = $analyzer->processDocument($document);

        // Run Duplicate Detection on extracted data
        $duplicates = $duplicateDetector->detectDuplicates(auth()->id(), [
            'reference' => $extracted['reference'] ?? null,
            'amount' => $extracted['amount'] ?? null,
            'date' => $extracted['date'] ?? null,
            'customer_id' => $extracted['suggested_customer_id'] ?? null,
            'supplier_id' => $extracted['suggested_supplier_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'document_id' => $document->id,
            'extracted' => $extracted,
            'duplicates' => $duplicates,
        ]);
    }

    /**
     * Download or view private document file safely.
     */
    public function show(Document $document)
    {
        if ($document->user_id !== auth()->id()) {
            abort(403);
        }

        $path = Storage::disk('local')->path($document->file_path);

        if (!file_exists($path)) {
            abort(404, 'Archivo no encontrado');
        }

        return response()->file($path, [
            'Content-Type' => $document->mime_type,
            'Content-Disposition' => 'inline; filename="' . $document->original_name . '"',
        ]);
    }
}
