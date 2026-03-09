<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log, Mail};
use App\Models\{Customer, CompanyDetail, DailySale, Inventory, InventoryItem, Payment, Product, Project, Sale, SalesItem, SalesItemSerial, Service, User};
use App\Mail\CreateSalesMail;
use App\Http\Controllers\Controller;
use Input;
use Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Twilio\Rest\Client;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'client', 'salesBy']);

        if ($request->from != "" && $request->to != "") {
            $from = date('Y-m-d 00:00:00', strtotime($request->from));
            $to = date('Y-m-d 23:59:59', strtotime($request->to));
            $query = $query->whereBetween('sales.created_at', [$from, $to]);
        }

        if ($request->filled('order_no')) {
            $query = $query->where('sales.order_no', 'like', '%' . $request->order_no . '%');
        }

        if ($request->filled('name')) {
            $name = $request->name;
            $query = $query->where(function ($subQuery) use ($name) {
                $subQuery->whereHas('customer', function ($customerQuery) use ($name) {
                    $customerQuery->where('name', 'like', '%' . $name . '%');
                })->orWhereHas('client', function ($clientQuery) use ($name) {
                    $clientQuery->where('name', 'like', '%' . $name . '%');
                });
            });
        }

        if ($request->filled('mobile')) {
            $mobile = $request->mobile;
            $query = $query->where(function ($subQuery) use ($mobile) {
                $subQuery->whereHas('customer', function ($customerQuery) use ($mobile) {
                    $customerQuery->where('phone', 'like', '%' . $mobile . '%');
                })->orWhereHas('client', function ($clientQuery) use ($mobile) {
                    $clientQuery->where('phone', 'like', '%' . $mobile . '%');
                });
            });
        }

        $services = $query->orderBy('id', 'desc')->get();

        $customerGroups = $services
            ->groupBy(function ($sale) {
                return $sale->customer_id ?: 'unknown';
            })
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'customer_id' => $first?->customer_id,
                    'customer_name' => $first?->customer->name ?? ($first?->client->name ?? 'Unknown Customer'),
                    'customer_phone' => $first?->customer->phone ?? ($first?->client->phone ?? ''),
                    'sales' => $group->sortByDesc('created_at')->values(),
                    'total_bill' => (float) $group->sum('bill'),
                    'total_payable' => (float) $group->sum('payble'),
                    'total_paid' => (float) $group->sum('advanced_payment'),
                    'total_due' => (float) $group->sum('due_payment'),
                ];
            })
            ->sortByDesc('total_due')
            ->values();


        $users = lib_salesMan();
        if ($request->search_for == 'pdf') {
            // return view('pdf.sales',compact('services','request'));
            $pdf = Pdf::loadView('pdf.sales', compact('services', 'request'))
                ->setPaper('A4', 'portrait');
            return $pdf->download('Sales.pdf');
        }


        //Report
        $todaysRevenue = Service::whereDate('created_at', Carbon::today())->where('status', '1')->sum('bill');
        $thisWeeksRevenue = Service::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('status', '1')->sum('bill');
        $thisMonthsRevenue = Service::whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->where('status', '1')->sum('bill');
        $thisYearsRevenue = Service::whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->where('status', '1')->sum('bill');
        $totalServiceDues = Service::where('status', '1')->where('due_amount', '>', 0)->sum('due_amount');

        $todaysSalesRevenue = Sale::whereDate('created_at', Carbon::today())->where('status', '1')->sum('bill');
        $thisWeeksSalesRevenue = Sale::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('status', '1')->sum('bill');
        $thisMonthsSalesRevenue = Sale::whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->where('status', '1')->sum('bill');
        $thisYearsSalesRevenue = Sale::whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->where('status', '1')->sum('bill');
        $totalSalesDues = 0;

        $todaysDailySalesRevenue = DailySale::whereDate('date', Carbon::today())->where('status', '1')->sum('total_amount');
        $thisWeeksDailySalesRevenue = DailySale::whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('status', '1')->sum('total_amount');
        $thisMonthsDailySalesRevenue = DailySale::whereBetween('date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->where('status', '1')->sum('total_amount');
        $thisYearsDailySalesRevenue = DailySale::whereBetween('date', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->where('status', '1')->sum('total_amount');

        $monthlyRevenue = Service::selectRaw('MONTH(created_at) as month, SUM(bill) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', '1')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->mapWithKeys(function ($total, $month) {
                $monthName = Carbon::createFromFormat('m', $month)->format('M');
                return [$monthName => $total];
            });

        $yearlyRevenue = Service::selectRaw('YEAR(created_at) as year, SUM(bill) as total')
            ->whereRaw('YEAR(created_at) >= YEAR(CURDATE()) - 9')
            ->where('status', '1')
            ->groupBy('year')
            ->pluck('total', 'year');


        return view('frontend.pages.sales.index', compact('services', 'customerGroups', 'request', 'users', 'todaysRevenue', 'thisWeeksRevenue', 'thisMonthsRevenue', 'thisYearsRevenue', 'monthlyRevenue', 'yearlyRevenue', 'todaysSalesRevenue', 'thisWeeksSalesRevenue', 'thisMonthsSalesRevenue', 'thisYearsSalesRevenue', 'totalServiceDues', 'totalSalesDues', 'todaysDailySalesRevenue', 'thisWeeksDailySalesRevenue', 'thisMonthsDailySalesRevenue', 'thisYearsDailySalesRevenue'));
    }

    public function warrantyCheck(Request $request)
    {
        $query = SalesItem::with(['product', 'sale.customer', 'sale.client'])
            ->whereHas('sale');

        if ($request->filled('order_no')) {
            $orderNo = trim((string) $request->order_no);
            $query->whereHas('sale', function ($saleQuery) use ($orderNo) {
                $saleQuery->where('order_no', 'like', '%' . $orderNo . '%');
            });
        }

        if ($request->filled('name')) {
            $name = trim((string) $request->name);
            $query->whereHas('sale', function ($saleQuery) use ($name) {
                $saleQuery->where(function ($subQuery) use ($name) {
                    $subQuery->whereHas('customer', function ($customerQuery) use ($name) {
                        $customerQuery->where('name', 'like', '%' . $name . '%');
                    })->orWhereHas('client', function ($clientQuery) use ($name) {
                        $clientQuery->where('name', 'like', '%' . $name . '%');
                    });
                });
            });
        }

        if ($request->filled('mobile')) {
            $mobile = trim((string) $request->mobile);
            $query->whereHas('sale', function ($saleQuery) use ($mobile) {
                $saleQuery->where(function ($subQuery) use ($mobile) {
                    $subQuery->whereHas('customer', function ($customerQuery) use ($mobile) {
                        $customerQuery->where('phone', 'like', '%' . $mobile . '%');
                    })->orWhereHas('client', function ($clientQuery) use ($mobile) {
                        $clientQuery->where('phone', 'like', '%' . $mobile . '%');
                    });
                });
            });
        }

        if ($request->filled('product')) {
            $product = trim((string) $request->product);
            $query->whereHas('product', function ($productQuery) use ($product) {
                $productQuery->where(function ($subQuery) use ($product) {
                    $subQuery->where('name', 'like', '%' . $product . '%')
                        ->orWhere('model', 'like', '%' . $product . '%');
                });
            });
        }

        $warrantyItems = $query->latest('id')
            ->paginate(50)
            ->appends($request->query());

        return view('frontend.pages.sales.warranty-check', compact('warrantyItems', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::get();
        $products = Product::with(['latestPurchase', 'inventory', 'category', 'brand'])->where('status', '1')->get();
        $existingClients = Customer::select('id', 'name', 'phone', 'address')->get();
        return view('frontend.pages.sales.create', compact('products', 'users', 'existingClients'));
    }

    /**
     * Get available serial numbers for a product
     */
    public function getSerialNumbers($productId)
    {
        // Get only available serial numbers that actually have a serial_number or barcode_data
        $serialNumbers = InventoryItem::where('product_id', $productId)
            ->whereIn('unit_status', ['in_stock', 'In Stock', 'available'])
            ->where(function ($query) {
                $query->whereNotNull('serial_number')
                      ->where('serial_number', '!=', '')
                      ->orWhere(function ($q) {
                          $q->whereNotNull('barcode_data')
                            ->where('barcode_data', '!=', '');
                      });
            })
            ->select('id', 'serial_number', 'barcode_data', 'unit_status')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $serialNumbers,
            'count' => $serialNumbers->count(),
            'has_serials' => $serialNumbers->count() > 0
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'client_type' => 'required|in:new,existing',
            'existing_client_id' => 'nullable|required_if:client_type,existing|exists:customers,id',
            'name' => 'nullable|required_if:client_type,new|string',
            'phone' => 'nullable|required_if:client_type,new|string',
            'address' => 'nullable|required_if:client_type,new|string',
            'product' => 'required|array',
            'product.*' => 'required|integer|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:1',
            'serial_numbers' => 'nullable|array',
            'serial_numbers.*' => 'nullable|array',
            'subTotal' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'grandTotal' => 'required|numeric|min:0',
            'advanced_payment' => 'nullable|numeric|min:0',
            'duePayment' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Handle customer logic based on client_type
            if ($validated['client_type'] === 'new') {
                // Create new customer
                $customer = Customer::create([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'] ?? null,
                ]);
            } else {
                // Use existing customer
                $customer = Customer::findOrFail($validated['existing_client_id']);
            }

            // Get warranties for products
            $warranties = Product::whereIn('id', $validated['product'])->pluck('warranty', 'id');

            // Calculate total bill from form data
            $totalBill = $validated['subTotal']; // Use the calculated subtotal from form

            // Calculate discount (ensure it's not greater than total bill)
            $discount = $validated['discount'] ?? 0;
            if ($discount > $totalBill) {
                $discount = $totalBill;
            }

            // Calculate payable amount
            $payble = $validated['grandTotal']; // Use grand total from form

            // Handle payments
            $advancedPayment = $validated['advanced_payment'] ?? 0;
            $duePayment = $validated['duePayment'] ?? 0;

            // Ensure advanced payment doesn't exceed payable amount
            if ($advancedPayment > $payble) {
                $advancedPayment = $payble;
                $duePayment = 0;
            }

            // Determine payment status
            if ($duePayment <= 0) {
                $status = 'paid';
            } elseif ($advancedPayment > 0) {
                $status = 'partial';
            } else {
                $status = 'credit';
            }

            // Generate invoice number using your existing format
            $invoiceNumber = 'INV-' . strtoupper(uniqid());

            // Create sale record
            $sale = Sale::create([
                'order_no' => $invoiceNumber,
                'customer_id' => $customer->id,
                'product_id' => $validated['product'][0], // First product as main product
                'qty' => array_sum($validated['qty']), // Total quantity
                'total' => $totalBill,
                'payble' => $payble,
                'bill' => $totalBill,
                'discount' => $discount,
                'advanced_payment' => $advancedPayment,
                'due_payment' => $duePayment,
                'sales_by' => auth()->id(),
                'status' => $status,
            ]);

            // Create sale items and update inventory
            $totalSalePrice = 0;
            $serialNumbers = $request->serial_numbers ?? [];

            foreach ($validated['product'] as $index => $productId) {
                $qty = $validated['qty'][$index];
                $unitPrice = $validated['unit_price'][$index];
                $total = $unitPrice * $qty;
                $totalSalePrice += $total;

                // Get purchase price for profit calculation
                $product = Product::find($productId);
                $purchasePrice = 0;
                if ($product->latestPurchase) {
                    $purchasePrice = $product->latestPurchase->unit_price ?? 0;
                }

                // Calculate profit for this item
                $profitPerUnit = $unitPrice - $purchasePrice;
                $itemProfit = $profitPerUnit * $qty;

                // Get serial numbers for this product (if any)
                $productSerials = $serialNumbers[$index] ?? [];
                $serialNumbersJson = !empty($productSerials) ? json_encode($productSerials) : null;

                // Create Sale Item with warranty
                $salesItem = SalesItem::create([
                    'order_id' => $sale->id,
                    'product_id' => $productId,
                    'unit_price' => $unitPrice,
                    'qty' => $qty,
                    'total_price' => $total,
                    'warranty' => $warranties[$productId] ?? 0,
                    'purchase_price' => $purchasePrice,
                    'profit' => $itemProfit,
                    'serial_numbers' => $serialNumbersJson,
                ]);

                // If serial numbers are provided, link them to the sale
                if (!empty($productSerials)) {
                    foreach ($productSerials as $serialNumber) {
                        // Find inventory item by serial number
                        $inventoryItem = InventoryItem::where('serial_number', $serialNumber)
                            ->where('product_id', $productId)
                            ->first();

                        if ($inventoryItem) {
                            // Check if already sold
                            if ($inventoryItem->unit_status !== 'in_stock' && $inventoryItem->unit_status !== 'In Stock' && $inventoryItem->unit_status !== 'available') {
                                throw new \Exception("Serial number {$serialNumber} is already sold or not available.");
                            }

                            // Create sales_item_serial record
                            SalesItemSerial::create([
                                'sales_item_id' => $salesItem->id,
                                'inventory_item_id' => $inventoryItem->id,
                                'serial_number' => $serialNumber,
                            ]);

                            // Mark inventory item as sold
                            $inventoryItem->update([
                                'unit_status' => 'sold',
                            ]);
                        } else {
                            throw new \Exception("Inventory item with serial number {$serialNumber} not found.");
                        }
                    }
                }

                // Update inventory
                $inventory = Inventory::where('product_id', $productId)->first();
                if ($inventory) {
                    // Check stock availability
                    if ($inventory->current_stock < $qty) {
                        throw new \Exception("Insufficient stock for product: {$product->name}. Available: {$inventory->current_stock}, Requested: {$qty}");
                    }

                    $inventory->decrement('current_stock', $qty);
                } else {
                    throw new \Exception("Inventory not found for product ID: {$productId}");
                }
            }


            DB::commit();

            // Return to sales index page after successful sale
            return redirect()->route('sales.index')
                ->with('success', 'Sale created successfully! Invoice #' . $invoiceNumber);

        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error
            \Log::error('Sale creation failed: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with(['error' => 'Failed to create sale: ' . $e->getMessage()]);
        }
    }


    private function getPaymentStatus($advancedPayment, $payble)
    {
        if ($advancedPayment == 0) {
            return 'pending';
        } elseif ($advancedPayment > 0 && $advancedPayment < $payble) {
            return 'partial';
        } elseif ($advancedPayment >= $payble) {
            return 'paid';
        }

        return 'pending';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sale = Sale::with([
            'customer',
            'client',
            'salesBy',
            'items.product',
        ])->findOrFail($id);

        $payments = Payment::where('payment_for', 2)
            ->where('sale_id', $sale->id)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $customer = $sale->customer ?? $sale->client;

        return view('frontend.pages.sales.show', compact('sale', 'customer', 'payments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sales = Sale::join('customers', 'customers.id', '=', 'sales.customer_id')
            ->where('sales.id', $id)
            ->select('sales.*')
            ->first();
        if (!$sales)
            abort(404);
        $users = User::get();
        $products = Product::where('status', '1')->get();

        $customer = Customer::where('id', $sales->customer_id)->first();
        if (!$customer)
            abort(404);

        $items = SalesItem::where('order_id', $sales->id)->get();

        return view('frontend.pages.sales.edit', compact('sales', 'products', 'items', 'customer'));
    }


    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'nullable|string',
            'product' => 'required|array',
            'product.*' => 'required|integer|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:1',
            'discount' => 'nullable|numeric|min:0',
            'advanced_payment' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {

            // FirstOrCreate customer
            $customer = Customer::firstOrCreate(
                ['name' => $validated['name'], 'phone' => $validated['phone']],
                ['address' => $validated['address'] ?? null]
            );

            // Fetch sale
            $sale = Sale::where('id', $id)->first();
            if (!$sale)
                return redirect()->back()->with(['error' => 'Sale not found.']);

            // Restore old inventory
            $oldItems = SalesItem::where('order_id', $sale->id)->get();
            foreach ($oldItems as $item) {
                $inventory = Inventory::where('product_id', $item->product_id)->first();
                if ($inventory) {
                    $inventory->current_stock += $item->qty;
                    $inventory->save();
                }
            }

            // Delete old sale items
            SalesItem::where('order_id', $sale->id)->delete();

            // Create new sale items
            $totalBill = 0;
            $warranties = Product::whereIn('id', $validated['product'])->pluck('warranty', 'id');

            foreach ($validated['product'] as $index => $productId) {
                $qty = $validated['qty'][$index];
                $unitPrice = $validated['unit_price'][$index];

                $total = $unitPrice * $qty;
                $totalBill += $total;

                SalesItem::create([
                    'order_id' => $sale->id,
                    'product_id' => $productId,
                    'unit_price' => $unitPrice,
                    'qty' => $qty,
                    'total_price' => $total,
                    'warranty' => $warranties[$productId] ?? 0,
                ]);

                // Deduct new inventory
                $inventory = Inventory::where('product_id', $productId)->first();
                if ($inventory) {
                    if ($inventory->current_stock < $qty) {
                        $productName = Product::where('id', $productId)->value('name') ?? ('ID ' . $productId);
                        throw new \Exception("Insufficient stock for product: {$productName}. Available: {$inventory->current_stock}, Requested: {$qty}");
                    }

                    $inventory->decrement('current_stock', $qty);
                } else {
                    throw new \Exception("Inventory not found for product ID: {$productId}");
                }
            }

            // Calculate totals
            $discount = $validated['discount'] ?? 0;
            if ($discount > $totalBill)
                $discount = $totalBill;

            $advancedPayment = $request->advanced_payment ?? 0;
            if ($advancedPayment > ($totalBill - $discount))
                $advancedPayment = $totalBill - $discount;

            $payble = $totalBill - $discount;
            $duePayment = $payble - $advancedPayment;

            // Update sale
            $sale->update([
                'bill' => $totalBill,
                'discount' => $discount,
                'payble' => $payble,
                'advanced_payment' => $advancedPayment,
                'due_payment' => $duePayment,
                'customer_id' => $customer->id,
            ]);

            DB::commit();

            return redirect()->route('sales.index')->with('success', 'Sale updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = Sale::where('id', $id)->first();
        if (!$service)
            abort(404);
        $service->delete();

        return redirect()->back()->with(['success' => getNotify(3)]);
    }

    public function makeInvoice(Request $request, $serviceId)
    {
        $sales = Sale::where('id', $serviceId)->first();
        if (!$sales)
            abort(404);
        $customer = Customer::where('id', $sales->customer_id)->first();
        if (!$customer)
            abort(404);
        $items = SalesItem::join('products', 'products.id', 'sales_items.product_id')
            ->where('order_id', $sales->id)
            ->select('sales_items.*', 'products.name', 'products.model')
            ->get();

      $companyInfo = CompanyDetail::where('is_default', '1')->where('is_active', '1')->first();



        return view('frontend.pages.sales.invoice', compact('sales', 'items', 'customer', 'companyInfo'));
    }


    public function payments(Request $request, $saleId = null)
    {
        // Base query: only service payments
        $paymentsQuery = Payment::where('payment_for', 2);

        $sale = null;
        if ($saleId) {
            $paymentsQuery->where('sale_id', $saleId);
            $sale = Sale::with('customer')->findOrFail($saleId);
        }

        $defaultFilter = true;

        // Filter by date
        if (!empty($request->from) && !empty($request->to)) {
            $from = date('Y-m-d 00:00:00', strtotime($request->from));
            $to = date('Y-m-d 23:59:59', strtotime($request->to));
            $paymentsQuery->whereBetween('payments.created_at', [$from, $to]);
            $defaultFilter = false;
        }

        // Filter by payment method
        if (!empty($request->payments_method)) {
            $paymentsQuery->where('payments.payment_method_id', $request->payments_method);
            $defaultFilter = false;
        }

        // Default filter: current month if no filters and no sale selected
        if ($defaultFilter && !$saleId) {
            $startOfMonth = date('Y-m-01 00:00:00');
            $endOfMonth = date('Y-m-t 23:59:59');
            $paymentsQuery->whereBetween('payments.created_at', [$startOfMonth, $endOfMonth]);
        }

        $payments = $paymentsQuery->get();

        // PDF export
        // if ($request->search_for === 'pdf') {
        //     $pdf = Pdf::loadView('pdf.service_payments', compact('payments', 'request'))
        //         ->setPaper('A4', 'portrait');
        //     return $pdf->download('service_payments.pdf');
        // }

        return view('frontend.pages.sales.payments', compact('payments', 'request', 'saleId', 'sale'));
    }

    public function report(Request $request)
    {
        $salesQuery = DB::table('sales_items')
            ->join('sales', 'sales.id', '=', 'sales_items.order_id')
            ->join('products', 'products.id', '=', 'sales_items.product_id')
            ->select(
                'products.name as product_name',
                'sales.created_at as sale_date',
                'sales_items.qty',
                'sales_items.unit_price',
                'sales_items.total_price',
            );

        if ($request->filled('item_name')) {
            $salesQuery->where('sales_items.product_id', $request->item_name);
        }

        if ($request->filled('from')) {
            $salesQuery->whereDate('sales.created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $salesQuery->whereDate('sales.created_at', '<=', $request->to);
        }

        $salesReport = $salesQuery->orderBy('sales.created_at', 'desc')->get();

        $products = DB::table('products')->select('id', 'name')->get();

        return view('frontend.pages.report.sales.index', [
            'salesReport' => $salesReport,
            'products' => $products,
            'request' => $request
        ]);
    }

    public function downloadSalesReport(Request $request)
    {
        $salesQuery = DB::table('sales_items')
            ->join('sales', 'sales.id', '=', 'sales_items.order_id')
            ->join('products', 'products.id', '=', 'sales_items.product_id')
            ->select(
                'products.name as product_name',
                'sales.created_at as sale_date',
                'sales_items.qty',
                'sales_items.unit_price',
                'sales_items.total_price',
            );

        if ($request->filled('item_name')) {
            $salesQuery->where('sales_items.product_id', $request->item_name);
        }

        if ($request->filled('from')) {
            $salesQuery->whereDate('sales.created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $salesQuery->whereDate('sales.created_at', '<=', $request->to);
        }

        $salesReport = $salesQuery->orderBy('sales.created_at', 'desc')->get();

        $pdf = Pdf::loadView('frontend.pages.report.sales.pdf', compact('salesReport'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('Sales_Report_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    public function getSaleDetails($id)
    {
        // Get sale info with customer info
        $sale = Sale::select(
            'sales.*',
            'customers.name',
            'customers.phone',
            'customers.address'
        )
            ->join('customers', 'customers.id', '=', 'sales.customer_id')
            ->where('sales.id', $id)
            ->firstOrFail();

        // Get items for this sale with warranty info
        $items = \DB::table('sales_items')
            ->select(
                'sales_items.*',
                'products.name',
                'products.model',
                'sales_items.warranty',
                'sales_items.unit_price',
                'sales_items.qty',
                'sales_items.total_price'
            )
            ->join('products', 'products.id', '=', 'sales_items.product_id')
            ->where('sales_items.order_id', $id)
            ->get()
            ->map(function ($item) use ($sale) {
                $warrantyStart = \Carbon\Carbon::parse($sale->created_at);
                $warrantyEnd = $warrantyStart->copy()->addDays($item->warranty);
                $daysLeft = $warrantyEnd->isFuture() ? now()->diffInDays($warrantyEnd) : 0;

                $item->warranty_days_left = $daysLeft;
                return $item;
            });

        return response()->json([
            'sale' => $sale,
            'items' => $items,
        ]);
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'payment_amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $sale = Sale::findOrFail($request->sale_id);
            $paymentAmount = $request->payment_amount;

            // Check if payment amount exceeds due amount
            if ($paymentAmount > $sale->due_payment) {
                return redirect()->back()->with('error', 'Payment amount cannot exceed due amount!');
            }

            // Store due before payment for record
            $dueBeforePayment = $sale->due_payment;

            // Update sale payment information
            $newAdvancedPayment = $sale->advanced_payment + $paymentAmount;
            $newDuePayment = $sale->payble - $newAdvancedPayment;

            // Determine new payment status
            $paymentStatus = $this->getPaymentStatus($newAdvancedPayment, $sale->payble);

            // Update the sale
            $sale->update([
                'advanced_payment' => $newAdvancedPayment,
                'due_payment' => $newDuePayment,
                'payment_status' => 1,
            ]);

            // Create payment record
            Payment::create([
                'customer_id' => $sale->customer_id,
                'sale_id' => $sale->id,
                'amount' => $paymentAmount,
                'due_before_payment' => $dueBeforePayment,
                'due_after_payment' => $newDuePayment,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date ?: now(),
                'notes' => $request->notes,
                'payment_for' => 2, // Sales
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Payment of ৳' . number_format($paymentAmount, 2) . ' processed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error processing payment: ' . $e->getMessage());
        }
    }

    public function duePayments()
    {
        // Retail sales with due payments
        $sales = Sale::with('customer')
            ->where('due_payment', '>', 0)
            ->latest()
            ->get();

        $customerGroups = $sales
            ->groupBy(function ($sale) {
                return $sale->customer_id ?: 'unknown';
            })
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'customer_id' => $first?->customer_id,
                    'customer_name' => $first?->customer?->name ?? 'Unknown Customer',
                    'customer_phone' => $first?->customer?->phone ?? '',
                    'sales' => $group->sortByDesc('created_at')->values(),
                    'total_payable' => (float) $group->sum('payble'),
                    'total_paid' => (float) $group->sum('advanced_payment'),
                    'total_due' => (float) $group->sum('due_payment'),
                ];
            })
            ->sortByDesc('total_due')
            ->values();

        return view('frontend.pages.sales.due-payments', [
            'sales' => $sales,
            'customerGroups' => $customerGroups,
        ]);
    }


    // private function getPaymentStatus($advancedPayment, $payble)
    // {
    //     if ($advancedPayment == 0) {
    //         return 'pending';
    //     } elseif ($advancedPayment > 0 && $advancedPayment < $payble) {
    //         return 'partial';
    //     } elseif ($advancedPayment >= $payble) {
    //         return 'paid';
    //     }

    //     return 'pending';
    // }
}
