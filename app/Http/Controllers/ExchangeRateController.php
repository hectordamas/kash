<?php

namespace App\Http\Controllers;

use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    public function store(Request $request, ExchangeRateService $rateService)
    {
        $validated = $request->validate([
            'rate' => 'required|numeric|min:0.0001',
            'date' => 'nullable|date',
        ]);

        $rateService->setDailyRate(
            (float) $validated['rate'],
            $validated['date'] ?? null,
            auth()->id()
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Tasa de cambio del día actualizada correctamente.',
                'rate' => (float) $validated['rate'],
            ]);
        }

        return back()->with('success', 'Tasa de cambio del día actualizada.');
    }
}
