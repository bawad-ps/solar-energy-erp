<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Invoice::with(['customer', 'project']);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Auto-mark overdue
        Invoice::where('status', 'sent')
            ->where('due_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        $invoices         = $query->latest('issue_date')->paginate(15)->withQueryString();
        $overdueCount     = Invoice::where('status', 'overdue')->count();
        $totalOutstanding = Invoice::whereIn('status', ['sent', 'overdue'])->sum('total_amount');
        $totalPaid        = Invoice::where('status', 'paid')->whereYear('paid_date', date('Y'))->sum('total_amount');

        return view('invoices.index', compact('invoices', 'overdueCount', 'totalOutstanding', 'totalPaid'));
    }

    public function create(): View
    {
        $projects  = Project::with('customer')->active()->orderBy('title')->get();
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $products  = Product::orderBy('name')->get(['id', 'name', 'price', 'category']);

        return view('invoices.create', compact('projects', 'customers', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id'       => 'required|exists:projects,id',
            'customer_id'      => 'required|exists:customers,id',
            'issue_date'       => 'required|date',
            'due_date'         => 'required|date|after_or_equal:issue_date',
            'tax_rate'         => 'nullable|numeric|min:0|max:100',
            'discount_amount'  => 'nullable|numeric|min:0',
            'notes'            => 'nullable|string|max:2000',
            'terms'            => 'nullable|string|max:2000',
            'status'           => 'required|in:draft,sent',
            'items'            => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity'    => 'required|integer|min:1',
            'items.*.unit_price'  => 'required|numeric|min:0',
            'items.*.product_id'  => 'nullable|exists:products,id',
        ]);

        $invoice = Invoice::create([
            'invoice_number'  => Invoice::generateNumber(),
            'project_id'      => $validated['project_id'],
            'customer_id'     => $validated['customer_id'],
            'issue_date'      => $validated['issue_date'],
            'due_date'        => $validated['due_date'],
            'tax_rate'        => $validated['tax_rate'] ?? 0,
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'notes'           => $validated['notes'],
            'terms'           => $validated['terms'],
            'status'          => $validated['status'],
            'subtotal'        => 0,
            'tax_amount'      => 0,
            'total_amount'    => 0,
        ]);

        foreach ($validated['items'] as $i => $item) {
            $invoice->items()->create([
                'product_id'  => $item['product_id'] ?? null,
                'description' => $item['description'],
                'quantity'    => $item['quantity'],
                'unit_price'  => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price'],
                'sort_order'  => $i,
            ]);
        }

        $invoice->recalculateTotals();

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->invoice_number} created.");
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['customer', 'project', 'items.product']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $projects  = Project::with('customer')->orderBy('title')->get();
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $products  = Product::orderBy('name')->get(['id', 'name', 'price', 'category']);
        $invoice->load('items');

        return view('invoices.edit', compact('invoice', 'projects', 'customers', 'products'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'issue_date'       => 'required|date',
            'due_date'         => 'required|date|after_or_equal:issue_date',
            'tax_rate'         => 'nullable|numeric|min:0|max:100',
            'discount_amount'  => 'nullable|numeric|min:0',
            'notes'            => 'nullable|string|max:2000',
            'terms'            => 'nullable|string|max:2000',
            'status'           => 'required|in:draft,sent,paid,overdue,cancelled',
        ]);

        $invoice->update($validated);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice deleted.');
    }

    /**
     * Mark an invoice as paid.
     */
    public function markPaid(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:bank_transfer,card,cash,check',
        ]);

        $invoice->markAsPaid($validated['payment_method']);

        return back()->with('success', "Invoice {$invoice->invoice_number} marked as paid.");
    }

    /**
     * Send the invoice (change status from draft to sent).
     */
    public function send(Invoice $invoice): RedirectResponse
    {
        if ($invoice->status !== 'draft') {
            return back()->withErrors(['status' => 'Only draft invoices can be sent.']);
        }

        $invoice->update(['status' => 'sent']);

        // TODO: dispatch SendInvoiceEmail job here

        return back()->with('success', "Invoice {$invoice->invoice_number} marked as sent.");
    }

    public function downloadPDF(Invoice $invoice)
    {
        $invoice->load(['customer', 'project']);

        // إعدادات mPDF لدعم تشابك الأحرف العربية تلقائياً
        $config = [
            'autoArabic' => true,
            'autoLangToFont' => true,
            'autoScriptToLang' => true,
        ];

        $pdf = PDF::loadView('invoices.pdf', compact('invoice'), [], $config);

        return $pdf->download("Invoice_{$invoice->invoice_number}.pdf");
    }
}
