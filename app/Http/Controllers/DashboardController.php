<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Movement;
use App\Models\Payable;
use App\Models\Receivable;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    protected ExchangeRateService $rateService;

    public function __construct(ExchangeRateService $rateService)
    {
        $this->rateService = $rateService;
    }

    public function index(Request $request)
    {
        $userId = auth()->id();
        $period = $request->query('period', 'month');

        // Current daily exchange rate
        $currentRate = $this->rateService->getDailyRate();

        // Date range calculation
        $startDate = match ($period) {
            'today' => now()->startOfDay(),
            'week' => now()->startOfWeek(),
            'all' => now()->subYears(10),
            default => now()->startOfMonth(), // 'month'
        };
        $endDate = now()->endOfDay();

        // 1. KPI Totals in USD (Historical equivalent sum)
        $totalIncome = Movement::where('user_id', $userId)
            ->where('type', 'income')
            ->where('status', 'confirmed')
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->sum('amount_usd');

        $totalExpense = Movement::where('user_id', $userId)
            ->where('type', 'expense')
            ->where('status', 'confirmed')
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->sum('amount_usd');

        // 2. Account Current Balances
        $accounts = Account::where('user_id', $userId)->where('is_active', true)->get();
        $usdBalance = 0.00;
        $vesBalance = 0.00;

        foreach ($accounts as $acc) {
            $acc->recalculateBalance();
            if ($acc->currency === 'VES') {
                $vesBalance += (float) $acc->current_balance;
            } else {
                $usdBalance += (float) $acc->current_balance;
            }
        }

        // Current Net Balance in USD = USD accounts balance + (VES accounts balance / current daily rate)
        $vesInUsdCurrent = ($currentRate > 0) ? ($vesBalance / $currentRate) : 0;
        $netBalance = $usdBalance + $vesInUsdCurrent;
        $totalEquivVes = ($netBalance * $currentRate);

        // 3. CxC & CxP Pending in USD
        $pendingCxc = Receivable::where('user_id', $userId)
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->get()
            ->sum(function ($r) use ($currentRate) {
                return $r->currency === 'VES' && $currentRate > 0 ? ($r->balance / $currentRate) : $r->balance;
            });

        $pendingCxp = Payable::where('user_id', $userId)
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->get()
            ->sum(function ($p) use ($currentRate) {
                return $p->currency === 'VES' && $currentRate > 0 ? ($p->balance / $currentRate) : $p->balance;
            });

        // 4. Recent Activity (last 8 movements)
        $recentMovements = Movement::with(['customer', 'supplier', 'category', 'account'])
            ->where('user_id', $userId)
            ->latest('date')
            ->latest('id')
            ->take(8)
            ->get();

        // 5. Chart Data (Monthly or Daily aggregation in USD)
        $chartLabels = [];
        $incomeSeries = [];
        $expenseSeries = [];

        if ($period === 'today' || $period === 'week') {
            $daysCount = $period === 'today' ? 1 : 7;
            for ($i = $daysCount - 1; $i >= 0; $i--) {
                $day = now()->subDays($i);
                $dayStr = $day->format('Y-m-d');
                $chartLabels[] = $day->format('D d');

                $incomeSeries[] = Movement::where('user_id', $userId)->where('type', 'income')->where('status', 'confirmed')->whereDate('date', $dayStr)->sum('amount_usd');
                $expenseSeries[] = Movement::where('user_id', $userId)->where('type', 'expense')->where('status', 'confirmed')->whereDate('date', $dayStr)->sum('amount_usd');
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $chartLabels[] = $month->format('M Y');

                $incomeSeries[] = Movement::where('user_id', $userId)->where('type', 'income')->where('status', 'confirmed')->whereMonth('date', $month->month)->whereYear('date', $month->year)->sum('amount_usd');
                $expenseSeries[] = Movement::where('user_id', $userId)->where('type', 'expense')->where('status', 'confirmed')->whereMonth('date', $month->month)->whereYear('date', $month->year)->sum('amount_usd');
            }
        }

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'netBalance',
            'totalEquivVes',
            'currentRate',
            'pendingCxc',
            'pendingCxp',
            'recentMovements',
            'chartLabels',
            'incomeSeries',
            'expenseSeries',
            'period'
        ));
    }
}
