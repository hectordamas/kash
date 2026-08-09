<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Document;
use App\Models\Movement;
use App\Models\Supplier;
use App\Services\DuplicateDetector;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MovementController extends Controller
{
    protected ExchangeRateService $rateService;

    public function __construct(ExchangeRateService $rateService)
    {
        $this->rateService = $rateService;
    }

    public function index(Request $request)
    {
        $type = $request->query('type');
        $period = $request->query('period', 'month');
        $search = $request->query('search');
        $accountId = $request->query('account_id');

        $query = Movement::with(['customer', 'supplier', 'category', 'account', 'document'])
            ->where('user_id', auth()->id());

        if ($accountId) {
            $query->where('account_id', $accountId);
        }

        if ($type && in_array($type, ['income', 'expense'])) {
            $query->where('type', $type);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%")
                  ->orWhere('reference', 'LIKE', "%{$search}%")
                  ->orWhereHas('customer', fn($c) => $c->where('name', 'LIKE', "%{$search}%"))
                  ->orWhereHas('supplier', fn($s) => $s->where('name', 'LIKE', "%{$search}%"));
            });
        }

        if ($period === 'today') {
            $query->whereDate('date', now()->toDateString());
        } elseif ($period === 'week') {
            $query->whereBetween('date', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()]);
        } elseif ($period === 'month') {
            $query->whereMonth('date', now()->month)->whereYear('date', now()->year);
        }

        // Daily exchange rate
        $dailyRate = $this->rateService->getDailyRate();

        // Calculate summary metrics on the filtered query (excluding cancelled movements)
        $activeQuery = (clone $query)->where('status', '!=', 'cancelled');
        $filteredIncomeUsd = (clone $activeQuery)->where('type', 'income')->sum('amount_usd');
        $filteredExpenseUsd = (clone $activeQuery)->where('type', 'expense')->sum('amount_usd');
        $filteredNetUsd = $filteredIncomeUsd - $filteredExpenseUsd;

        // Account balance calculations
        $allAccounts = Account::where('user_id', auth()->id())->where('is_active', true)->get();
        $selectedAccount = $accountId ? $allAccounts->firstWhere('id', $accountId) : null;

        if ($selectedAccount) {
            $availableBalanceNative = $selectedAccount->current_balance;
            $availableBalanceCurrency = $selectedAccount->currency;
            $availableBalanceUsd = $selectedAccount->currency === 'VES'
                ? ($dailyRate > 0 ? $selectedAccount->current_balance / $dailyRate : 0)
                : $selectedAccount->current_balance;
        } else {
            $availableBalanceNative = null;
            $availableBalanceCurrency = 'USD';
            $availableBalanceUsd = 0;
            foreach ($allAccounts as $acc) {
                if ($acc->currency === 'VES') {
                    $availableBalanceUsd += $dailyRate > 0 ? ($acc->current_balance / $dailyRate) : 0;
                } else {
                    $availableBalanceUsd += $acc->current_balance;
                }
            }
        }

        $movements = $query->latest('date')->latest('id')->paginate(15)->withQueryString();

        $categories = Category::where(function ($q) {
            $q->where('user_id', auth()->id())->orWhereNull('user_id');
        })->where('is_active', true)->get();

        $accounts = $allAccounts;
        $customers = Customer::where('user_id', auth()->id())->where('status', 'active')->get();
        $suppliers = Supplier::where('user_id', auth()->id())->where('status', 'active')->get();

        return view('movements.index', compact(
            'movements', 'type', 'period', 'search', 'accountId', 'selectedAccount',
            'categories', 'accounts', 'customers', 'suppliers', 'dailyRate',
            'filteredIncomeUsd', 'filteredExpenseUsd', 'filteredNetUsd',
            'availableBalanceUsd', 'availableBalanceNative', 'availableBalanceCurrency'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|in:USD,VES',
            'rate_option' => 'nullable|in:daily,custom',
            'custom_exchange_rate' => 'nullable|numeric|min:0.0001',
            'description' => 'required|string|max:1000',
            'customer_id' => 'nullable|exists:customers,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'category_id' => 'nullable|exists:categories,id',
            'account_id' => 'nullable|exists:accounts,id',
            'reference' => 'nullable|string|max:100',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $customRate = ($validated['currency'] === 'VES' && ($validated['rate_option'] ?? '') === 'custom')
            ? (float) ($validated['custom_exchange_rate'] ?? 0)
            : null;

        $rateCalc = $this->rateService->calculateUsdEquivalent(
            (float) $validated['amount'],
            $validated['currency'],
            $customRate,
            $validated['date']
        );

        $validated['user_id'] = auth()->id();
        $validated['exchange_rate'] = $rateCalc['exchange_rate'];
        $validated['exchange_rate_source'] = $rateCalc['exchange_rate_source'];
        $validated['amount_usd'] = $rateCalc['amount_usd'];
        $validated['status'] = 'confirmed';

        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('documents/' . auth()->id(), 'local');
            $doc = Document::create([
                'user_id' => auth()->id(),
                'file_path' => $path,
                'file_name' => $request->file('document')->getClientOriginalName(),
                'mime_type' => $request->file('document')->getClientMimeType(),
                'file_size' => $request->file('document')->getSize(),
                'status' => 'confirmed',
            ]);
            $validated['document_id'] = $doc->id;
        }

        $movement = Movement::create($validated);

        if (!empty($validated['account_id'])) {
            $account = Account::find($validated['account_id']);
            if ($account) {
                if ($movement->type === 'income') {
                    $account->increment('current_balance', $movement->amount);
                } else {
                    $account->decrement('current_balance', $movement->amount);
                }
            }
        }

        return redirect()->route('movements.index')->with('success', 'Movimiento registrado exitosamente.');
    }

    public function confirmAi(Request $request)
    {
        $validated = $request->validate([
            'document_id' => 'required|exists:documents,id',
            'type' => 'required|in:income,expense',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|in:USD,VES',
            'rate_option' => 'nullable|in:daily,custom',
            'custom_exchange_rate' => 'nullable|numeric|min:0.0001',
            'description' => 'required|string|max:1000',
            'customer_id' => 'nullable|exists:customers,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'category_id' => 'nullable|exists:categories,id',
            'account_id' => 'nullable|exists:accounts,id',
            'reference' => 'nullable|string|max:100',
        ]);

        $customRate = ($validated['currency'] === 'VES' && ($validated['rate_option'] ?? '') === 'custom')
            ? (float) ($validated['custom_exchange_rate'] ?? 0)
            : null;

        $rateCalc = $this->rateService->calculateUsdEquivalent(
            (float) $validated['amount'],
            $validated['currency'],
            $customRate,
            $validated['date']
        );

        $validated['user_id'] = auth()->id();
        $validated['exchange_rate'] = $rateCalc['exchange_rate'];
        $validated['exchange_rate_source'] = $rateCalc['exchange_rate_source'];
        $validated['amount_usd'] = $rateCalc['amount_usd'];
        $validated['status'] = 'confirmed';

        $movement = Movement::create($validated);

        Document::where('id', $validated['document_id'])->update(['status' => 'confirmed']);

        if (!empty($validated['account_id'])) {
            $account = Account::find($validated['account_id']);
            if ($account) {
                if ($movement->type === 'income') {
                    $account->increment('current_balance', $movement->amount);
                } else {
                    $account->decrement('current_balance', $movement->amount);
                }
            }
        }

        return response()->json([
            'success' => true,
            'movement' => $movement,
            'redirect' => route('movements.index'),
        ]);
    }

    public function cancel(Movement $movement)
    {
        if ($movement->user_id !== auth()->id()) {
            abort(403);
        }

        if ($movement->status === 'cancelled') {
            return redirect()->route('movements.index')->with('error', 'El movimiento ya se encuentra cancelado.');
        }

        $movement->update(['status' => 'cancelled']);

        if (!empty($movement->account_id)) {
            $account = Account::find($movement->account_id);
            if ($account) {
                if ($movement->type === 'income') {
                    $account->decrement('current_balance', $movement->amount);
                } else {
                    $account->increment('current_balance', $movement->amount);
                }
            }
        }

        return redirect()->route('movements.index')->with('success', 'Movimiento anulado correctamente y saldo revertido.');
    }

    public function checkDuplicates(Request $request)
    {
        $detector = app(DuplicateDetector::class);
        $duplicates = $detector->detectDuplicates([
            'amount' => $request->input('amount'),
            'reference' => $request->input('reference'),
            'date' => $request->input('date'),
            'customer_id' => $request->input('customer_id'),
            'supplier_id' => $request->input('supplier_id'),
        ]);

        return response()->json(['duplicates' => $duplicates]);
    }
}
