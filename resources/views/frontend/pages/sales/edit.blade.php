@extends('frontend.layouts.app')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .sales-edit-card {
            border: 0;
            box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0.75rem;
        }

        .item-row-head {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.6rem 0.5rem;
            margin-bottom: 0.5rem;
        }

        .group-item {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background: #fff;
            padding: 0.5rem;
        }

        .remove-item-btn {
            width: 34px;
            height: 34px;
            padding: 0;
            line-height: 1;
            font-size: 1.1rem;
        }

        .summary-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.75rem;
        }

        @media (max-width: 767.98px) {
            .item-row-head {
                display: none;
            }
        }
    </style>

    <form action="{{ route('sales.update', $sales->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="content container-fluid pt-3">
            <div class="page-header mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">Edit Sale #{{ $sales->order_no }}</h5>
                    <a href="{{ route('sales.index') }}" class="btn btn-primary border btn-sm">Back to Sales</a>
                </div>
            </div>

            {{-- Customer Info --}}
            <div class="card sales-edit-card mb-3">
                <div class="card-body">
                    <h6 class="section-title">Customer Info</h6>
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control p-2" value="{{ $customer->name }}"
                                required>
                        </div>
                        <div class="col-lg-4">
                            <label>Phone <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control p-2" value="{{ $customer->phone }}"
                                required>
                        </div>
                        <div class="col-lg-4">
                            <label>Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control p-2" value="{{ $customer->address }}"
                                required>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cart Info --}}
            <div class="card sales-edit-card mb-0">
                <div class="card-body">
                    <h6 class="section-title">Cart Info</h6>

                    <div class="row item-row-head">
                        <div class="col-md-3"><label>Product Name</label></div>
                        <div class="col-md-2"><label>Unit Price</label></div>
                        <div class="col-md-2"><label>Qty</label></div>
                        <div class="col-md-2"><label>Total</label></div>
                        <div class="col-md-3 text-end"><label>Actions</label></div>
                    </div>

                    <div id="item_container">
                        @foreach ($items as $index => $item)
                            <div class="group-item item{{ $item->product_id }} mt-2" data-itemnumber="{{ $index + 1 }}"
                                id="form-group-item{{ $index + 1 }}">
                                <div class="row align-items-end">
                                    <div class="col-md-3">
                                        <input type="hidden" name="product[]" value="{{ $item->product_id }}">
                                        <select class="form-control d-none" id="product{{ $index + 1 }}" disabled>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}"
                                                    data-price="{{ $product->latestPurchase->unit_price ?? 0 }}"
                                                    {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                    {{ $product->name }}({{ $product->model }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="mb-0 fw-medium">
                                            @foreach ($products as $product)
                                                @if ($product->id == $item->product_id)
                                                    {{ $product->name }}({{ $product->model }})
                                                @endif
                                            @endforeach
                                        </p>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="unit_price[]" class="form-control unit-price"
                                            id="unit_price{{ $index + 1 }}" value="{{ $item->unit_price }}"
                                            onchange="calculateTotal()">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="qty[]"
                                            class="form-control qty qty{{ $item->product_id }}"
                                            id="qty{{ $index + 1 }}" value="{{ $item->qty }}" min="1"
                                            onchange="calculateTotal()">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="total[]" class="form-control total"
                                            id="total{{ $index + 1 }}" value="{{ $item->total_price }}" readonly>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <button type="button" class="btn btn-outline-danger remove-item remove-item-btn"
                                            onclick="removeItem({{ $index + 1 }})">&times;</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- <button type="button" class="btn btn-primary mt-2" onclick="addItem()">Add Product</button> --}}

                    <hr>

                    {{-- Summary Section --}}
                    <div id="summerySection" class="row justify-content-end align-items-end mt-3 g-2 summary-box">
                        <div class="col-md-2">
                            <label>Sub Total</label>
                            <input type="number" id="subTotal" class="form-control" name="subTotal"
                                value="{{ $sales->bill }}" readonly>
                        </div>
                        <div class="col-md-2">
                            <label>Discount</label>
                            <input type="number" id="discount" class="form-control" name="discount"
                                value="{{ $sales->discount }}" step="any" onchange="calculateTotal()">

                        </div>

                        <div class="col-md-2">
                            <label>Grand Total</label>
                            <input type="number" id="grandTotal" class="form-control" name="grandTotal"
                                value="{{ $sales->payble }}" readonly>
                        </div>
                        <div class="col-md-2">
                            <label>Advanced Payment</label>
                            <input type="number" id="advancedPayment" class="form-control" name="advanced_payment"
                                value="{{ $sales->advanced_payment }}" min="0" step="0.01">
                        </div>
                        <div class="col-md-2">
                            <label>Due Payment</label>
                            <input type="number" id="duePayment" class="form-control" name="due_payment"
                                value="{{ $sales->due_payment }}" readonly>
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end gap-2">
                        <a href="{{ route('sales.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-success">Update Sale</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        var itemNumber = {{ count($items) + 1 }};

        function addItem() {
            var html = `
    <div class="group-item mt-2" data-itemnumber="${itemNumber}" id="form-group-item${itemNumber}">
        <div class="row align-items-end">
            <div class="col-md-3">
                <input type="hidden" name="product[]" value="">
                <select class="form-control d-none" id="product${itemNumber}" disabled></select>
                <p class="mb-0 fw-medium">New Product</p>
            </div>
            <div class="col-md-2">
                <input type="number" name="unit_price[]" class="form-control unit-price" id="unit_price${itemNumber}" onchange="calculateTotal()">
            </div>
            <div class="col-md-2">
                <input type="number" name="qty[]" class="form-control qty" id="qty${itemNumber}" min="1" onchange="calculateTotal()">
            </div>
            <div class="col-md-2">
                <input type="number" name="total[]" class="form-control total" id="total${itemNumber}" readonly>
            </div>
            <div class="col-md-3 text-end">
                <button type="button" class="btn btn-outline-danger remove-item remove-item-btn" onclick="removeItem(${itemNumber})">&times;</button>
            </div>
        </div>
    </div>
    `;
            $('#item_container').append(html);
            itemNumber++;
        }

        function removeItem(num) {
            $('#form-group-item' + num).remove();
            calculateTotal();
        }

        function formatNumber(num) {
            if (num % 1 === 0) {
                return num; // integer, no decimals
            } else {
                return num.toFixed(2); // only show decimals if needed
            }
        }

        function calculateTotal() {
            var eles = document.getElementsByClassName('group-item');
            var subTotal = 0;

            for (var i = 0; i < eles.length; i++) {
                var itemNumber = eles[i].dataset.itemnumber;
                var unit_price = parseFloat(document.getElementById('unit_price' + itemNumber).value) || 0;
                var qty = parseFloat(document.getElementById('qty' + itemNumber).value) || 0;
                var totalEle = document.getElementById('total' + itemNumber);

                var total = qty * unit_price;
                totalEle.value = formatNumber(total);

                subTotal += total;
            }

            var discount = parseFloat(document.getElementById('discount').value) || 0;
            if (discount > subTotal) discount = subTotal;
            document.getElementById('discount').value = formatNumber(discount);

            var grandTotal = subTotal - discount;
            document.getElementById('subTotal').value = formatNumber(subTotal);
            document.getElementById('grandTotal').value = formatNumber(grandTotal);

            var advanced = parseFloat(document.getElementById('advancedPayment').value) || 0;
            var due = grandTotal - advanced;
            document.getElementById('duePayment').value = formatNumber(due);
        }


        // Recalculate due when advanced payment changes
        $('#advancedPayment, #discount, .unit-price, .qty').on('input', calculateTotal);

        $(document).ready(function() {
            $('.js-example-basic-single').select2({
                tags: true
            });
        });
    </script>
@endsection

