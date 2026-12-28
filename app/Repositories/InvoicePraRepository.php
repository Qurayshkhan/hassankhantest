<?php

namespace App\Repositories;

use App\Models\InvoicePra;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InvoicePraRepository
{
    public $invoice;

    public function __construct(InvoicePra $invoice)
    {
        $this->invoice = $invoice;
    }



    public function getInvoicePras(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $date = trim((string) $request->query('date', ''));

        return $this->invoice->select('id', 'invoice_number', 'company_id', 'po_number', 'date')
            ->with(['company:id,name,branch', 'items:id,amount_excluding_sale_tax,plus_gs_t16,line_total'])->withSum('items as excl_tax_total', 'amount_excluding_sale_tax')
            ->withSum('items as gst_16_total', 'plus_gs_t16')
            ->withSum('items as grand_total', 'line_total')
            ->when($search !== '', function ($query) use ($search) {
                $like = "%{$search}%";

                $query->where(function ($subQuery) use ($like) {
                    $subQuery
                        ->whereLike('invoice_number', $like)
                        ->orWhereLike('po_number', $like)
                        ->orWhereLike('pay_method', $like)
                        ->orWhereHas('company', function ($companyQuery) use ($like) {
                            $companyQuery->where(function ($q) use ($like) {
                                $q->whereLike('name', $like)
                                    ->orWhereLike('branch', $like);
                            });
                        })
                        ->orWhereHas('user', function ($userQuery) use ($like) {
                            $userQuery->whereLike('name', $like);
                        })
                        ->orWhereHas('items', function ($itemQuery) use ($like) {
                            $itemQuery->whereLike('description', $like);
                        });
                });
            })
            ->when($date !== '', function ($query) use ($date) {
                $formattedDate = Carbon::parse($date)->format('Y-m-d');
                $query->whereDate('date', $formattedDate);
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();
    }

    public function find($id): ?InvoicePra
    {
        return $this->invoice->find($id);
    }

    public function create(array $data): InvoicePra
    {
        return $this->invoice->create($data);
    }

    public function update(InvoicePra $invoice, array $data): InvoicePra
    {
        $invoice->update($data);

        return $invoice;
    }

    public function syncItems(InvoicePra $invoice, array $items): void
    {
        $keptIds = [];

        foreach ($items as $position => $item) {
            $qty = (float) ($item['quantity'] ?? 0);
            $price = (float) ($item['price_per_unit'] ?? 0);
            $exclTax = round($qty * $price, 2);
            $gst16 = round($exclTax * 0.16, 2);
            $lineTotal = round($exclTax + $gst16, 2);

            $payload = [
                'position' => $position,
                'description' => $item['description'],
                'unit' => $item['unit'] ?? 'Each',
                'quantity' => $qty,
                'price_per_unit' => $price,
                'amount_excluding_sale_tax' => $exclTax,
                'plus_gs_t16' => $gst16,
                'line_total' => $lineTotal,
            ];

            if (!empty($item['id'])) {
                $existing = $invoice->items()->where('id', $item['id'])->first();
                if ($existing) {
                    $existing->update($payload);
                    $keptIds[] = $existing->id;
                    continue;
                }
            }

            $created = $invoice->items()->create($payload);
            $keptIds[] = $created->id;
        }

        $invoice->items()->whereNotIn('id', $keptIds)->delete();
    }

    public function delete(InvoicePra $invoice): void
    {
        DB::transaction(function () use ($invoice) {
            $invoice->items()->delete();
            $invoice->delete();
        });
    }
}
