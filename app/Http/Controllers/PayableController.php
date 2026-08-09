<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Movement;
use App\Models\Payable;
use App\Models\PayablePayment;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayableController extends Controller
{
    public function index()
    {
        $payables = Payable::with(['supplier', 'payments.movement'])
            ->where('user_id', auth()->id())
            ->latest('issue_date')
            ->paginate(15);

        $suppliers = Supplier::where('user_id', auth()->id())->where('status', 'active')->get();
        $accounts = Account::where('user_id', auth()->id())->where('is_active', true)->get();
        $categories = Category::where('type', 'expense')->get();

        return view('payables.index', compact('payables', 'suppliers', 'accounts', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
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

        Payable::create($validated);

        return redirect()->route('payables.index')->with('success', 'Cuenta por pagar registrada.');
    }

    public function registerPayment(Request $request, Payable $payable)
    {
        if ($payable->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $payable->balance,
            'payment_date' => 'required|date',
            'account_id' => 'nullable|exists:accounts,id',
            'category_id' => 'nullable|exists:categories,id',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($payable, $validated) {
            // 1. Create linked Expense Movement
            $movement = Movement::create([
                'user_id' => auth()->id(),
                'type' => 'expense',
                'date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'currency' => 'USD',
                'description' => "Pago/Abono a CxP Factura {$payable->document_number} (" . ($payable->supplier->name ?? '') . ")",
                'supplier_id' => $payable->supplier_id,
                'category_id' => $validated['category_id'] ?? null,
                'account_id' => $validated['account_id'] ?? null,
                'reference' => $payable->document_number,
                'status' => 'confirmed',
                'payable_id' => $payable->id,
            ]);

            // 2. Create Payable Payment record
            PayablePayment::create([
                'payable_id' => $payable->id,
                'movement_id' => $movement->id,
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // 3. Recalculate Payable balance & status
            $payable->recalculateStatus();

            // 4. Update account balance
            if ($movement->account_id) {
                Account::find($movement->account_id)?->recalculateBalance();
            }
        });

        return redirect()->route('payables.index')->with('success', 'Pago a proveedor registrado con éxito.');
    }
}
