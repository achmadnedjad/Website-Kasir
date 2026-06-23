<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return redirect()->route(auth()->user()->isAdmin() ? 'dashboard' : 'cashier.index');
    }

    public function index(): View
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        $salesByDate = Transaction::query()
            ->selectRaw('DATE(transaction_date) as label, SUM(total) as total')
            ->where('transaction_date', '>=', now()->subDays(13)->startOfDay())
            ->groupBy('label')
            ->orderBy('label')
            ->pluck('total', 'label');

        $labels = collect(range(13, 0))->map(fn ($day) => now()->subDays($day)->format('Y-m-d'));
        $chartData = $labels->map(fn ($date) => (float) ($salesByDate[$date] ?? 0));

        return view('dashboard.index', [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalTransactions' => Transaction::count(),
            'totalUsers' => User::count(),
            'todayRevenue' => Transaction::whereDate('transaction_date', $today)->sum('total'),
            'monthRevenue' => Transaction::where('transaction_date', '>=', $monthStart)->sum('total'),
            'lowStockProducts' => Product::with('category')->where('stock', '<=', 5)->latest()->limit(5)->get(),
            'recentTransactions' => Transaction::with('cashier')->latest('transaction_date')->limit(5)->get(),
            'chartLabels' => $labels->values(),
            'chartData' => $chartData->values(),
        ]);
    }
}
