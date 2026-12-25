<?php

namespace App\Imports;

use App\Models\QuotationItem;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuotationItemImport implements ToModel, WithHeadingRow
{
    protected $quotationId;

    public function __construct($quotationId)
    {
        $this->quotationId = $quotationId;
    }
    public function model(array $row): Model|null
    {
        $description = $row['item_description'] ?? trim($row['description']) ?? null;

        if (blank($description)) {
            return null;
        }

        $quantity = (float) ($row['quantity'] ?? 0);
        $rate = (float) ($row['price_per_unit'] ?? 0);

        return new QuotationItem([
            'quotation_id' => $this->quotationId,
            'pr' => $row['pr'] ?? null,
            'description' => $description,
            'unit' => 'Each',
            'quantity' => $quantity,
            'rate_per_unit' => $rate,
            'line_total' => $quantity * $rate,
        ]);
    }
}
