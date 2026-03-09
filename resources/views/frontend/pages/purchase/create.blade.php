@extends('frontend.layouts.app')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        /* Fix Select2 arrow alignment */
        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #888 transparent !important;
            border-width: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #888 transparent transparent transparent !important;
            border-style: solid;
            border-width: 0 !important;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: #495057;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .form-select {
            width: 100%;
            padding: 0 12px;
            border: 1px solid #000;
            border-radius: 4px;
            font-size: 14px;
            background-color: white;
            height: 30px;
            line-height: 30px;
            vertical-align: middle;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .info-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 15px;
        }

        .info-box {
            background: white;
            border: 1px solid #dee2e6;
            padding: 10px;
            border-radius: 4px;
        }

        .info-label {
            display: block;
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .info-input {
            width: 100%;
            padding: 6px 8px;
            border: none;
            background: #f5f5f5;
            font-size: 14px;
            border-radius: 3px;
        }

        .order-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: flex-end;
        }

        .product-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .serial-inputs-wrapper {
            background: #f0f8ff;
            border: 1px solid #b3e0ff;
            padding: 15px;
            border-radius: 4px;
            margin-top: 15px;
            display: none;
            grid-column: 1 / -1;
            position: relative;
            z-index: 2; /* ensure it appears above other card content */
        }

        .serial-inputs-wrapper.show {
            display: block;
        }

        .serial-inputs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
        }

        .serial-input-box {
            display: flex;
            flex-direction: column;
        }

        .serial-input-box label {
            font-size: 12px;
            margin-bottom: 4px;
            color: #0066cc;
            font-weight: 600;
        }

        .serial-input-box input {
            padding: 6px 8px;
            border: 1px solid #0066cc !important;
            border-radius: 3px;
            font-size: 13px;
        }

        .input-field {
            display: flex;
            flex-direction: column;
        }

        .form-input {
            padding: 0 12px;
            border: 1px solid #000;
            border-radius: 4px;
            font-size: 14px;
            height: 30px;
            line-height: 30px;
            display: flex;
            align-items: center;
        }

        .total-box {
            padding: 8px 12px;
            border: 1px solid #000;
            border-radius: 4px;
            background: white;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .total-input {
            flex: 1;
            border: none;
            background: transparent;
            font-size: 14px;
            font-weight: 500;
        }

        .total-input:focus {
            outline: none;
        }

        .button-field {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .add-item-btn {
            background: #198754;
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            font-size: 13px;
            transition: background 0.2s;
        }

        .add-item-btn:hover {
            background: #157347;
        }

        .cart-items {
            margin-top: 20px;
        }

        .cart-item-row {
            background: white;
            border: 1px solid #dee2e6;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 10px;
            display: grid;
            /* columns: product, price, qty, serial/NA, total, actions */
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: center;
        }

        .item-name {
            font-weight: 500;
            color: #333;
        }

        .remove-btn {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
        }

        .remove-btn:hover {
            color: #c82333;
        }

        .summary-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 20px;
            border-radius: 6px;
            margin-top: 20px;
        }

        .summary-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .summary-field {
            display: flex;
            flex-direction: column;
        }

        .summary-label {
            font-weight: 500;
            margin-bottom: 5px;
            font-size: 13px;
            color: #495057;
        }

        .summary-input {
            padding: 0 12px;
            border: 1px solid #000;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            height: 30px;
            line-height: 30px;
            display: flex;
            align-items: center;
        }

        .summary-input:read-only {
            background: #f5f5f5;
            color: #666;
        }

        .submit-btn {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .submit-btn:hover {
            background: #157347;
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .form-message {
            display: none;
            margin-bottom: 15px;
            padding: 10px 12px;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.4;
        }

        .form-message.error {
            display: block;
            background: #fff1f1;
            border: 1px solid #f5c2c7;
            color: #842029;
        }
    </style>

    <form action="{{ route('purchase.store') }}" method="POST" id="purchaseForm">
        @csrf
        <div class="content container-fluid pt-4">
            <!-- Vendor Information Card -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="page-header mb-3">
                        <div class="content-page-header mb-3">
                            <h6>Vendor Information</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="form-label">Select Vendor <span class="text-danger">*</span></label>
                                <select name="vendor_id" id="vendor_id" class="form-select select2" required>
                                    <option value="">-- Select Vendor --</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}"
                                            {{ (string) old('vendor_id', request('vendor_id')) === (string) $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->name }} ({{ $vendor->phone }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="input-block mb-3">
                                <label class="form-label">Purchase Date</label>
                                <input type="date" name="purchase_date" class="form-input" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart Information Card -->
            <div class="card mb-0">
                <div class="card-body">
                    <div id="purchaseFormMessage" class="form-message"></div>
                    <div class="page-header mb-3">
                        <div class="content-page-header mb-3">
                            <h6>Cart Info</h6>
                        </div>
                    </div>

                    <!-- Product Selection Form -->
                    <div class="product-form-item">
                        {{-- <div class="item-header">
                            <span class="item-number">Add Product</span>
                        </div> --}}

                        <div class="form-grid">
                            <!-- Product Selection and Type in same row -->
                            <div class="product-row">
                                <div class="form-field">
                                    <label for="product_select" class="form-label">Product Name *</label>
                                    <select id="product_select" class="form-select select2" data-placeholder="Search product...">
                                        <option value="">-- Select Product --</option>
                                        @foreach ($products as $product)
                                            @php
                                                $latestP = $product->latest_purchase ?? $product->latestPurchase;
                                                $price = $latestP ? $latestP->unit_price : 0;
                                                $isSerial = $product->is_serial ?? true;
                                            @endphp
                                            <option value="{{ $product->id }}" data-price="{{ $price }}"
                                                data-name="{{ $product->name }} - {{ $product->model }}"
                                                data-serial="{{ $isSerial ? '1' : '0' }}">
                                                {{ $product->name }} ({{ $product->model }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-field">
                                    <label for="product_type_select" class="form-label">Purchase Type *</label>
                                    <select id="product_type_select" class="form-select">
                                        <option value="serial">Serial (Individual)</option>
                                        <option value="non_serial">Non-Serial (Bulk)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Order Details Row -->
                            <div class="order-row">
                                <div class="input-field">
                                    <label for="unit_price" class="form-label">Unit Price</label>
                                    <input type="number" id="unit_price" class="form-input" step="0.01" min="0" placeholder="0.00">
                                </div>

                                <div class="input-field">
                                    <label for="qty" class="form-label">Quantity</label>
                                    <input type="number" id="qty" class="form-input" min="0" value="1">
                                </div>

                                <div class="input-field">
                                    <label class="form-label">Total</label>
                                    <input type="number" id="total" class="form-input" readonly>
                                </div>

                                <div class="button-field">
                                    <button type="button" onclick="addToCart()" class="add-item-btn">Add Product</button>
                                </div>
                            </div>

                            <!-- Serial Inputs (shown only for serial type) -->
                            <div class="serial-inputs-wrapper" id="serialInputsWrapper">
                                <div style="margin-bottom: 10px; font-weight: 600; color: #0066cc;">📦 Enter Serial Numbers:</div>
                                <div class="serial-inputs-grid" id="serialInputsGrid"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Items Display -->
                    <div class="cart-items" id="cartItems"></div>

                    <!-- Summary Section -->
                    <div class="summary-section" id="summarySection" style="display: none;">
                        <div class="summary-row">
                            <div class="summary-field">
                                <label class="summary-label">Sub Total</label>
                                <input type="number" id="subTotal" name="subTotal" class="summary-input" readonly value="0.00">
                            </div>
                            <div class="summary-field">
                                <label class="summary-label">Discount</label>
                                <input type="number" id="discount" name="discount" class="summary-input" value="0" step="0.01" min="0">
                            </div>
                            <div class="summary-field">
                                <label class="summary-label">Grand Total</label>
                                <input type="number" id="grandTotal" name="total_price" class="summary-input" readonly value="0.00">
                            </div>
                            <div class="summary-field">
                                <label class="summary-label">Current Payment</label>
                                <input type="number" id="payment" name="payment" class="summary-input" value="0" step="0.01">
                            </div>
                            <div class="summary-field">
                                <label class="summary-label">Payment Method</label>
                                <select id="payment_method" name="payment_method" class="summary-input">
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="card">Card</option>
                                </select>
                            </div>
                            <div class="summary-field">
                                <label class="summary-label">Due Payment</label>
                                <input type="number" id="duePayment" class="summary-input" readonly value="0.00">
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <button type="submit" class="submit-btn">Submit Purchase</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Serial Numbers Modal -->
    <div class="modal fade" id="serialNumbersModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Enter Serial Numbers</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="serial-inputs-container"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal">Done</button>
                </div>
            </div>
        </div>
    </div>

    <!-- scripts moved to bottom stack to ensure jQuery is loaded -->
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.select2').each(function() {
                $(this).select2({
                    width: '100%',
                    placeholder: $(this).data('placeholder') || 'Search...',
                    allowClear: true
                });
            });

            let cartItems = {};
            let itemIndex = 0;
            let currentSerialInputs = {};
            const formMessageBox = $('#purchaseFormMessage');

            function clearFormMessage() {
                formMessageBox.removeClass('error').hide().text('');
            }

            function showFormError(message) {
                formMessageBox.addClass('error').show().text(message);
                const top = formMessageBox.offset()?.top || 0;
                window.scrollTo({ top: Math.max(top - 120, 0), behavior: 'smooth' });
            }

            // Product selection change
            $('#product_select').on('change', function () {
                clearFormMessage();
                let selected = $(this).find(':selected');
                let price = selected.data('price') || 0;
                $('#unit_price').val(parseFloat(price).toFixed(2));
                calculateTotal();
                updateSerialInputs();
            });

            // Purchase type change
            $('#product_type_select').on('change', function () {
                updateSerialInputs();
            });

            // jQuery event handlers for price and qty
            $('#unit_price').on('input change keyup', calculateTotal);
            $('#qty').on('input change keyup', function() {
                calculateTotal();
                updateSerialInputs();
            });

            // Calculate total when price or qty changes (vanilla JS as fallback)
            document.getElementById('unit_price').addEventListener('input', calculateTotal);
            document.getElementById('unit_price').addEventListener('change', calculateTotal);
            document.getElementById('unit_price').addEventListener('keyup', calculateTotal);
            document.getElementById('qty').addEventListener('input', function() {
                calculateTotal();
                updateSerialInputs();
            });
            document.getElementById('qty').addEventListener('change', function() {
                calculateTotal();
                updateSerialInputs();
            });
            document.getElementById('qty').addEventListener('keyup', function() {
                calculateTotal();
                updateSerialInputs();
            });

            function calculateTotal() {
                let price = parseFloat($('#unit_price').val()) || 0;
                let qty = parseInt($('#qty').val()) || 1;
                let total = (price * qty).toFixed(2);
                $('#total').val(total);
                console.log('Total calculated:', price, 'x', qty, '=', total);
            }

            // Initial calculation
            calculateTotal();

            // Update serial input boxes based on type and quantity
            function updateSerialInputs() {
                let typeSelect = $('#product_type_select');
                let isSerial = typeSelect.val() === 'serial';
                let qty = parseInt($('#qty').val()) || 0;
                let wrapper = $('#serialInputsWrapper');
                let grid = $('#serialInputsGrid');

                if (isSerial && qty > 0) {
                    grid.empty();
                    currentSerialInputs = {};
                    
                    for (let i = 0; i < qty; i++) {
                        let inputId = 'serial_' + i;
                        currentSerialInputs[i] = '';
                        grid.append(`
                            <div class="serial-input-box">
                                <label for="${inputId}">Serial #${i + 1}</label>
                                <input type="text" id="${inputId}" class="serial-input" data-idx="${i}" placeholder="Enter serial...">
                            </div>
                        `);
                    }

                    // Attach change event to serial inputs
                    $('.serial-input').on('input', function() {
                        let idx = $(this).data('idx');
                        currentSerialInputs[idx] = $(this).val();
                    });

                    wrapper.addClass('show');
                    console.log('Serial inputs shown for qty:', qty);
                } else {
                    wrapper.removeClass('show');
                    currentSerialInputs = {};
                    console.log('Serial inputs hidden. IsSerial:', isSerial, 'Qty:', qty);
                }
            }

            // Call updateSerialInputs on page load with default qty
            updateSerialInputs();

            function normalizeSerial(serial) {
                return String(serial || '').trim().toLowerCase();
            }

            function collectCartSerials() {
                let serials = [];
                for (let idx in cartItems) {
                    let item = cartItems[idx];
                    if (!item || !item.isSerial) continue;
                    let arr = Array.isArray(item.serials) ? item.serials : Object.values(item.serials || {});
                    for (let s of arr) {
                        let clean = String(s || '').trim();
                        if (clean) serials.push(clean);
                    }
                }
                return serials;
            }

            // Add item to cart (with serial uniqueness check)
            window.addToCart = async function() {
                clearFormMessage();
                let productSelect = $('#product_select');
                let productId = productSelect.val();
                let productName = productSelect.find(':selected').data('name');
                let price = $('#unit_price').val();
                let qty = $('#qty').val();
                let total = $('#total').val();
                let typeSelect = $('#product_type_select');
                let isSerial = typeSelect.val() === 'serial';

                if (!productId) { showFormError('Please select a product.'); return; }
                if (qty <= 0) { showFormError('Quantity must be greater than 0.'); return; }

                // collect serials array and ensure all filled
                let serialArray = [];
                if (isSerial) {
                    for (let i = 0; i < parseInt(qty); i++) {
                        let v = currentSerialInputs[i] || '';
                        v = String(v).trim();
                        if (!v) { showFormError('Please fill all serial number fields.'); return; }
                        serialArray.push(v);
                    }

                    // client-side duplicate check within submitted serials
                    let dup = serialArray.filter((v, i, a) => a.indexOf(v) !== i);
                    if (dup.length > 0) {
                        showFormError('Duplicate serial numbers in the inputs: ' + [...new Set(dup)].join(', '));
                        return;
                    }

                    // client-side duplicate check against existing cart serials
                    let cartSerialSet = new Set(collectCartSerials().map(normalizeSerial));
                    let dupWithCart = serialArray.filter(s => cartSerialSet.has(normalizeSerial(s)));
                    if (dupWithCart.length > 0) {
                        showFormError('These serial numbers are already in cart: ' + [...new Set(dupWithCart)].join(', '));
                        return;
                    }

                    // server-side check: ask inventory if any of these serials already exist
                    try {
                        let res = await fetch('{{ url('/inventory/check-duplicate') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ serials: serialArray })
                        });
                        let data = await res.json();
                        if (data.exists) {
                            let msg = data.message || 'Some serial numbers already exist.';
                            if (data.duplicates && data.duplicates.length) {
                                msg += '\nDuplicates: ' + data.duplicates.join(', ');
                            }
                            showFormError(msg);
                            return;
                        }
                    } catch (err) {
                        console.error('Serial check failed', err);
                        showFormError('Could not validate serial numbers. Please try again.');
                        return;
                    }
                }

                itemIndex++;

                if (!cartItems[itemIndex]) {
                    cartItems[itemIndex] = {
                        productId: productId,
                        productName: productName,
                        price: price,
                        qty: qty,
                        total: total,
                        isSerial: isSerial,
                        serials: isSerial ? Object.values(currentSerialInputs).map(s => String(s).trim()) : []
                    };
                }

                renderCart();

                // Reset form
                productSelect.val('').trigger('change');
                $('#unit_price').val('0.00');
                $('#qty').val(1);
                $('#total').val('0.00');
                $('#product_type_select').val('serial');
                $('#serialInputsWrapper').removeClass('show');
            };

            // Render cart items
            function renderCart() {
                let html = '';
                let subTotal = 0;

                for (let idx in cartItems) {
                    let item = cartItems[idx];
                    let itemTotal = (item.price * item.qty).toFixed(2);
                    subTotal += parseFloat(itemTotal);

                    let serialBadge = '';
                    if (item.isSerial) {
                        serialBadge = `
                            <span class="serial-badge" data-index="${idx}" data-bs-toggle="modal" data-bs-target="#serialNumbersModal" style="cursor: pointer; background: #e7f6ff; color: #0066cc; border: 1px solid #b3e0ff; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                <i class="fas fa-barcode"></i> Serials
                            </span>
                        `;
                    }

                    // determine serial display value: badge if serial, otherwise N/A
                    let serialDisplay = item.isSerial ? serialBadge : 'N/A';
                    html += `
                        <div class="cart-item-row" data-index="${idx}" data-serial="${item.isSerial ? '1' : '0'}">
                            <div class="item-name">
                                <input type="hidden" name="product[]" value="${item.productId}">
                                <input type="hidden" name="product_type[]" value="${item.isSerial ? 'serial' : 'non_serial'}">
                                <input type="hidden" name="qty[]" value="${item.qty}">
                                <input type="hidden" name="unit_price[]" value="${item.price}">
                                ${item.productName}
                            </div>
                            <div style="text-align: center;">${item.price}</div>
                            <div style="text-align: center;">${item.qty}</div>
                            <div style="text-align: center;">${serialDisplay}</div>
                            <div style="text-align: center;">${itemTotal}</div>
                            <div style="text-align: center; display: flex; gap: 10px; align-items: center;">
                                <button type="button" onclick="removeFromCart(${idx})" class="remove-btn" title="Remove">×</button>
                            </div>
                        </div>
                    `;
                }

                // If there are items, show a header row then items
                if (Object.keys(cartItems).length > 0) {
                    const header = `
                        <div class="cart-item-row header-row" style="background: transparent; border: none; font-weight: 600; color: #333;">
                            <div class="item-name">Product</div>
                            <div style="text-align: center;">Unit Price</div>
                            <div style="text-align: center;">Qty</div>
                            <div style="text-align: center;">Serial</div>
                            <div style="text-align: center;">Total</div>
                            <div style="text-align: center;">Actions</div>
                        </div>
                    `;
                    $('#cartItems').html(header + html);
                } else {
                    $('#cartItems').html('');
                }

                // Update summary
                if (Object.keys(cartItems).length > 0) {
                    $('#subTotal').val(subTotal.toFixed(2));
                    updateGrandTotal();
                    updateDuePayment();
                    $('#summarySection').show();
                } else {
                    $('#summarySection').hide();
                }

                // Attach serial badge event listeners
                $(document).off('click', '.serial-badge').on('click', '.serial-badge', function() {
                    currentSerialRowIndex = $(this).data('index');
                    let item = cartItems[currentSerialRowIndex];
                    let container = $('#serial-inputs-container');
                    container.empty();

                    let qtyCount = parseInt(item.qty) || 0;
                    // ensure serials is an array
                    if (!Array.isArray(item.serials)) item.serials = Object.values(item.serials || {});

                    for (let i = 0; i < qtyCount; i++) {
                        let val = item.serials[i] || '';
                        container.append(`
                            <div class="mb-2">
                                <label class="small">Serial ${i + 1}</label>
                                <input type="text" class="form-control serial-modal-input" data-idx="${i}" value="${val}" style="height: 30px !important;">
                            </div>
                        `);
                    }
                });
            }

            // Handle serial inputs
            $(document).on('input', '.serial-modal-input', function() {
                let idx = $(this).data('idx');
                let val = $(this).val();
                if (typeof currentSerialRowIndex !== 'undefined' && cartItems[currentSerialRowIndex]) {
                    if (!Array.isArray(cartItems[currentSerialRowIndex].serials)) {
                        cartItems[currentSerialRowIndex].serials = Object.values(cartItems[currentSerialRowIndex].serials || {});
                    }
                    cartItems[currentSerialRowIndex].serials[idx] = val;
                }
            });

            // Remove from cart
            window.removeFromCart = function(idx) {
                delete cartItems[idx];
                renderCart();
            };

            // Payment change
            $('#payment').on('input change', updateDuePayment);
            $('#discount').on('input change', function() {
                updateGrandTotal();
                updateDuePayment();
            });

            function updateGrandTotal() {
                let subTotal = parseFloat($('#subTotal').val()) || 0;
                let discount = parseFloat($('#discount').val()) || 0;
                if (discount < 0) discount = 0;
                if (discount > subTotal) discount = subTotal;
                let grand = Math.max(0, subTotal - discount);
                $('#grandTotal').val(grand.toFixed(2));
            }

            function updateDuePayment() {
                let subTotal = parseFloat($('#grandTotal').val()) || 0;
                let payment = parseFloat($('#payment').val()) || 0;
                let due = subTotal - payment;
                $('#duePayment').val(Math.max(0, due).toFixed(2));
            }

            // Clear client-side cart state when page is (re)shown (handles bfcache/back navigation and reloads)
            window.addEventListener('pageshow', function(event) {
                cartItems = {};
                itemIndex = 0;
                currentSerialInputs = {};
                if (typeof renderCart === 'function') renderCart();
                $('#product_select').val('').trigger('change');
                $('#unit_price').val('0.00');
                $('#qty').val(1);
                $('#total').val('0.00');
                $('#discount').val('0.00');
                $('#product_type_select').val('serial');
                $('#serialInputsWrapper').removeClass('show');
            });

            // Form submission via AJAX to ensure proper redirect and to clear client-side state
            $('#purchaseForm').on('submit', async function(e) {
                e.preventDefault();
                clearFormMessage();
                const form = this;

                // If cart is empty but a product is selected, treat current selection as the item
                let tempItems = [];
                if (Object.keys(cartItems).length === 0) {
                    let productId = $('#product_select').val();
                    if (!productId) {
                        showFormError('Please add a product to cart or select a product first.');
                        return;
                    }
                    let isSerial = $('#product_type_select').val() === 'serial';
                    let qty = parseInt($('#qty').val()) || 0;
                    let price = $('#unit_price').val();
                    if (qty <= 0) { showFormError('Quantity must be greater than 0.'); return; }

                    // collect serials if serial type
                    let serialsForProduct = {};
                    if (isSerial) {
                        let serialArray = [];
                        for (let i = 0; i < qty; i++) {
                            let v = currentSerialInputs[i] || '';
                            v = String(v).trim();
                            if (!v) { showFormError('Please fill all serial number fields.'); return; }
                            serialArray.push(v);
                        }
                        // client-side duplicate check
                        let dup = serialArray.filter((v, i, a) => a.indexOf(v) !== i);
                        if (dup.length > 0) { showFormError('Duplicate serial numbers in inputs: ' + [...new Set(dup)].join(', ')); return; }

                        // server-side check
                        try {
                            let resCheck = await fetch('{{ url('/inventory/check-duplicate') }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ serials: serialArray })
                            });
                            let chk = await resCheck.json();
                            if (chk.exists) {
                                let msg = chk.message || 'Some serials already exist.';
                                if (chk.duplicates && chk.duplicates.length) msg += '\nDuplicates: ' + chk.duplicates.join(', ');
                                showFormError(msg);
                                return;
                            }
                        } catch (err) {
                            console.error(err);
                            showFormError('Could not validate serial numbers.');
                            return;
                        }

                        serialsForProduct[productId] = serialArray;
                    }

                    tempItems.push({ productId, isSerial, qty, price, serials: serialsForProduct[productId] || [] });
                } else {
                    // use cartItems
                    for (let idx in cartItems) tempItems.push(cartItems[idx]);
                }

                // Final serial validation across all rows before submit
                let allSerials = [];
                for (let item of tempItems) {
                    if (!item.isSerial) continue;
                    let serialsArr = Array.isArray(item.serials) ? item.serials : Object.values(item.serials || {});
                    if (parseInt(item.qty) !== serialsArr.length) {
                        showFormError('Serial count does not match quantity for one of the serial products.');
                        return;
                    }
                    for (let s of serialsArr) {
                        let clean = String(s || '').trim();
                        if (!clean) {
                            showFormError('Serial numbers cannot be empty.');
                            return;
                        }
                        allSerials.push(clean);
                    }
                }

                let normalizedAll = allSerials.map(normalizeSerial);
                let duplicateInPayload = normalizedAll.filter((v, i, a) => a.indexOf(v) !== i);
                if (duplicateInPayload.length > 0) {
                    showFormError('Duplicate serial numbers in this purchase: ' + [...new Set(duplicateInPayload)].join(', '));
                    return;
                }

                // Final DB duplicate check for all serials in this purchase
                if (allSerials.length > 0) {
                    try {
                        let resCheckAll = await fetch('{{ url('/inventory/check-duplicate') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ serials: allSerials })
                        });
                        let chkAll = await resCheckAll.json();
                        if (chkAll.exists) {
                            let msg = chkAll.message || 'Some serials already exist.';
                            if (chkAll.duplicates && chkAll.duplicates.length) msg += '\nDuplicates: ' + chkAll.duplicates.join(', ');
                            showFormError(msg);
                            return;
                        }
                    } catch (err) {
                        console.error(err);
                        showFormError('Could not validate serial numbers.');
                        return;
                    }
                }

                // Build FormData from static form fields only.
                // Dynamic line-item hidden inputs already exist in DOM, but we append from tempItems below.
                // So remove any pre-existing line-item keys to avoid double-submit (qty becomes doubled).
                const fd = new FormData(form);
                fd.delete('product[]');
                fd.delete('product_type[]');
                fd.delete('qty[]');
                fd.delete('unit_price[]');
                for (const key of Array.from(fd.keys())) {
                    if (key.startsWith('serials[')) {
                        fd.delete(key);
                    }
                }
                for (let item of tempItems) {
                    fd.append('product[]', item.productId);
                    fd.append('product_type[]', item.isSerial ? 'serial' : 'non_serial');
                    fd.append('qty[]', item.qty);
                    fd.append('unit_price[]', item.price);
                    if (item.isSerial) {
                        let serialsArr = Array.isArray(item.serials) ? item.serials : Object.values(item.serials || {});
                        for (let s of serialsArr) fd.append(`serials[${item.productId}][]`, s);
                    }
                }

                try {
                    const res = await fetch($(form).attr('action'), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: fd
                    });

                    let data = null;
                    try {
                        data = await res.json();
                    } catch (err) {
                        // Not JSON (could be redirect HTML). If fetch followed a redirect, perform it.
                        if (res.redirected) { window.location.href = res.url; return; }
                    }

                    if (data && data.success) {
                        cartItems = {};
                        itemIndex = 0;
                        currentSerialInputs = {};
                        renderCart();
                        if (data.message) {
                            sessionStorage.setItem('purchase_success_message', data.message);
                        }
                        window.location.href = data.redirect || '{{ route('purchase.index') }}';
                    } else {
                        if (res.redirected) { window.location.href = res.url; return; }
                        showFormError((data && data.message) || 'Error creating purchase');
                    }
                } catch (err) {
                    console.error(err);
                    showFormError('Server error while creating purchase.');
                }
            });
        });
    </script>
@endpush

