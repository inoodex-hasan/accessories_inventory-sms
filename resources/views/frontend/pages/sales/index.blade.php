@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid">
        <div class="page-header mt-3">
            <div class="content-page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0">Sales History (Customer Wise)</h5>
                <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus-circle me-1"></i> Add Sale
                </a>
            </div>
        </div>

        <form action="{{ route('sales.index') }}" method="get" class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-12 col-md-2">
                        <label class="form-label">From</label>
                        <input type="date" name="from" class="form-control" value="{{ isset($request) ? $request->from : '' }}">
                    </div>
                    <div class="col-12 col-md-2">
                        <label class="form-label">To</label>
                        <input type="date" name="to" class="form-control" value="{{ isset($request) ? $request->to : '' }}">
                    </div>
                    <div class="col-12 col-md-2">
                        <label class="form-label">Order No</label>
                        <input type="text" name="order_no" class="form-control"
                            value="{{ isset($request) ? $request->order_no : '' }}" placeholder="Order no">
                    </div>
                    <div class="col-12 col-md-2">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ isset($request) ? $request->name : '' }}" placeholder="Customer name">
                    </div>
                    <div class="col-12 col-md-2">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control"
                            value="{{ isset($request) ? $request->mobile : '' }}" placeholder="Mobile number">
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" name="search_for" value="filter" class="btn btn-primary btn-sm">
                            Search
                        </button>
                        <a href="{{ route('sales.index') }}" class="btn btn-light border btn-sm">Clear</a>
                    </div>
                </div>
            </div>
        </form>

        @if (($customerGroups ?? collect())->count())
            <div class="accordion" id="salesCustomerAccordion">
                @foreach ($customerGroups as $index => $group)
                    @php
                        $customerKey = $group['customer_id'] ?? ('unknown-' . $index);
                    @endphp
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="sales-customer-heading-{{ $customerKey }}">
                            <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button"
                                data-bs-toggle="collapse" data-bs-target="#sales-customer-collapse-{{ $customerKey }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-controls="sales-customer-collapse-{{ $customerKey }}">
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
                                            <span class="badge bg-info text-dark">Payable: {{ number_format($group['total_payable'], 2) }}</span>
                                            <span class="badge bg-success">Paid: {{ number_format($group['total_paid'], 2) }}</span>
                                            <span class="badge bg-danger">Due: {{ number_format($group['total_due'], 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </button>
                        </h2>

                        <div id="sales-customer-collapse-{{ $customerKey }}"
                            class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                            aria-labelledby="sales-customer-heading-{{ $customerKey }}"
                            data-bs-parent="#salesCustomerAccordion">
                            <div class="accordion-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>SL.</th>
                                                <th>Date</th>
                                                <th>Order No</th>
                                                <th>Bill</th>
                                                <th>Payable</th>
                                                <th>Paid</th>
                                                <th>Due</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($group['sales'] as $sale)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                                                    <td>{{ $sale->order_no }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            {{ number_format((float) $sale->bill, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning text-dark">
                                                            {{ number_format((float) $sale->payble, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success">
                                                            {{ number_format((float) $sale->advanced_payment, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ (float) $sale->due_payment > 0 ? 'bg-danger' : 'bg-success' }}">
                                                            {{ number_format((float) $sale->due_payment, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a href="#" class="btn-action-icon" data-bs-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="{{ route('sales.show', $sale->id) }}">
                                                                    View
                                                                </a>
                                                                <a class="dropdown-item" target="_blank"
                                                                    href="{{ route('sales.invoice', $sale->id) }}">
                                                                    Invoice
                                                                </a>
                                                                @if ((float) $sale->due_payment > 0)
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('sales.payments', $sale->id) }}">
                                                                        Pay Due
                                                                    </a>
                                                                @endif
                                                                <a class="dropdown-item" href="{{ route('sales.edit', $sale->id) }}">
                                                                    Edit
                                                                </a>
                                                                <a onclick="if (confirm('Are you sure to delete the Sales?')) { document.getElementById('saleDelete{{ $sale->id }}').submit(); }"
                                                                    class="dropdown-item text-danger" href="javascript:void(0)">
                                                                    Delete
                                                                </a>
                                                                <form id="saleDelete{{ $sale->id }}"
                                                                    action="{{ route('sales.destroy', $sale->id) }}"
                                                                    method="post" style="display:none;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                </form>
                                                            </div>
                                                        </div>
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
                No sales records found for the selected filters.
            </div>
        @endif
    </div>
@endsection
