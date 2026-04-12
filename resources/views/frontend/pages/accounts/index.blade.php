@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5>Accounts Overview</h5>
                    <p class="text-muted mb-0">Manage sales, expenses, and purchases from one place.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    {{-- <a href="{{ route('sales.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus-circle me-2"></i>Add Sale
                    </a> --}}
                    <a href="{{ route('dailyExpenses.create') }}" class="btn btn-outline-danger">
                        <i class="fa fa-plus-circle me-2"></i>Add Expense
                    </a>
                    {{-- <a href="{{ route('purchase.create') }}" class="btn btn-outline-success">
                        <i class="fa fa-plus-circle me-2"></i>Add Purchase
                    </a> --}}
                </div>
            </div>
        </div>

        <form action="{{ route('accounts.index') }}" method="get" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">From</label>
                        <input type="date" name="from" class="form-control" value="{{ $from->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">To</label>
                        <input type="date" name="to" class="form-control" value="{{ $to->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6 d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary">Filter Summary</button>
                        <a href="{{ route('accounts.index') }}" class="btn btn-light border">Reset</a>
                        <a href="{{ route('sales.index', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}"
                            class="btn btn-light border">View Sales</a>
                        <a href="{{ route('dailyExpenses.index', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}"
                            class="btn btn-light border">View Expenses</a>
                        <a href="{{ route('purchase.index') }}" class="btn btn-light border">View Purchases</a>
                    </div>
                </div>
            </div>
        </form>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Sales Total</p>
                        <h4 class="mb-1">{{ number_format((float) $summary['sales_total'], 2) }}</h4>
                        <small class="text-muted">{{ $summary['sales_count'] }} entries</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Purchase Total</p>
                        <h4 class="mb-1">{{ number_format((float) $summary['purchase_total'], 2) }}</h4>
                        <small class="text-muted">{{ $summary['purchase_count'] }} entries</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Expense Total</p>
                        <h4 class="mb-1">{{ number_format((float) $summary['expense_total'], 2) }}</h4>
                        <small class="text-muted">{{ $summary['expense_count'] }} entries</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Net Balance</p>
                        <h4 class="mb-1 {{ $summary['net_balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format((float) $summary['net_balance'], 2) }}
                        </h4>
                        <small class="text-muted">Sales - Purchase - Expense</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Sales Collection</p>
                        <h5 class="mb-1 text-success">{{ number_format((float) $summary['sales_paid_total'], 2) }}</h5>
                        <small class="text-muted">Due: {{ number_format((float) $summary['sales_due_total'], 2) }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Purchase Payment</p>
                        <h5 class="mb-1 text-primary">{{ number_format((float) $summary['purchase_paid_total'], 2) }}</h5>
                        <small class="text-muted">Due:
                            {{ number_format((float) $summary['purchase_due_total'], 2) }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Summary Range</p>
                        <h5 class="mb-1">{{ $from->format('d M Y') }} - {{ $to->format('d M Y') }}</h5>
                        <small class="text-muted">Filtered reporting period</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Recent Sales</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Order</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentSales as $sale)
                                        <tr>
                                            <td>{{ optional($sale->created_at)->format('d M Y') }}</td>
                                            <td>{{ $sale->order_no }}</td>
                                            <td class="text-end">{{ number_format((float) $sale->payble, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No sales found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Recent Purchases</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Purchase</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentPurchases as $purchase)
                                        <tr>
                                            <td>{{ optional($purchase->created_at)->format('d M Y') }}</td>
                                            <td>{{ $purchase->purchase_no }}</td>
                                            <td class="text-end">{{ number_format((float) $purchase->total_price, 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No purchases found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Recent Expenses</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Category</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentExpenses as $expense)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}</td>
                                            <td>{{ $expense->expenseCategory->name ?? 'N/A' }}</td>
                                            <td class="text-end">{{ number_format((float) $expense->amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No expenses found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
