@extends('frontend.layouts.app')

@section('content')
    <div id="purchase-success-toast"
        style="display:none; position: fixed; top: 80px; right: 20px; z-index: 10000; min-width: 300px; max-width: 420px;">
    </div>

    <div class="content container-fluid">
        <div class="page-header">
            <div class="content-page-header mt-3">
                <h5>Purchase History By Vendor</h5>
                <div class="list-btn">
                    <ul class="filter-list">
                        <li>
                            <a class="btn btn-primary" href="{{ route('purchase.create') }}">
                                <i class="fa fa-plus-circle me-2" aria-hidden="true"></i>Add Purchase
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion" id="vendorPurchaseAccordion">
            @forelse ($vendors as $vendor)
                @php
                    $vendorPurchases = $vendor->purchases;
                    $purchaseCount = $vendorPurchases->count();
                    $totalAmount = $vendorPurchases->sum('total_price');
                    $totalPaid = $vendorPurchases->sum('payment');
                    $totalDue = $vendorPurchases->sum('due');
                @endphp

                <div class="accordion-item mb-3 border-0 shadow-sm">
                    <h2 class="accordion-header" id="vendor-heading-{{ $vendor->id }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#vendor-collapse-{{ $vendor->id }}" aria-expanded="false"
                            aria-controls="vendor-collapse-{{ $vendor->id }}">
                            <div class="w-100 pe-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div>
                                        <strong>{{ $vendor->name ?? 'Unknown Vendor' }}</strong>
                                        <span class="text-muted ms-2">{{ $vendor->phone ?? '' }}</span>
                                    </div>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <span class="badge bg-primary">Purchases: {{ $purchaseCount }}</span>
                                        <span class="badge bg-info text-dark">Total: {{ number_format((float) $totalAmount, 2) }}</span>
                                        <span class="badge bg-success">Paid: {{ number_format((float) $totalPaid, 2) }}</span>
                                        <span class="badge bg-danger">Due: {{ number_format((float) $totalDue, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </button>
                    </h2>

                    <div id="vendor-collapse-{{ $vendor->id }}" class="accordion-collapse collapse"
                        aria-labelledby="vendor-heading-{{ $vendor->id }}" data-bs-parent="#vendorPurchaseAccordion">
                        <div class="accordion-body">
                            <div class="d-flex justify-content-end mb-3 gap-2 flex-wrap">
                                <a href="{{ route('purchase.vendor.ledger', $vendor->id) }}"
                                    class="btn btn-outline-dark btn-sm">
                                    <i class="fas fa-book me-1"></i>Transaction History
                                </a>
                                <a href="{{ route('purchase.create', ['vendor_id' => $vendor->id]) }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus-circle me-1" aria-hidden="true"></i>Make Purchase
                                </a>
                            </div>

                            @if ($vendorPurchases->isEmpty())
                                <div class="alert alert-light mb-0">No purchase history for this vendor.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Purchase No</th>
                                                <th>Products</th>
                                                <th>Qty</th>
                                                <th>Total</th>
                                                <th>Payment</th>
                                                <th>Due</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($vendorPurchases as $purchase)
                                                <tr>
                                                    <td>{{ optional($purchase->created_at)->format('Y-m-d') }}</td>
                                                    <td>{{ $purchase->purchase_no ?? 'N/A' }}</td>
                                                    <td>
                                                        @if ($purchase->items->count() > 0)
                                                            @foreach ($purchase->items as $item)
                                                                <span class="badge bg-light text-dark border me-1 mb-1">
                                                                    {{ $item->product->name ?? 'N/A' }} ({{ $item->qty }})
                                                                </span>
                                                            @endforeach
                                                        @else
                                                            {{ $purchase->product->name ?? 'N/A' }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $purchase->quantity }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            {{ number_format((float) $purchase->total_price, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success">
                                                            {{ number_format((float) $purchase->payment, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ (float) $purchase->due > 0 ? 'bg-danger' : 'bg-success' }}">
                                                            {{ number_format((float) $purchase->due, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a href="#" class="btn-action-icon" data-bs-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('purchase.show', $purchase->id) }}">View</a>
                                                                @if ((float) $purchase->due > 0)
                                                                    <a class="dropdown-item" href="#"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#clearDueModal-{{ $purchase->id }}">
                                                                        Clear Due
                                                                    </a>
                                                                @endif
                                                                <a class="dropdown-item" data-bs-toggle="modal"
                                                                    data-bs-target="#edit-purchase-{{ $purchase->id }}">Edit</a>
                                                                <form method="POST"
                                                                    action="{{ route('purchase.destroy', $purchase->id) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger"
                                                                        onclick="return confirm('Are you sure?')">Delete</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <div id="edit-purchase-{{ $purchase->id }}" class="modal fade" tabindex="-1"
                                                    aria-labelledby="editModalLabel-{{ $purchase->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="editModalLabel-{{ $purchase->id }}">Edit Purchase</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form method="POST"
                                                                    action="{{ route('purchase.update', $purchase->id) }}">
                                                                    @csrf
                                                                    @method('PUT')

                                                                    <div class="mb-3">
                                                                        <label for="edit-product_id-{{ $purchase->id }}"
                                                                            class="form-label">Product</label>
                                                                        <select id="edit-product_id-{{ $purchase->id }}"
                                                                            name="product_id" class="form-select select2"
                                                                            required>
                                                                            @foreach ($products as $product)
                                                                                <option value="{{ $product->id }}"
                                                                                    {{ $product->id == $purchase->product_id ? 'selected' : '' }}>
                                                                                    {{ \Illuminate\Support\Str::limit($product->name, 30) }}
                                                                                    ({{ \Illuminate\Support\Str::limit($product->model, 15) ?? 'N/A' }})
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-quantity-{{ $purchase->id }}"
                                                                            class="form-label">Quantity</label>
                                                                        <input id="edit-quantity-{{ $purchase->id }}"
                                                                            name="quantity"
                                                                            value="{{ $purchase->quantity }}" class="form-control"
                                                                            placeholder="Quantity" />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-unit_price-{{ $purchase->id }}"
                                                                            class="form-label">Last Unit Price</label>
                                                                        <input id="edit-unit_price-{{ $purchase->id }}"
                                                                            name="unit_price"
                                                                            value="{{ $purchase->unit_price }}"
                                                                            class="form-control" placeholder="Unit Price" />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-sub_price-{{ $purchase->id }}"
                                                                            class="form-label">Sub Price</label>
                                                                        <input id="edit-sub_price-{{ $purchase->id }}"
                                                                            name="sub_price"
                                                                            value="{{ $purchase->sub_price }}"
                                                                            class="form-control" placeholder="Sub Price" />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-discount-{{ $purchase->id }}"
                                                                            class="form-label">Discount</label>
                                                                        <input id="edit-discount-{{ $purchase->id }}"
                                                                            name="discount"
                                                                            value="{{ $purchase->discount ?? 0 }}"
                                                                            class="form-control" placeholder="Discount" />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-total_price-{{ $purchase->id }}"
                                                                            class="form-label">Payable Total Price</label>
                                                                        <input id="edit-total_price-{{ $purchase->id }}"
                                                                            name="total_price"
                                                                            value="{{ $purchase->total_price }}"
                                                                            class="form-control" placeholder="Total Price" />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-payment-{{ $purchase->id }}"
                                                                            class="form-label">Payment</label>
                                                                        <input id="edit-payment-{{ $purchase->id }}"
                                                                            name="payment" value="{{ $purchase->payment }}"
                                                                            class="form-control" placeholder="Payment" />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-payment_method-{{ $purchase->id }}"
                                                                            class="form-label">Payment Method</label>
                                                                        <select id="edit-payment_method-{{ $purchase->id }}"
                                                                            name="payment_method" class="form-select">
                                                                            <option value="cash"
                                                                                {{ ($purchase->payment_method ?? 'cash') === 'cash' ? 'selected' : '' }}>
                                                                                Cash
                                                                            </option>
                                                                            <option value="bank_transfer"
                                                                                {{ ($purchase->payment_method ?? '') === 'bank_transfer' ? 'selected' : '' }}>
                                                                                Bank Transfer
                                                                            </option>
                                                                            <option value="card"
                                                                                {{ ($purchase->payment_method ?? '') === 'card' ? 'selected' : '' }}>
                                                                                Card
                                                                            </option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-due-{{ $purchase->id }}"
                                                                            class="form-label">Due</label>
                                                                        <input id="edit-due-{{ $purchase->id }}"
                                                                            name="due" value="{{ $purchase->due }}"
                                                                            class="form-control" placeholder="Due" />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="edit-vendor-{{ $purchase->id }}"
                                                                            class="form-label">Vendor</label>
                                                                        <select id="edit-vendor-{{ $purchase->id }}"
                                                                            name="vendor_id" class="form-select select2"
                                                                            required>
                                                                            <option value="">Select Vendor</option>
                                                                            @foreach ($vendors as $vendorOption)
                                                                                <option value="{{ $vendorOption->id }}"
                                                                                    {{ $vendorOption->id == $purchase->vendor_id ? 'selected' : '' }}>
                                                                                    {{ $vendorOption->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Cancel</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary">Update</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                @if ((float) $purchase->due > 0)
                                                    <div class="modal fade" id="clearDueModal-{{ $purchase->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="clearDueModalLabel-{{ $purchase->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="clearDueModalLabel-{{ $purchase->id }}">
                                                                        Clear Due - Invoice {{ $purchase->purchase_no ?? $purchase->id }}
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <form method="POST"
                                                                    action="{{ route('purchase.clear-due', $purchase->id) }}">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <div class="alert alert-info py-2">
                                                                            Invoice due:
                                                                            <strong>{{ number_format((float) $purchase->due, 2) }}</strong>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Payment Amount</label>
                                                                            <input type="number" name="amount"
                                                                                class="form-control" step="0.01"
                                                                                min="0.01"
                                                                                max="{{ $purchase->due }}"
                                                                                value="{{ number_format((float) $purchase->due, 2, '.', '') }}"
                                                                                required>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Payment Method</label>
                                                                            <select name="payment_method"
                                                                                class="form-select">
                                                                                <option value="cash">Cash</option>
                                                                                <option value="bank_transfer">Bank Transfer
                                                                                </option>
                                                                                <option value="card">Card</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Payment Date</label>
                                                                            <input type="date" name="payment_date"
                                                                                class="form-control"
                                                                                value="{{ now()->format('Y-m-d') }}">
                                                                        </div>
                                                                        <div class="mb-0">
                                                                            <label class="form-label">Note</label>
                                                                            <textarea name="note" rows="2" class="form-control"
                                                                                placeholder="Optional note"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer gap-2">
                                                                        <button type="button"
                                                                            class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Cancel</button>
                                                                        <button type="submit"
                                                                            class="btn btn-warning">Submit Payment</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center text-muted">
                        No vendor found.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const msg = sessionStorage.getItem('purchase_success_message');
            if (!msg) return;

            const wrapper = document.getElementById('purchase-success-toast');
            if (!wrapper) return;

            wrapper.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-0" role="alert">
                    <strong>${msg}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            wrapper.style.display = 'block';
            sessionStorage.removeItem('purchase_success_message');

            setTimeout(function () {
                const alertEl = wrapper.querySelector('.alert');
                if (!alertEl) return;
                alertEl.classList.remove('show');
                setTimeout(function () {
                    wrapper.style.display = 'none';
                    wrapper.innerHTML = '';
                }, 300);
            }, 3000);
        })();
    </script>
@endpush
