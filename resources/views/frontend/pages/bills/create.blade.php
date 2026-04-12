@extends('frontend.layouts.app')

@push('styles')
    <script>
        // Initialize sessionStorage to prevent layout.js from triggering reloads
        (function() {
            try {
                if (!sessionStorage.getItem('defaultAttribute')) {
                    var attrs = document.documentElement.attributes;
                    var attrObj = {};
                    Object.entries(attrs).forEach(function(attr) {
                        if (attr[1] && attr[1].nodeName && attr[1].nodeName !== 'undefined') {
                            attrObj[attr[1].nodeName] = attr[1].nodeValue;
                        }
                    });
                    sessionStorage.setItem('defaultAttribute', JSON.stringify(attrObj));
                }
            } catch (e) {
                console.warn('SessionStorage initialization failed:', e);
            }
        })();
    </script>
@endpush

@push('scripts')
    <script>
        // Clear any corrupted sessionStorage that might cause page reloads
        (function() {
            try {
                // Initialize sessionStorage if not present to prevent layout.js reload trigger
                if (!sessionStorage.getItem('defaultAttribute')) {
                    var attrs = document.documentElement.attributes;
                    var attrObj = {};
                    Object.entries(attrs).forEach(function(attr) {
                        if (attr[1] && attr[1].nodeName && attr[1].nodeName !== 'undefined') {
                            attrObj[attr[1].nodeName] = attr[1].nodeValue;
                        }
                    });
                    sessionStorage.setItem('defaultAttribute', JSON.stringify(attrObj));
                }
            } catch (e) {
                console.warn('SessionStorage not available:', e);
            }
        })();
    </script>
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Create New Bill</h4>
                            <div>
                                <a href="{{ route('bills.index') }}" class="btn btn-secondary">
                                    Back
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="billForm" action="{{ route('bills.store') }}" method="POST">
                            @csrf

                            <!-- Bill Basic Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3">Bill Information</h5>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Bill Type *</label>
                                        <select class="form-control" name="bill_type" id="bill_type" required>
                                            <option value="">Select Bill Type</option>
                                            <option value="sale">Sales Bill</option>
                                            <!--<option value="project">Project Bill</option>-->
                                        </select>
                                    </div>
                                </div>

                                <!-- Dynamic Selection Area -->
                                <div class="col-md-6" id="dynamic-selection">
                                    <!-- Will be populated by JavaScript -->
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Reference Number *</label>
                                        <input type="text" class="form-control" name="reference_number"
                                            value="BIL-{{ date('Ymd-His') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Bill Date *</label>
                                        <input type="date" class="form-control" name="bill_date"
                                            value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Work Order</label>
                                        <input type="text" class="form-control" name="work_order_number">
                                    </div>
                                </div>
                            </div>

                            <!-- Client Information Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3 text-primary">Client Information</h5>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Client/Company Name *</label>
                                        <input type="text" class="form-control" id="client_name" name="client_name"
                                            placeholder="Enter client or company name" readonly>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Attention To *</label>
                                        <input type="text" class="form-control" id="attention_to" name="attention_to"
                                            placeholder="Enter contact person name">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Designation *</label>
                                        <input type="text" class="form-control" id="designation" name="designation"
                                            placeholder="Enter contact person designation">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Client Address *</label>
                                        <textarea class="form-control" id="client_address" name="client_address" rows="3"
                                            placeholder="Enter client address" readonly></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Auto-filled Information Section -->
                            <div class="row mb-4 p-2" id="auto-info-section" style="display: none;">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3 text-success">
                                        Auto-filled Information
                                    </h5>
                                </div>

                                <div class="row w-100">
                                    <!-- Sale/Project Information -->
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0" id="info-title">Details</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-3 mb-2">
                                                        <strong>Reference No:</strong> <span id="detail-reference">-</span>
                                                    </div>
                                                    <div class="col-md-3 mb-2">
                                                        <strong>Date:</strong> <span id="detail-date">-</span>
                                                    </div>
                                                    <div class="col-md-3 mb-2">
                                                        <strong>Total Amount:</strong> <span id="detail-amount">-</span>
                                                    </div>
                                                    <div class="col-md-3 mb-2">
                                                        <strong>Due Payment:</strong> <span id="detail-due">-</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bill Items Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">Bill Items</h5>
                                        <div>
                                            <span class="badge bg-info" id="items-count">0 items</span>
                                        </div>
                                    </div>

                                    <div id="items-container">
                                        <div class="text-center p-4" id="no-items-message">
                                            <i class="fas fa-shopping-cart fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">Select a sale or project to auto-fill items</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Totals Section -->
                            <div class="row mb-4">
                                <div class="col-md-6 offset-md-6">
                                    <input type="hidden" id="total_amount" name="total_amount" value="0">
                                    <input type="hidden" id="subtotal" name="subtotal" value="0">
                                </div>
                            </div>

                            <!-- Terms and Conditions Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3">Terms and Conditions</h5>
                                    <div class="form-group">
                                        <label class="form-label">Custom Terms & Conditions *</label>
                                        <textarea class="form-control" name="terms_conditions" id="terms_conditions" rows="5"
                                            placeholder="Enter your custom terms and conditions here..." required></textarea>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="use_default_terms">
                                        <label class="form-check-label" for="use_default_terms">
                                            Use default terms and conditions
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Subject Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3">Bill Subject</h5>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Bill Subject *</label>
                                        <input type="text" class="form-control" name="subject"
                                            value="Bill for Supplying of Products/Services" required
                                            placeholder="Enter bill subject">
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Details Selection Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3">Bank Details</h5>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Select Bank Account *</label>
                                        <select class="form-control" name="bank_detail_id" id="bank_detail_id" required>
                                            <option value="">Select Bank Account</option>
                                            @foreach ($bankDetails as $bank)
                                                <option value="{{ $bank->id }}"
                                                    {{ $bank->is_default ? 'selected' : '' }}>
                                                    {{ $bank->bank_name }} - {{ $bank->account_name }}
                                                    ({{ $bank->account_number }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Bank Details Preview -->
                                <div class="col-12 mt-3">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Selected Bank Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row" id="bank-details-preview">
                                                <div class="col-md-3">
                                                    <strong>Account Name:</strong>
                                                    <span id="preview-account-name">-</span>
                                                </div>
                                                <div class="col-md-3">
                                                    <strong>Bank Name:</strong>
                                                    <span id="preview-bank-name">-</span>
                                                </div>
                                                <div class="col-md-3">
                                                    <strong>Branch:</strong>
                                                    <span id="preview-branch">-</span>
                                                </div>
                                                <div class="col-md-3">
                                                    <strong>Account No:</strong>
                                                    <span id="preview-account-number">-</span>
                                                </div>
                                                <div class="col-md-3 mt-2">
                                                    <strong>Account Type:</strong>
                                                    <span id="preview-account-type">-</span>
                                                </div>
                                                <div class="col-md-3 mt-2">
                                                    <strong>Routing No:</strong>
                                                    <span id="preview-routing-number">-</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Company Details Selection Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="border-bottom pb-2 mb-3">Company & Signatory Details</h5>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Select Company *</label>
                                        <select class="form-control" name="company_detail_id" id="company_detail_id"
                                            required>
                                            <option value="">Select Company</option>
                                            @foreach ($companyDetails as $company)
                                                <option value="{{ $company->id }}"
                                                    {{ $company->is_default ? 'selected' : '' }}>
                                                    {{ $company->name }} - {{ $company->signatory_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Company Details Preview -->
                                <div class="col-12 mt-3">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Selected Company Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row" id="company-details-preview">
                                                <div class="col-md-4">
                                                    <strong>Company Name:</strong>
                                                    <span id="preview-company-name">-</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Signatory:</strong>
                                                    <span id="preview-signatory-name">-</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Designation:</strong>
                                                    <span id="preview-signatory-designation">-</span>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <strong>Phone:</strong>
                                                    <span id="preview-company-phone">-</span>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <strong>Email:</strong>
                                                    <span id="preview-company-email">-</span>
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                    <strong>Website:</strong>
                                                    <span id="preview-company-website">-</span>
                                                </div>
                                                <div class="col-12 mt-2">
                                                    <strong>Address:</strong>
                                                    <span id="preview-company-address">-</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            Generate Bill
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden fields to store selected data -->
                            <input type="hidden" name="selected_sale_id" id="selected_sale_id">
                            <input type="hidden" name="selected_project_id" id="selected_project_id">
                        </form>

                        <script>
                            (function() {
                                const bankDetails = @json($bankDetails);
                                const companyDetails = @json($companyDetails);

                                const billTypeSelect = document.getElementById('bill_type');
                                const dynamicSelection = document.getElementById('dynamic-selection');
                                const autoInfoSection = document.getElementById('auto-info-section');
                                const itemsContainer = document.getElementById('items-container');
                                const noItemsMessage = document.getElementById('no-items-message');
                                const useDefaultTerms = document.getElementById('use_default_terms');
                                const termsTextarea = document.getElementById('terms_conditions');
                                const billForm = document.getElementById('billForm');
                                const bankSelect = document.getElementById('bank_detail_id');
                                const companySelect = document.getElementById('company_detail_id');

                                const defaultTerms = ` The products come with a 1-year limited warranty. Please note that the warranty does not cover physical damage or burn cases.
The delivered products & accessories will not be changeable after use.
 The party will pay by Cash/ an account Payee Cheque/DD/Pay Order in favor of our company with a work order.
Govt. VAT & TAX: Prices are including of all kinds of TAX & VAT as per government rule.`;

                                termsTextarea.value = defaultTerms;

                                let loadedSalesData = null;
                                let loadedProjectsData = null;
                                let formSubmitted = false;

                                // ── Previews ──────────────────────────────────────────────────────────────
                                updateBankPreview();
                                updateCompanyPreview();
                                bankSelect.addEventListener('change', updateBankPreview);
                                companySelect.addEventListener('change', updateCompanyPreview);

                                function updateBankPreview() {
                                    const b = bankDetails.find(x => x.id == bankSelect.value);
                                    document.getElementById('preview-account-name').textContent = b?.account_name ?? '-';
                                    document.getElementById('preview-bank-name').textContent = b?.bank_name ?? '-';
                                    document.getElementById('preview-branch').textContent = b?.branch ?? '-';
                                    document.getElementById('preview-account-number').textContent = b?.account_number ?? '-';
                                    document.getElementById('preview-account-type').textContent = b?.account_type ?? '-';
                                    document.getElementById('preview-routing-number').textContent = b?.routing_number ?? '-';
                                }

                                function updateCompanyPreview() {
                                    const c = companyDetails.find(x => x.id == companySelect.value);
                                    document.getElementById('preview-company-name').textContent = c?.name ?? '-';
                                    document.getElementById('preview-signatory-name').textContent = c?.signatory_name ?? '-';
                                    document.getElementById('preview-signatory-designation').textContent = c?.signatory_designation ?? '-';
                                    document.getElementById('preview-company-phone').textContent = c?.phone ?? '-';
                                    document.getElementById('preview-company-email').textContent = c?.email ?? '-';
                                    document.getElementById('preview-company-website').textContent = c?.website ?? '-';
                                    document.getElementById('preview-company-address').textContent = c?.address ?? '-';
                                }

                                // ── Bill type ─────────────────────────────────────────────────────────────
                                billTypeSelect.addEventListener('change', function() {
                                    dynamicSelection.innerHTML = '';
                                    autoInfoSection.style.display = 'none';
                                    clearItems();
                                    document.getElementById('selected_sale_id').value = '';
                                    document.getElementById('selected_project_id').value = '';
                                    if (this.value === 'sale') showSalesSelection();
                                    else if (this.value === 'project') showProjectsSelection();
                                });

                                useDefaultTerms.addEventListener('change', function() {
                                    termsTextarea.value = this.checked ? defaultTerms : '';
                                });

                                // ── Sales ─────────────────────────────────────────────────────────────────
                                function showSalesSelection() {
                                    dynamicSelection.innerHTML = `
            <div class="form-group">
                <label class="form-label">Select Sale *</label>
                <select class="form-control" name="sale_id" id="sale_select" required>
                    <option value="">Loading sales…</option>
                </select>
            </div>`;

                                    if (loadedSalesData) {
                                        populateSalesSelect(loadedSalesData);
                                        return;
                                    }

                                    fetch('/bills/get-sales', {
                                            headers: {
                                                'X-Requested-With': 'XMLHttpRequest'
                                            }
                                        })
                                        .then(r => {
                                            if (!r.ok) throw new Error('HTTP ' + r.status);
                                            return r.json();
                                        })
                                        .then(data => {
                                            loadedSalesData = data;
                                            populateSalesSelect(data);
                                        })
                                        .catch(err => {
                                            console.error('Error loading sales:', err);
                                            const sel = document.getElementById('sale_select');
                                            if (sel) sel.innerHTML = '<option value="">Error loading sales</option>';
                                        });
                                }

                                function populateSalesSelect(data) {
                                    const select = document.getElementById('sale_select');
                                    if (!select) return;

                                    const invSales = (data.sales || []).filter(s => s.order_no?.startsWith('INV-'));

                                    if (!invSales.length) {
                                        select.innerHTML = '<option value="">No invoice sales found</option>';
                                        return;
                                    }

                                    select.innerHTML = '<option value="">Select a Sale</option>';
                                    invSales.forEach(s => {
                                        const name = s.customer?.name ?? 'Unknown Customer';
                                        select.innerHTML += `<option value="${s.id}">${s.order_no} - ${name}</option>`;
                                    });

                                    select.addEventListener('change', function() {
                                        const sale = invSales.find(s => s.id == this.value);
                                        if (sale) autoFillSaleData(sale);
                                        else {
                                            autoInfoSection.style.display = 'none';
                                            clearItems();
                                        }
                                    });
                                }

                                // ── Projects ──────────────────────────────────────────────────────────────
                                function showProjectsSelection() {
                                    dynamicSelection.innerHTML = `
            <div class="form-group">
                <label class="form-label">Select Project *</label>
                <select class="form-control" name="project_id" id="project_select" required>
                    <option value="">Loading projects…</option>
                </select>
            </div>`;

                                    if (loadedProjectsData) {
                                        populateProjectsSelect(loadedProjectsData);
                                        return;
                                    }

                                    fetch('/bills/get-projects', {
                                            headers: {
                                                'X-Requested-With': 'XMLHttpRequest'
                                            }
                                        })
                                        .then(r => {
                                            if (!r.ok) throw new Error('HTTP ' + r.status);
                                            return r.json();
                                        })
                                        .then(data => {
                                            loadedProjectsData = data;
                                            populateProjectsSelect(data);
                                        })
                                        .catch(err => {
                                            console.error('Error loading projects:', err);
                                            const sel = document.getElementById('project_select');
                                            if (sel) sel.innerHTML = '<option value="">Error loading projects</option>';
                                        });
                                }

                                function populateProjectsSelect(data) {
                                    const select = document.getElementById('project_select');
                                    if (!select) return;

                                    const projects = data.projects || [];
                                    if (!projects.length) {
                                        select.innerHTML = '<option value="">No projects found</option>';
                                        return;
                                    }

                                    select.innerHTML = '<option value="">Select a Project</option>';
                                    projects.forEach(p => {
                                        const client = p.client?.name ?? p.client_name ?? 'Unknown Client';
                                        select.innerHTML += `<option value="${p.id}">${p.name} - ${client}</option>`;
                                    });

                                    select.addEventListener('change', function() {
                                        const project = projects.find(p => p.id == this.value);
                                        if (project) autoFillProjectData(project);
                                        else {
                                            autoInfoSection.style.display = 'none';
                                            clearItems();
                                        }
                                    });
                                }

                                // ── Auto-fill ─────────────────────────────────────────────────────────────
                                function autoFillSaleData(sale) {
                                    document.getElementById('selected_sale_id').value = sale.id;
                                    document.getElementById('selected_project_id').value = '';
                                    if (sale.customer) {
                                        document.getElementById('client_name').value = sale.customer.name ?? '';
                                        document.getElementById('client_address').value = sale.customer.address ?? '';
                                    }
                                    document.getElementById('info-title').textContent = 'Sale Information';
                                    document.getElementById('detail-reference').textContent = sale.order_no ?? 'N/A';
                                    document.getElementById('detail-date').textContent = sale.date ?? 'N/A';
                                    document.getElementById('detail-amount').textContent = parseFloat(sale.total_amount ?? 0).toFixed(2);
                                    document.getElementById('detail-due').textContent = parseFloat(sale.due_payment ?? 0).toFixed(2);
                                    autoInfoSection.style.display = 'block';
                                    populateItems(sale.items || []);
                                }

                                function autoFillProjectData(project) {
                                    document.getElementById('selected_project_id').value = project.id;
                                    document.getElementById('selected_sale_id').value = '';
                                    if (project.client) {
                                        document.getElementById('client_name').value = project.client.name ?? '';
                                        document.getElementById('client_address').value = project.client.address ?? '';
                                    }
                                    document.getElementById('info-title').textContent = 'Project Information';
                                    document.getElementById('detail-reference').textContent = project.reference ?? project.name ?? 'N/A';
                                    document.getElementById('detail-date').textContent = project.date ?? 'N/A';
                                    document.getElementById('detail-amount').textContent = parseFloat(project.total_amount ?? 0).toFixed(2);
                                    document.getElementById('detail-due').textContent = parseFloat(project.due_payment ?? 0).toFixed(2);
                                    autoInfoSection.style.display = 'block';
                                    populateItems(project.items || []);
                                }

                                // ── Items ─────────────────────────────────────────────────────────────────
                                function populateItems(items) {
                                    noItemsMessage.style.display = 'none';
                                    itemsContainer.innerHTML = '';
                                    items.forEach((item, index) => {
                                        const total = parseFloat(item.total ?? ((item.quantity ?? 0) * (item.unit_price ?? 0)))
                                            .toFixed(2);
                                        itemsContainer.innerHTML += `
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Item Description *</label>
                                    <textarea class="form-control" name="items[${index}][description]" rows="4" required readonly>${item.description ?? item.name ?? ''}</textarea>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Quantity *</label>
                                    <input type="number" class="form-control" name="items[${index}][quantity]" value="${item.quantity ?? 1}" min="1" required readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Unit</label>
                                    <input type="text" class="form-control" name="items[${index}][unit]" value="${item.unit ?? 'Piece'}" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Unit Price *</label>
                                    <input type="number" class="form-control" name="items[${index}][unit_price]" value="${item.unit_price ?? item.price ?? 0}" step="0.01" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Total</label>
                                    <input type="text" class="form-control" value="${total}" readonly>
                                    <input type="hidden" name="items[${index}][total]" value="${total}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
                                    });
                                    document.getElementById('items-count').textContent = items.length + ' item(s)';
                                    updateTotals(items);
                                }

                                function clearItems() {
                                    itemsContainer.innerHTML = '';
                                    noItemsMessage.style.display = 'block';
                                    document.getElementById('items-count').textContent = '0 items';
                                    updateTotals([]);
                                }

                                function updateTotals(items) {
                                    const subtotal = items.reduce((sum, item) => sum + parseFloat(item.total ?? 0), 0);
                                    document.getElementById('subtotal').value = subtotal;
                                    document.getElementById('total_amount').value = subtotal;
                                }

                                // ── Form submit ───────────────────────────────────────────────────────────
                                // Prevent ALL native form submissions
                                billForm.addEventListener('submit', function(e) {
                                    e.preventDefault();
                                    return false;
                                });

                                // Handle via button click only
                                document.querySelector('#billForm button[type="submit"]').addEventListener('click', function() {
                                    if (formSubmitted) return;

                                    const checks = [
                                        [!billTypeSelect.value, 'Please select a bill type'],
                                        [!document.getElementById('client_name').value.trim(),
                                            'Please enter client/company name'
                                        ],
                                        [!document.getElementById('client_address').value.trim(),
                                            'Please enter client address'
                                        ],
                                        [!document.getElementById('terms_conditions').value.trim(),
                                            'Please enter terms and conditions'
                                        ],
                                        [!bankSelect.value, 'Please select a bank account'],
                                        [!companySelect.value, 'Please select a company'],
                                    ];
                                    for (const [fail, msg] of checks) {
                                        if (fail) {
                                            alert(msg);
                                            return;
                                        }
                                    }

                                    formSubmitted = true;
                                    const btn = this;
                                    const originalText = btn.innerHTML;
                                    btn.disabled = true;
                                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF…';

                                    fetch(billForm.action, {
                                            method: 'POST',
                                            body: new FormData(billForm),
                                            headers: {
                                                'X-Requested-With': 'XMLHttpRequest',
                                                'Accept': 'application/json, application/pdf',
                                            },
                                        })
                                        .then(response => {
                                            if (response.status === 422) {
                                                return response.json().then(data => {
                                                    const msgs = Object.values(data.errors ?? {}).flat().join('\n');
                                                    throw new Error('Validation errors:\n' + msgs);
                                                });
                                            }
                                            if (!response.ok) throw new Error('Server error: ' + response.status);

                                            const ct = response.headers.get('content-type') ?? '';
                                            if (!ct.includes('application/pdf'))
                                                throw new Error('Server did not return a PDF. Check server logs.');

                                            return response.blob().then(blob => {
                                                const url = URL.createObjectURL(blob);
                                                const a = document.createElement('a');
                                                a.style.display = 'none';
                                                a.href = url;
                                                const match = (response.headers.get('content-disposition') ?? '').match(
                                                    /filename="(.+?)"/);
                                                a.download = match ? match[1] : 'bill.pdf';
                                                document.body.appendChild(a);
                                                a.click();
                                                setTimeout(() => {
                                                    URL.revokeObjectURL(url);
                                                    a.remove();
                                                }, 200);
                                                alert('PDF downloaded successfully!');
                                            });
                                        })
                                        .catch(err => {
                                            console.error(err);
                                            alert(err.message);
                                        })
                                        .finally(() => {
                                            btn.disabled = false;
                                            btn.innerHTML = originalText;
                                            setTimeout(() => {
                                                formSubmitted = false;
                                            }, 3000);
                                        });
                                });

                            }()); // immediately-invoked — no DOMContentLoaded, no global flags
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
