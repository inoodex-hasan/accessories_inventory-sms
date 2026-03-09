@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid">
        <div class="page-header mt-3">
            <div class="content-page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 text-nowrap">Warranty Check</h5>
                <a href="{{ route('sales.index') }}" class="btn btn-light border btn-sm">Back to Sales</a>
            </div>
        </div>

        <form action="{{ route('warranty.check') }}" method="get" class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-12 col-md-3">
                        <label class="form-label">Order No</label>
                        <input type="text" name="order_no" class="form-control"
                            value="{{ $request->order_no ?? '' }}" placeholder="Search order no">
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ $request->name ?? '' }}" placeholder="Search name">
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Product / Model</label>
                        <input type="text" name="product" class="form-control"
                            value="{{ $request->product ?? '' }}" placeholder="Search product or model">
                    </div>
                    <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary btn-sm text-nowrap">Check Warranty</button>
                        <a href="{{ route('warranty.check') }}" class="btn btn-light border btn-sm">Clear</a>
                    </div>
                </div>
            </div>
        </form>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>SL.</th>
                                <th>Sale Date</th>
                                <th>Order No</th>
                                <th>Customer</th>
                                {{-- <th>Mobile</th> --}}
                                <th>Product</th>
                                {{-- <th>Model</th> --}}
                                <th class="text-center">Qty</th>
                                <th class="text-center">Warranty (Days)</th>
                                <th>Warranty End</th>
                                <th>Status</th>
                                <th>Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($warrantyItems as $item)
                                @php
                                    $sale = $item->sale;
                                    $customer = $sale?->customer ?? $sale?->client;
                                    $saleDate = optional($sale?->created_at);
                                    $warrantyDays = (int) ($item->warranty ?? 0);
                                    $endDate = $saleDate && $warrantyDays > 0 ? $saleDate->copy()->addDays($warrantyDays) : null;
                                    $isInWarranty = $endDate ? now()->lte($endDate) : false;
                                    $remainingDays = $endDate ? now()->diffInDays($endDate, false) : null;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration + (($warrantyItems->currentPage() - 1) * $warrantyItems->perPage()) }}</td>
                                    <td>{{ optional($sale?->created_at)->format('Y-m-d') ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($sale?->order_no ?? 'N/A', 10) }}</td>
                                    <td>{{ Str::limit($customer->name ?? 'N/A', 10) }}</td>
                                    {{-- <td>{{ Str::limit($customer->phone ?? 'N/A', 10) }}</td> --}}
                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                    {{-- <td>{{ $item->product->model ?? 'N/A' }}</td> --}}
                                    <td class="text-center">{{ $item->qty }}</td>
                                    <td class="text-center">{{ $warrantyDays }}</td>
                                    <td>{{ $endDate ? $endDate->format('Y-m-d') : 'N/A' }}</td>
                                    <td>
                                        @if ($warrantyDays <= 0)
                                            <span class="badge bg-secondary">No Warranty</span>
                                        @elseif ($isInWarranty)
                                            <span class="badge bg-success">In Warranty</span>
                                        @else
                                            <span class="badge bg-danger">Expired</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($warrantyDays <= 0 || !$endDate)
                                            N/A
                                        @elseif ($remainingDays >= 0)
                                            {{ $remainingDays }} day(s) left
                                        @else
                                            {{ abs($remainingDays) }} day(s) overdue
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted">No warranty records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $warrantyItems->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
