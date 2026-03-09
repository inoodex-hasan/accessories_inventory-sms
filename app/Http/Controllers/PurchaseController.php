<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\PurchaseItem;
use App\Models\VendorPaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchases = Purchase::with(['product', 'vendor', 'items.product'])
            ->latest()
            ->get();
        $products = Product::with('latestPurchase')->latest()->get();
        $vendors = Vendor::with(['purchases' => function ($query) {
            $query->with(['product', 'items.product'])->latest();
        }])->latest()->get();
        return view('frontend.pages.purchase.index', compact('purchases', 'products', 'vendors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::with('latestPurchase', 'inventory')->where('status', '1')->latest()->get();
        $vendors = Vendor::latest()->get();
        return view('frontend.pages.purchase.create', compact('products', 'vendors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'product' => 'required|array|min:1',
            'product.*' => 'required|exists:products,id',
            'product_type' => 'required|array|min:1',
            'product_type.*' => 'in:serial,non_serial',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|numeric|min:1',
            'unit_price' => 'required|array|min:1',
            'unit_price.*' => 'required|numeric|min:0',
            'subTotal' => 'required|numeric|min:0',
            'total_price' => 'required|numeric|min:0', // Grand Total
            'discount' => 'nullable|numeric|min:0',
            'payment' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:cash,bank_transfer,card',
            'serials' => 'nullable|array', // Dynamic serials per product
        ]);

        // Pre-insert serial validation to prevent SQL duplicate exceptions
        $allSerialsCheck = $request->serials ?? [];
        $normalizedSerialMap = [];
        $normalizedCount = [];

        if (!empty($allSerialsCheck) && is_array($allSerialsCheck)) {
            foreach ($allSerialsCheck as $prodId => $serialsArr) {
                if (!is_array($serialsArr) || empty($serialsArr)) {
                    continue;
                }

                $cleanSerials = [];
                foreach ($serialsArr as $serial) {
                    $serial = trim((string) $serial);
                    if ($serial === '') {
                        continue;
                    }
                    $cleanSerials[] = $serial;

                    $normalized = mb_strtolower($serial);
                    $normalizedCount[$normalized] = ($normalizedCount[$normalized] ?? 0) + 1;
                }

                if (!empty($cleanSerials)) {
                    $normalizedSerialMap[$prodId] = $cleanSerials;
                }
            }
        }

        // Duplicate serials inside current purchase payload
        $inPayloadDuplicates = [];
        foreach ($normalizedCount as $serial => $count) {
            if ($count > 1) {
                $inPayloadDuplicates[] = $serial;
            }
        }

        if (!empty($inPayloadDuplicates)) {
            $message = 'Duplicate serial(s) in current purchase: ' . implode(', ', $inPayloadDuplicates);
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'duplicates' => $inPayloadDuplicates
                ], 422);
            }
            return redirect()->back()->withInput()->with('error', $message);
        }

        // Duplicate serials that already exist in DB (global serial uniqueness)
        $allIncomingSerials = collect($normalizedSerialMap)
            ->flatten()
            ->unique()
            ->values()
            ->toArray();
        $existingSerials = [];
        if (!empty($allIncomingSerials)) {
            $existingSerials = InventoryItem::whereIn('serial_number', $allIncomingSerials)
                ->pluck('serial_number')
                ->unique()
                ->values()
                ->toArray();
        }

        if (!empty($existingSerials)) {
            $message = 'Duplicate serial(s) already in inventory: ' . implode(', ', $existingSerials);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'duplicates' => $existingSerials
                ], 422);
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        try {
            DB::beginTransaction();

            $subTotal = (float) $request->subTotal;
            $discount = min((float) ($request->discount ?? 0), $subTotal);
            $discount = max(0, $discount);
            $totalBill = max(0, $subTotal - $discount);
            $payment = $request->payment ?? 0;
            $due = max(0, $totalBill - $payment);
            $purchaseNo = 'PUR-' . strtoupper(uniqid());

            // 1. Save purchase header (using first product for legacy compatibility)
            $purchase = Purchase::create([
                'purchase_no' => $purchaseNo,
                'vendor_id' => $request->vendor_id,
                'product_id' => $request->product[0],
                'quantity' => array_sum($request->qty),
                'unit_price' => $request->unit_price[0],
                'sub_price' => $subTotal,
                'discount' => $discount,
                'total_price' => $totalBill,
                'payment' => $payment,
                'payment_method' => $request->payment_method ?: 'cash',
                'due' => $due,
                'created_by' => auth()->id(),
            ]);

            // 2. Process each product line
            $allSerials = $request->serials ?? []; // This should be nested: serials[product_id][]
            $productTypes = $request->product_type ?? [];
            $serialOffsets = [];

            foreach ($request->product as $index => $productId) {
                $qty = $request->qty[$index];
                $unitPrice = $request->unit_price[$index];
                $total = $qty * $unitPrice;
                $productType = $productTypes[$index] ?? 'serial';

                // Create Line Item
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'total_price' => $total,
                ]);

                // 3. Create InventoryItem records for serials (if serial type)
                $productSerials = $allSerials[$productId] ?? [];
                $offset = $serialOffsets[$productId] ?? 0;

                if ($productType === 'serial') {
                    // For serial products, create inventory item for each unit with serial
                    for ($i = 0; $i < $qty; $i++) {
                        $serial = $productSerials[$offset + $i] ?? null;
                        $serial = is_null($serial) ? null : trim((string) $serial);

                        InventoryItem::create([
                            'product_id' => $productId,
                            'purchase_id' => $purchase->id,
                            'serial_number' => $serial,
                            'unit_status' => 'in_stock',
                            'purchase_date' => now(),
                        ]);
                    }
                } else {
                    // For non-serial products, create single inventory item with aggregated qty
                    InventoryItem::create([
                        'product_id' => $productId,
                        'purchase_id' => $purchase->id,
                        'serial_number' => null,
                        'unit_status' => 'in_stock',
                        'purchase_date' => now(),
                        'quantity' => $qty, // Store quantity if needed
                    ]);
                }

                if ($productType === 'serial') {
                    $serialOffsets[$productId] = $offset + $qty;
                }

                // 4. Update Inventory stock level
                Inventory::updateOrCreate(
                    ['product_id' => $productId],
                    ['current_stock' => DB::raw('COALESCE(current_stock, 0) + ' . $qty)]
                );
            }

            DB::commit();

            // If request expects JSON (AJAX), return JSON; otherwise redirect to index with flash
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Purchase created successfully! No: ' . $purchaseNo,
                    'redirect' => route('purchase.index')
                ]);
            }

            return redirect()->route('purchase.index')->with('success', 'Purchase created successfully! No: ' . $purchaseNo);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Purchase creation failed: ' . $e->getMessage());
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->withInput()->with('error', 'Error creating purchase: ' . $e->getMessage());
        }
    }

    private function generateBarcodeData($product, $purchaseId, $index)
    {
        return $product->id . '-' . $purchaseId . '-' . time() . '-' . $index;
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load([
            'vendor',
            'product',
            'creator',
            'updater',
            'items.product',
            'inventoryItems.product',
        ]);

        return view('frontend.pages.purchase.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'unit_price' => 'required|numeric|min:0',
            'sub_price' => 'nullable|numeric',
            'discount' => 'nullable|numeric|min:0',
            'total_price' => 'required|numeric|min:0',
            'payment' => 'required|numeric|min:0',
            'payment_method' => 'nullable|in:cash,bank_transfer,card',
            'due' => 'required|numeric|min:0',
            'vendor_id' => 'required|exists:vendors,id',
        ]);



        $purchase = Purchase::findOrFail($purchase->id);
        $inventory = Inventory::where('product_id', $purchase->product_id)->first();
        if ($inventory) {
            $inventory->current_stock -= $purchase->quantity;
            $inventory->current_stock += $request->quantity;
            $inventory->update();
        } else {
            $newInventory = new Inventory();
            $newInventory->product_id = $request->product_id;
            $newInventory->current_stock = $request->quantity;
            $newInventory->opening_stock = $request->quantity;
            $newInventory->notes = 'Opening stock entry';
            $newInventory->save();
        }
        $purchase->product_id = $request->product_id;
        $purchase->quantity = $request->quantity;
        $purchase->unit_price = $request->unit_price;
        $purchase->sub_price = $request->sub_price ?? ($request->quantity * $request->unit_price);
        $purchase->discount = $request->discount ?? ($purchase->discount ?? 0);
        $purchase->total_price = max(0, (float) $request->total_price);
        $purchase->payment = $request->payment;
        $purchase->payment_method = $request->payment_method ?: ($purchase->payment_method ?: 'cash');
        $purchase->due = max(0, (float) $purchase->total_price - (float) $purchase->payment);
        $purchase->vendor_id = $request->vendor_id;
        $purchase->updated_by = Auth::id();

        $purchase->update();

        return redirect()->back()->with('success', 'Purchase updated and inventory adjusted successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return redirect()->back()->with('success', 'Purchase deleted successfully.');
    }

    public function getLatestPrice($id)
    {
        $product = Product::with('latestPurchase')->find($id);

        if (!$product) {
            return response()->json(['price' => 0]);
        }

        $price = $product->latestPurchase ? $product->latestPurchase->unit_price : 0;

        return response()->json(['price' => $price]);
    }




    public function reportIndex(Request $request)
    {
        $query = Purchase::query();

        // Apply filters if provided
        if ($request->filled('vendor')) {
            $query->where('vendor_id', $request->vendor);
        }

        if ($request->filled('item_name')) {
            $query->where('product_id', $request->item_name);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $purchases = $query
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(total_price) as total_amount')
            ->groupBy('product_id')
            ->with('product')
            ->get();

        $products = Product::with('brand')->latest()->get();
        $vendors = Vendor::latest()->get();

        return view('frontend.pages.report.purchase.index', compact('purchases', 'products', 'vendors'));
    }


    public function report(Request $request)
    {
        $request->all(); // For debugging purposes, you can remove this later
        $query = Purchase::query();

        // Apply filters
        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('item_name')) {
            $query->where('product_id', $request->item_name);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        // Group by product to get item-wise purchase data
        $purchases = $query
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(total_price) as total_amount')
            ->groupBy('product_id')
            ->with('product') // Eager load product details
            ->get();

        $products = Product::latest()->get();
        $vendors = Vendor::latest()->get();

        return view('frontend.pages.report.purchase.index', compact('purchases', 'products', 'vendors', 'request'));
    }

    public function downloadPurchaseReport(Request $request)
    {
        $query = Purchase::query();

        if ($request->filled('vendor')) {
            $query->where('vendor_id', $request->vendor);
        }

        if ($request->filled('item_name')) {
            $query->where('product_id', $request->item_name);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $purchases = $query
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(total_price) as total_amount')
            ->groupBy('product_id')
            ->with('product')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('frontend.pages.report.purchase.pdf', compact('purchases'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('Purchase_Report_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    public function clearPurchaseDue(Request $request, Purchase $purchase)
    {
        $totalDue = (float) $purchase->due;

        if ($totalDue <= 0) {
            return redirect()->back()->with('error', 'No due amount available for this invoice.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $totalDue,
            'payment_method' => 'nullable|string|max:50',
            'payment_date' => 'nullable|date',
            'note' => 'nullable|string|max:1000',
        ]);

        $amount = (float) $request->amount;

        DB::transaction(function () use ($purchase, $request, $amount) {
            $purchase->payment = (float) $purchase->payment + $amount;
            $purchase->due = max(0, (float) $purchase->due - $amount);
            $purchase->updated_by = Auth::id();
            $purchase->save();

            VendorPaymentTransaction::create([
                'transaction_no' => 'VPT-' . strtoupper(uniqid()),
                'vendor_id' => $purchase->vendor_id,
                'purchase_id' => $purchase->id,
                'amount' => $amount,
                'payment_method' => $request->payment_method ?: 'cash',
                'payment_date' => $request->payment_date ?: now()->toDateString(),
                'note' => $request->note ?: 'Invoice due clearance',
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->back()->with('success', 'Invoice due payment recorded. Amount: ' . number_format($amount, 2));
    }

    public function vendorLedger(Vendor $vendor)
    {
        $purchases = $vendor->purchases()
            ->with(['items.product'])
            ->latest()
            ->get();

        $paymentTransactions = $vendor->paymentTransactions()
            ->with(['purchase', 'creator'])
            ->latest('payment_date')
            ->latest()
            ->get();

        $txnByPurchase = $paymentTransactions
            ->filter(function ($txn) {
                return !is_null($txn->purchase_id);
            })
            ->groupBy('purchase_id')
            ->map(function ($group) {
                return (float) $group->sum('amount');
            });

        $entries = collect();

        foreach ($purchases as $purchase) {
            $entries->push([
                'date' => $purchase->created_at,
                'type' => 'purchase',
                'reference' => $purchase->purchase_no ?: ('PUR-' . $purchase->id),
                'description' => 'Purchase created',
                'debit' => (float) $purchase->total_price,
                'credit' => 0.0,
                'purchase_id' => $purchase->id,
            ]);

            $txnPaidForPurchase = (float) ($txnByPurchase[$purchase->id] ?? 0);
            $paymentAtPurchaseTime = max(0, (float) $purchase->payment - $txnPaidForPurchase);

            if ($paymentAtPurchaseTime > 0) {
                $entries->push([
                    'date' => $purchase->created_at,
                    'type' => 'purchase_payment',
                    'reference' => $purchase->purchase_no ?: ('PUR-' . $purchase->id),
                    'description' => 'Payment at purchase',
                    'debit' => 0.0,
                    'credit' => $paymentAtPurchaseTime,
                    'purchase_id' => $purchase->id,
                ]);
            }
        }

        foreach ($paymentTransactions as $txn) {
            $entries->push([
                // Use real creation timestamp for ordering; payment_date is for display only.
                'date' => $txn->created_at,
                'type' => 'due_payment',
                'reference' => $txn->transaction_no ?: ('TXN-' . $txn->id),
                'description' => 'Due clearance payment' . ($txn->purchase ? ' (Purchase: ' . ($txn->purchase->purchase_no ?: $txn->purchase->id) . ')' : ''),
                'debit' => 0.0,
                'credit' => (float) $txn->amount,
                'purchase_id' => optional($txn->purchase)->id,
                'payment_method' => $txn->payment_method,
                'note' => $txn->note,
            ]);
        }

        $entries = $entries->sortBy('date')->values();

        $runningDue = 0.0;
        $entries = $entries->map(function ($entry) use (&$runningDue) {
            $runningDue += ((float) $entry['debit'] - (float) $entry['credit']);
            $runningDue = max(0, $runningDue);
            $entry['running_due'] = $runningDue;
            return $entry;
        });

        $summary = [
            'total_purchase' => (float) $purchases->sum('total_price'),
            'total_paid' => (float) $purchases->sum('payment'),
            'current_due' => (float) $purchases->sum('due'),
            'extra_payments' => (float) $paymentTransactions->sum('amount'),
        ];

        return view('frontend.pages.purchase.vendor-ledger', compact('vendor', 'purchases', 'paymentTransactions', 'entries', 'summary'));
    }
}
