@extends('frontend.layouts.app')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header mt-3 d-flex justify-content-between align-items-center">
                <h5>Purchase Details</h5>
                <a href="{{ route('purchase.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <small class="text-muted d-block">Purchase No</small>
                                <strong>{{ $purchase->purchase_no ?? 'N/A' }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Purchase Date</small>
                                <strong>{{ optional($purchase->created_at)->format('Y-m-d h:i A') }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Vendor</small>
                                <strong>{{ $purchase->vendor->name ?? 'N/A' }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Created By</small>
                                <strong>{{ $purchase->creator->name ?? 'N/A' }}</strong>
                            </div>

                            <div class="col-md-3">
                                <small class="text-muted d-block">Total Qty</small>
                                <strong>{{ $purchase->quantity ?? 0 }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Sub Total</small>
                                <strong>{{ number_format((float) $purchase->sub_price, 2) }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Discount</small>
                                <strong>{{ number_format((float) ($purchase->discount ?? 0), 2) }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Payment</small>
                                <strong>{{ number_format((float) $purchase->payment, 2) }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Payment Method</small>
                                <strong>{{ ucfirst(str_replace('_', ' ', $purchase->payment_method ?? 'cash')) }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Due</small>
                                <strong>{{ number_format((float) $purchase->due, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3">Purchased Items</h6>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th>Model</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Line Total</th>
                                        <th>Serial Numbers</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($purchase->items as $index => $item)
                                        @php
                                            $serials = $purchase->inventoryItems
                                                ->where('product_id', $item->product_id)
                                                ->pluck('serial_number')
                                                ->filter()
                                                ->values();
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->product->name ?? 'N/A' }}</td>
                                            <td>{{ $item->product->model ?? 'N/A' }}</td>
                                            <td class="text-center">{{ $item->qty }}</td>
                                            <td class="text-end">{{ number_format((float) $item->unit_price, 2) }}</td>
                                            <td class="text-end">{{ number_format((float) $item->total_price, 2) }}</td>
                                            <td>
                                                @if ($serials->count())
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach ($serials as $serial)
                                                            <span class="badge bg-info text-dark">{{ $serial }}</span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No item found for this purchase.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-end">Grand Total</th>
                                        <th class="text-end">{{ number_format((float) $purchase->total_price, 2) }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
