<?php

namespace App\Http\Controllers;

use App\Models\DailyExpense;
use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AccountsController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : now()->startOfYear()->startOfDay();

        $to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : now()->endOfYear()->endOfDay();

        $salesQuery = Sale::with(['customer', 'client', 'salesBy'])
            ->whereBetween('created_at', [$from, $to]);

        $purchaseQuery = Purchase::with(['vendor', 'creator'])
            ->whereBetween('created_at', [$from, $to]);

        $expenseRelations = ['user', 'expenseCategory'];
        if (Schema::hasTable('employees')) {
            $expenseRelations[] = 'employee';
        }

        $expenseQuery = DailyExpense::with($expenseRelations)
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()]);

        $summary = [
            'sales_count' => (clone $salesQuery)->count(),
            'purchase_count' => (clone $purchaseQuery)->count(),
            'expense_count' => (clone $expenseQuery)->count(),
            'sales_total' => (clone $salesQuery)->sum('payble'),
            'sales_paid_total' => (clone $salesQuery)->sum('advanced_payment'),
            'sales_due_total' => (clone $salesQuery)->sum('due_payment'),
            'purchase_total' => (clone $purchaseQuery)->sum('total_price'),
            'purchase_paid_total' => (clone $purchaseQuery)->sum('payment'),
            'purchase_due_total' => (clone $purchaseQuery)->sum('due'),
            'expense_total' => (clone $expenseQuery)->sum('amount'),
        ];

        $summary['net_balance'] = $summary['sales_total'] - $summary['purchase_total'] - $summary['expense_total'];

        $recentSales = (clone $salesQuery)->latest()->take(10)->get();
        $recentPurchases = (clone $purchaseQuery)->latest()->take(10)->get();
        $recentExpenses = (clone $expenseQuery)->latest('date')->latest('id')->take(10)->get();

        return view('frontend.pages.accounts.index', compact(
            'summary',
            'recentSales',
            'recentPurchases',
            'recentExpenses',
            'from',
            'to'
        ));
    }
}
