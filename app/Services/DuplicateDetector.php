<?php

namespace App\Services;

use App\Models\Movement;
use Illuminate\Support\Carbon;

class DuplicateDetector
{
    /**
     * Detect potential duplicate movements before user confirmation.
     * Returns an array of matched movements with similarity reasons.
     */
    public function detectDuplicates(int $userId, array $movementData, ?int $ignoreMovementId = null): array
    {
        $query = Movement::where('user_id', $userId)
            ->where('status', '!=', 'cancelled');

        if ($ignoreMovementId) {
            $query->where('id', '!=', $ignoreMovementId);
        }

        $existingMovements = $query->with(['customer', 'supplier', 'category'])->get();
        $duplicates = [];

        $targetReference = !empty($movementData['reference']) ? trim(strtolower($movementData['reference'])) : null;
        $targetAmount = isset($movementData['amount']) ? (float) $movementData['amount'] : null;
        $targetDate = !empty($movementData['date']) ? Carbon::parse($movementData['date']) : null;
        $targetCustomerId = $movementData['customer_id'] ?? null;
        $targetSupplierId = $movementData['supplier_id'] ?? null;

        foreach ($existingMovements as $movement) {
            $score = 0;
            $reasons = [];

            // 1. Exact Reference Match (Strongest signal)
            if ($targetReference && !empty($movement->reference)) {
                if (trim(strtolower($movement->reference)) === $targetReference) {
                    $score += 50;
                    $reasons[] = "Mismo número de referencia ('{$movement->reference}')";
                }
            }

            // 2. Exact Amount Match
            if ($targetAmount !== null && abs((float) $movement->amount - $targetAmount) < 0.01) {
                $score += 30;
                $reasons[] = "Mismo monto ($" . number_format($movement->amount, 2) . ")";
            }

            // 3. Customer or Supplier Match
            if ($targetCustomerId && $movement->customer_id == $targetCustomerId) {
                $score += 20;
                $reasons[] = "Mismo cliente ('" . ($movement->customer->name ?? 'Cliente') . "')";
            }
            if ($targetSupplierId && $movement->supplier_id == $targetSupplierId) {
                $score += 20;
                $reasons[] = "Mismo proveedor ('" . ($movement->supplier->name ?? 'Proveedor') . "')";
            }

            // 4. Date Proximity (within +/- 3 days)
            if ($targetDate && $movement->date) {
                $diffDays = abs($targetDate->diffInDays(Carbon::parse($movement->date)));
                if ($diffDays === 0) {
                    $score += 20;
                    $reasons[] = "Misma fecha (" . $movement->date->format('d/m/Y') . ")";
                } elseif ($diffDays <= 3) {
                    $score += 10;
                    $reasons[] = "Fecha cercana ({$diffDays} días de diferencia)";
                }
            }

            // Threshold for duplicate warning
            if ($score >= 40) {
                $duplicates[] = [
                    'movement' => [
                        'id' => $movement->id,
                        'type' => $movement->type,
                        'type_label' => $movement->type === 'income' ? 'Ingreso' : 'Gasto',
                        'date' => $movement->date->format('d/m/Y'),
                        'amount' => '$' . number_format($movement->amount, 2),
                        'reference' => $movement->reference ?: 'Sin referencia',
                        'party' => $movement->customer->name ?? $movement->supplier->name ?? $movement->description,
                        'category' => $movement->category->name ?? 'Sin categoría',
                    ],
                    'score' => min($score, 100),
                    'reasons' => $reasons,
                ];
            }
        }

        // Sort by highest score first
        usort($duplicates, fn($a, $b) => $b['score'] <=> $a['score']);

        return $duplicates;
    }
}
