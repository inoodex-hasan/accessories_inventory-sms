<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::with(['client', 'customer'])->latest()->get();
        return view('frontend.pages.quotations.index', compact('quotations'));
    }

    public function create()
    {
        // Get sales with customers to show invoice/order numbers
        $sales = Sale::with('customer')->whereNotNull('customer_id')->get();
        $products = Product::with('brand')->get();
        return view('frontend.pages.quotations.create', compact('sales', 'products'));
    }

    public function store(Request $request)
    {
        // Convert empty customer_id/sale_id to null
        if ($request->has('sale_id') && $request->sale_id === '') {
            $request->merge(['sale_id' => null]);
        }

        // Log incoming request for debugging
        Log::info('Quotation store request received', [
            'has_items' => $request->has('items'),
            'items_count' => $request->has('items') ? count($request->items) : 0,
            'sale_id' => $request->sale_id,
            'all_data' => $request->except(['_token'])
        ]);

        try {
            $validated = $request->validate([
                'sale_id' => 'nullable|exists:sales,id',
                'client_name' => 'required|string|max:255',
                'client_designation' => 'nullable|string|max:255',
                'client_address' => 'required|string',
                'client_phone' => 'nullable|string|max:20',
                'client_email' => 'nullable|email|max:255',
                'attention_to' => 'nullable|string|max:255',
                'body_content' => 'required|string',
                'terms_conditions' => 'required|string',
                'subject' => 'required|string|max:255',
                'company_name' => 'required|string|max:255',
                'signatory_name' => 'required|string|max:255',
                'signatory_designation' => 'required|string|max:255',
                'company_phone' => 'nullable|string|max:20',
                'company_email' => 'nullable|email|max:255',
                'company_website' => 'nullable|string|max:255',
                'additional_enclosed' => 'nullable|string',
                'discount_amount' => 'nullable|numeric|min:0',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
                'items.*.description' => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Quotation validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->except(['_token'])
            ]);
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($request, $validated) {
                // Get customer_id and client_id from selected sale if sale_id is provided
                $customerId = null;
                $clientId = null;
                if ($request->sale_id) {
                    $sale = Sale::find($request->sale_id);
                    if ($sale) {
                        $customerId = $sale->customer_id;
                        $clientId = $sale->client_id;
                    }
                }

                $subTotal = 0;
                foreach ($request->items as $item) {
                    $subTotal += $item['quantity'] * $item['unit_price'];
                }

                $discountAmount = $request->discount_amount ?? 0;
                $totalAmount = $subTotal - $discountAmount;

                // Create quotation
                $quotation = Quotation::create([
                    'customer_id' => $customerId,
                    'client_id' => $clientId,
                    'quotation_date' => now(),
                    'expiry_date' => now()->addDays(15),
                    'notes' => $request->subject,
                    'sub_total' => $subTotal,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'status' => 'draft',
                ]);

                // Create quotation items
                foreach ($request->items as $item) {
                    QuotationItem::create([
                        'quotation_id' => $quotation->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total' => $item['quantity'] * $item['unit_price'],
                        'description' => $item['description'] ?? null,
                    ]);
                }

                // Store PDF data (for manual input fields)
                $pdfData = [
                    'client_name' => $request->client_name,
                    'client_designation' => $request->client_designation,
                    'client_address' => $request->client_address,
                    'client_phone' => $request->client_phone,
                    'client_email' => $request->client_email,
                    'attention_to' => $request->attention_to,
                    'body_content' => $request->body_content,
                    'terms_conditions' => $request->terms_conditions,
                    'subject' => $request->subject,
                    'company_name' => $request->company_name,
                    'signatory_name' => $request->signatory_name,
                    'signatory_designation' => $request->signatory_designation,
                    'company_phone' => $request->company_phone,
                    'company_email' => $request->company_email,
                    'company_website' => $request->company_website,
                    'additional_enclosed' => $request->additional_enclosed,
                ];

                session(['quotation_pdf_data_' . $quotation->id => $pdfData]);
            });

            return redirect()->route('quotations.index')->with('success', 'Quotation created successfully.');
        } catch (\Exception $e) {
            Log::error('Quotation creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create quotation: ' . $e->getMessage());
        }
    }
    public function show(Quotation $quotation)
    {
        $attention_to = $quotation->attention_to;
        $quotation->load(['client', 'items.product.brand']);
        return view('frontend.pages.quotations.show', compact('quotation', 'attention_to'));
    }

    public function edit(Quotation $quotation)
    {
        $clients = Client::get();
        $products = Product::with('brand')->get();
        $quotation->load('items');

        return view('frontend.pages.quotations.edit', compact('quotation', 'clients', 'products'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'quotation_date' => 'required|date',
            'expiry_date' => 'required|date|after:quotation_date',
            'notes' => 'nullable|string',
            'discount_amount' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $quotation) {
            // Delete existing items
            $quotation->items()->delete();

            $subTotal = 0;

            // Calculate new subtotal
            foreach ($request->items as $item) {
                $subTotal += $item['quantity'] * $item['unit_price'];
            }

            $discountAmount = $request->discount_amount ?? 0;
            $totalAmount = $subTotal - $discountAmount;

            // Update quotation
            $quotation->update([
                'customer_id' => null, // Quotations work with clients, not customers
                'client_id' => $request->client_id,
                'quotation_date' => $request->quotation_date,
                'expiry_date' => $request->expiry_date,
                'notes' => $request->notes,
                'sub_total' => $subTotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ]);

            // Create new items
            foreach ($request->items as $item) {
                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['quantity'] * $item['unit_price'],
                ]);
            }
        });

        return redirect()->route('quotations.index')->with('success', 'Quotation updated successfully.');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->delete();
        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }

    public function download(Quotation $quotation)
    {
        $quotation->load(['client', 'items.product.brand']);
        $amount_in_words = $this->convertNumberToWords($quotation->total_amount) . ' Taka Only';
        $pdf = PDF::loadView('pdf.quotations', compact('quotation'));
        return $pdf->download('quotation-' . $quotation->quotation_number . '.pdf');

    }

    public function generatePDF(Quotation $quotation)
    {
        $quotation->load(['items.product.brand']);

        $pdfData = session('quotation_pdf_data_' . $quotation->id, []);

        $amount_in_words = $this->convertNumberToWords($quotation->total_amount) . ' Taka Only';

        $data = [
            'quotation' => $quotation,
            'amount_in_words' => $amount_in_words,
            'client_name' => $pdfData['client_name'] ?? '',
            'client_designation' => $pdfData['client_designation'] ?? '',
            'client_address' => $pdfData['client_address'] ?? '',
            'client_phone' => $pdfData['client_phone'] ?? '',
            'client_email' => $pdfData['client_email'] ?? '',
            'attention_to' => $pdfData['attention_to'] ?? '',
            'body_content' => $pdfData['body_content'] ?? '',
            'terms_conditions' => $pdfData['terms_conditions'] ?? '',
            'subject' => $pdfData['subject'] ?? '',
            'company_name' => $pdfData['company_name'] ?? '',
            'signatory_name' => $pdfData['signatory_name'] ?? '',
            'signatory_designation' => $pdfData['signatory_designation'] ?? '',
            'company_phone' => $pdfData['company_phone'] ?? '',
            'company_email' => $pdfData['company_email'] ?? '',
            'company_website' => $pdfData['company_website'] ?? '',
            'additional_enclosed' => $pdfData['additional_enclosed'] ?? '',
        ];

        $pdf = Pdf::loadView('pdf.quotations', $data);
        return $pdf->download('quotation-' . $quotation->quotation_number . '.pdf');
    }
    public function sendQuotation(Quotation $quotation)
    {
        $quotation->update(['status' => 'sent']);
        return redirect()->back()->with('success', 'Quotation sent successfully.');
    }

    public function updateStatus(Request $request, Quotation $quotation)
    {
        $request->validate([
            'status' => 'required|in:sent,accepted,rejected,expired'
        ]);

        $quotation->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Quotation status updated successfully.');
    }

    public function getProduct($id)
    {
        $product = Product::with('brand')->findOrFail($id);
        return response()->json([
            'product' => $product,
            'unit_price' => $product->price ?? 0
        ]);
    }

    private function convertNumberToWords($number)
    {
        if ($number == 0) {
            return 'Zero';
        }

        $ones = array(
            0 => '',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen'
        );

        $tens = array(
            2 => 'Twenty',
            3 => 'Thirty',
            4 => 'Forty',
            5 => 'Fifty',
            6 => 'Sixty',
            7 => 'Seventy',
            8 => 'Eighty',
            9 => 'Ninety'
        );

        $words = '';

        // Handle crores
        if ($number >= 10000000) {
            $crores = floor($number / 10000000);
            $words .= $this->convertNumberToWords($crores) . ' Crore ';
            $number %= 10000000; // ADDED THIS LINE
        } // ADDED MISSING CLOSING BRACE HERE

        // Handle lakhs
        if ($number >= 100000) {
            $lakhs = floor($number / 100000);
            $words .= $this->convertNumberToWords($lakhs) . ' Lakh ';
            $number %= 100000;
        }

        // Handle thousands
        if ($number >= 1000) {
            $thousands = floor($number / 1000);
            $words .= $this->convertNumberToWords($thousands) . ' Thousand ';
            $number %= 1000;
        }

        // Handle hundreds
        if ($number >= 100) {
            $hundreds = floor($number / 100);
            $words .= $this->convertNumberToWords($hundreds) . ' Hundred ';
            $number %= 100;
        }

        // Handle tens and ones
        if ($number > 0) {
            if ($number < 20) {
                $words .= $ones[$number];
            } else {
                $words .= $tens[floor($number / 10)];
                if ($number % 10 > 0) {
                    $words .= ' ' . $ones[$number % 10];
                }
            }
        }

        return trim($words);
    }

}