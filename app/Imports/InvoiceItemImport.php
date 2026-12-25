<?php

namespace App\Imports;

use App\Models\InvoiceItem;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InvoiceItemImport implements ToModel, WithHeadingRow
{
    public $invoiceId;
    public function __construct($invoiceId)
    {
        $this->invoiceId = $invoiceId;
    }

    public function model(array $row): Model|null
    {
        $description = $row['item_description'] ?? trim($row['description']) ?? null;

        if (blank($description)) {
            return null;
        }

        $quantity = (float) ($row['quantity'] ?? 0);
        $price = (float) ($row['price_per_unit'] ?? $row['rate_per_unit'] ?? 0);
        $amountExcludingTax = round($quantity * $price, 2);
        $salesTax = round($amountExcludingTax * 0.18, 2);

        return new InvoiceItem([
            'invoice_id' => $this->invoiceId,
            'description' => $description,
            'unit' => $row['unit'] ?? 'Each',
            'quantity' => $quantity,
            'price_per_unit' => $price,
            'amount_excluding_sale_tax' => $amountExcludingTax,
            'plus_gs_t18' => $salesTax,
            'line_total' => $amountExcludingTax + $salesTax,
        ]);
    }
}
