<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::where('user_id', auth()->id())->get();

        foreach ($accounts as $acc) {
            $acc->recalculateBalance();
        }

        return view('accounts.index', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:bank,cash,card,other',
            'currency' => 'required|string|max:3',
            'initial_balance' => 'required|numeric',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['current_balance'] = $validated['initial_balance'];
        $validated['is_active'] = true;

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Cuenta financiera agregada.');
    }

    public function update(Request $request, Account $account)
    {
        if ($account->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:bank,cash,card,other',
            'currency' => 'required|string|max:3',
            'initial_balance' => 'required|numeric',
            'is_active' => 'required|boolean',
        ]);

        $account->update($validated);
        $account->recalculateBalance();

        return redirect()->route('accounts.index')->with('success', 'Cuenta actualizada.');
    }
}
