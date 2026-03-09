@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid pt-3">
        <div class="page-header mb-3">
            <div class="content-page-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Due Payments (Customer Wise)</h5>
            </div>
        </div>

        @if (($customerGroups ?? collect())->count())
            <div class="accordion" id="customerDueAccordion">
                @foreach ($customerGroups as $index => $group)
                    @php
                        $customerKey = $group['customer_id'] ?? ('unknown-' . $index);
                    @endphp
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="customer-heading-{{ $customerKey }}">
                            <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button"
                                data-bs-toggle="collapse" data-bs-target="#customer-collapse-{{ $customerKey }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-controls="customer-collapse-{{ $customerKey }}">
                                <div class="w-100 pe-3">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <strong>{{ $group['customer_name'] }}</strong>
                                            @if (!empty($group['customer_phone']))
                                                <span class="text-muted ms-2">{{ $group['customer_phone'] }}</span>
                                            @endif
                                        </div>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span class="badge bg-secondary">Invoices: {{ $group['sales']->count() }}</span>
                                            <span class="badge bg-info text-dark">Payable:
                                                {{ number_format($group['total_payable'], 2) }} Tk</span>
                                            <span class="badge bg-success">Paid:
                                                {{ number_format($group['total_paid'], 2) }} Tk</span>
                                            <span class="badge bg-danger">Due:
                                                {{ number_format($group['total_due'], 2) }} Tk</span>
                                        </div>
                                    </div>
                                </div>
                            </button>
                        </h2>

                        <div id="customer-collapse-{{ $customerKey }}"
                            class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                            aria-labelledby="customer-heading-{{ $customerKey }}"
                            data-bs-parent="#customerDueAccordion">
                            <div class="accordion-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped align-middle">
                                        <thead>
                                            <tr>
                                                <th>SL.</th>
                                                <th>Invoice No</th>
                                                <th>Total Amount</th>
                                                <th>Paid</th>
                                                <th>Due</th>
                                                <th>Sale Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($group['sales'] as $sale)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $sale->order_no }}</td>
                                                    <td>{{ number_format($sale->payble, 2) }} Tk</td>
                                                    <td>{{ number_format($sale->advanced_payment, 2) }} Tk</td>
                                                    <td>
                                                        <strong class="text-danger">
                                                            {{ number_format($sale->due_payment, 2) }} Tk
                                                        </strong>
                                                    </td>
                                                    <td>{{ $sale->created_at->format('d M, Y') }}</td>
                                                    <td>
                                                        @if ($sale->due_payment > 0)
                                                            <a href="{{ route('sales.payments', $sale->id) }}"
                                                                class="btn btn-sm btn-outline-success">
                                                                <i class="fas fa-credit-card me-1"></i> Pay Now
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center shadow-sm">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Great!</strong> All sales are fully paid, no due payments remaining.
            </div>
        @endif
    </div>
@endsection

