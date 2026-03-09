@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5>Sales Details</h5>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <small class="text-muted d-block">Order No</small>
                        <strong>{{ $sale->order_no ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Sale Date</small>
                        <strong>{{ optional($sale->created_at)->format('Y-m-d h:i A') }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Customer</small>
                        <strong>{{ $customer->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Mobile</small>
                        <strong>{{ $customer->phone ?? 'N/A' }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Address</small>
                        <strong>{{ $customer->address ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Sales By</small>
                        <strong>{{ $sale->salesBy->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Bill</small>
                        <strong>{{ number_format((float) $sale->bill, 2) }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Discount</small>
                        <strong>{{ number_format((float) ($sale->discount ?? 0), 2) }}</strong>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted d-block">Payable</small>
                        <strong>{{ number_format((float) $sale->payble, 2) }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Paid</small>
                        <strong>{{ number_format((float) $sale->advanced_payment, 2) }}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Due</small>
                        <strong class="{{ (float) $sale->due_payment > 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format((float) $sale->due_payment, 2) }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-3">Sold Items</h6>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>SL.</th>
                                <th>Product</th>
                                <th>Model</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Line Total</th>
                                <th class="text-center">Warranty (Days)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sale->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                    <td>{{ $item->product->model ?? 'N/A' }}</td>
                                    <td class="text-center">{{ $item->qty }}</td>
                                    <td class="text-end">{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="text-end">{{ number_format((float) $item->total_price, 2) }}</td>
                                    <td class="text-center">{{ $item->warranty ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No item found for this sale.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h6 class="mb-0">Transaction History</h6>
                    @if ((float) $sale->due_payment > 0)
                        <a href="{{ route('sales.payments', $sale->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-credit-card me-1"></i>Pay Due
                        </a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>SL.</th>
                                <th>Date</th>
                                <th>Method</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">Due Before</th>
                                <th class="text-end">Due After</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>{{ optional($sale->created_at)->format('Y-m-d') }}</td>
                                <td>Initial</td>
                                <td class="text-end">{{ number_format((float) $sale->advanced_payment, 2) }}</td>
                                <td class="text-end">{{ number_format((float) $sale->payble, 2) }}</td>
                                <td class="text-end">{{ number_format((float) $sale->due_payment, 2) }}</td>
                            </tr>

                            @forelse ($payments as $payment)
                                <tr>
                                    <td>{{ $loop->iteration + 1 }}</td>
                                    <td>{{ optional($payment->payment_date ?? $payment->created_at)->format('Y-m-d') }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? 'N/A')) }}</td>
                                    <td class="text-end">{{ number_format((float) ($payment->amount ?? 0), 2) }}</td>
                                    <td class="text-end">{{ number_format((float) ($payment->due_before_payment ?? 0), 2) }}</td>
                                    <td class="text-end">{{ number_format((float) ($payment->due_after_payment ?? 0), 2) }}</td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
