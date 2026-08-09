<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Movement;
use App\Models\Receivable;
use App\Models\ReceivablePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceivableController extends Controller
{
    public function index()
    {
        $receivables = Receivable::with(['customer', 'payments.movement'])
            ->where('user_id', auth()->id())
            ->latest('issue_date')
            ->paginate(15);

        $customers = Customer::where('user_id', auth()->id())->where('status', 'active')->get();
        $accounts = Account::where('user_id', auth()->id())->where('is_active', true)->get();
        $categories = Category::where('type', 'income')->get();

        return view('receivables.index', compact('receivables', 'customers', 'accounts', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'document_number' => 'required|string|max:100',
            'issue_date' => 'required|date',
            'due_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['paid_amount'] = 0.00;
        $validated['balance'] = $validated['total_amount'];
        $validated['status'] = ($validated['due_date'] < now()->toDateString()) ? 'overdue' : 'pending';

        Receivable::create($validated);

        return redirect()->route('receivables.index')->with('success', 'Cuenta por cobrar registrada.');
    }

    public function registerPayment(Request $request, Receivable $receivable)
    {
        if ($receivable->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $receivable->balance,
            'payment_date' => 'required|date',
            'account_id' => 'nullable|exists:accounts,id',
            'category_id' => 'nullable|exists:categories,id',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($receivable, $validated) {
            // 1. Create linked Income Movement
            $movement = Movement::create([
                'user_id' => auth()->id(),
                'type' => 'income',
                'date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'currency' => 'USD',
                'description' => "Abono/Pago a CxC Factura {$receivable->document_number} (" . ($receivable->customer->name ?? '') . ")",
                'customer_id' => $receivable->customer_id,
                'category_id' => $validated['category_id'] ?? null,
                'account_id' => $validated['account_id'] ?? null,
                'reference' => $receivable->document_number,
                'status' => 'confirmed',
                'receivable_id' => $receivable->id,
            ]);

            // 2. Create Receivable Payment record
            ReceivablePayment::create([
                'receivable_id' => $receivable->id,
                'movement_id' => $movement->id,
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // 3. Recalculate Receivable balance & status
            $receivable->recalculateStatus();

            // 4. Update account balance
            if ($movement->account_id) {
                Account::find($movement->account_id)?->recalculateBalance();
            }
        });

        return redirect()->route('receivables.index')->with('success', 'Abono/Pago registrado con éxito.');
    }
}
