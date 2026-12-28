<?php

namespace App\Http\Controllers;

use App\Models\InvoicePra;
use App\Repositories\InvoicePraRepository;
use App\Traits\Utility;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class InvoicePraController extends Controller
{
    use Utility;

    public $invoicePraRepository;

    public function __construct(InvoicePraRepository $invoicePraRepository)
    {
        $this->invoicePraRepository = $invoicePraRepository;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'date']);
        $invoices = $this->invoicePraRepository->getInvoicePras($request);

        return Inertia::render('InvoicePra/Index', compact('invoices', 'filters'));
    }

    public function create()
    {
        $companies = $this->getCompanies();

        return Inertia::render('InvoicePra/Create', compact('companies'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'date' => 'required',
            'po_number' => 'nullable|numeric',
            'pay_method' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.quantity' => 'required',
            'items.*.price_per_unit' => 'required',
            'items.*.amount_excluding_sale_tax' => 'nullable',
            'items.*.plus_gs_t16' => 'nullable',
            'items.*.line_total' => 'nullable',
        ]);

        try {
            DB::beginTransaction();

            $invoice = $this->invoicePraRepository->create([
                'user_id' => Auth::id(),
                'company_id' => $validatedData['company_id'],
                'invoice_number' => $this->generatePRAInvoiceNumber(),
                'date' => Carbon::createFromFormat('d/m/Y', $validatedData['date'])->format('Y-m-d'),
                'po_number' => $validatedData['po_number'] ?? null,
                'pay_method' => $validatedData['pay_method'] ?? null,
            ]);

            $this->invoicePraRepository->syncItems($invoice, $validatedData['items']);

            DB::commit();
            Inertia::flash('toast', ['type' => 'success', 'message' => __('Invoice PRA saved successfully.')]);
            return to_route('invoices-pra');
        } catch (\Exception $e) {
            DB::rollBack();
            Inertia::flash('toast', ['type' => 'error', 'message' => __($e->getMessage())]);
            return back()->withInput();
        }
    }

    public function show(InvoicePra $invoicePra)
    {
        $invoicePra->load(['company', 'user', 'items']);
        return redirect()->route('invoices-pra.edit', $invoicePra->id);
    }

    public function edit(InvoicePra $invoicePra)
    {
        $invoicePra->load(['company', 'items']);
        $companies = $this->getCompanies();

        return Inertia::render('InvoicePra/Edit', [
            'invoice' => $invoicePra,
            'companies' => $companies,
        ]);
    }

    public function update(Request $request, InvoicePra $invoicePra)
    {
        $validatedData = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'date' => 'required',
            'po_number' => 'nullable|numeric',
            'pay_method' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer',
            'items.*.description' => 'required|string',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.quantity' => 'required',
            'items.*.price_per_unit' => 'required',
            'items.*.amount_excluding_sale_tax' => 'nullable',
            'items.*.plus_gs_t16' => 'nullable',
            'items.*.line_total' => 'nullable',
        ]);

        try {
            DB::beginTransaction();

            $updateData = [
                'company_id' => $validatedData['company_id'],
                'date' => Carbon::createFromFormat('d/m/Y', $validatedData['date'])->format('Y-m-d'),
                'po_number' => $validatedData['po_number'] ?? null,
                'pay_method' => $validatedData['pay_method'] ?? null,
            ];

            $this->invoicePraRepository->update($invoicePra, $updateData);
            $this->invoicePraRepository->syncItems($invoicePra, $validatedData['items']);

            DB::commit();
            Inertia::flash('toast', ['type' => 'success', 'message' => __('Invoice PRA updated successfully.')]);
            return to_route('invoices-pra');
        } catch (\Exception $e) {
            DB::rollBack();
            Inertia::flash('toast', ['type' => 'error', 'message' => __($e->getMessage())]);
            return back()->withInput();
        }
    }

    public function destroy(InvoicePra $invoicePra)
    {
        try {
            $this->invoicePraRepository->delete($invoicePra);
            Inertia::flash('toast', ['type' => 'success', 'message' => __('Invoice PRA deleted successfully.')]);
            return to_route('invoices-pra');
        } catch (\Exception $e) {
            Inertia::flash('toast', ['type' => 'error', 'message' => __($e->getMessage())]);
            return back();
        }
    }

    public function generateInvoicePraPdf($id)
    {
        $invoice = $this->invoicePraRepository->find($id);

        if (!$invoice) {
            return redirect()->back()->with('error', 'Invoice PRA not found.');
        }

        $invoice->load(['items', 'user', 'company']);

        $pdf = Pdf::loadView('pdf.invoice-pra', [
            'invoice' => $invoice,
        ])->setPaper('a4', 'portrait');

        $fileName = 'invoice-pra-' . ($invoice->invoice_number ?? $invoice->id) . '.pdf';

        return $pdf->download($fileName);
    }
}
