<?php

namespace App\Imports;

use App\Models\DeliveryChallanItem;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DeliveryChallanItemImport implements ToModel, WithHeadingRow
{
    public $deliveryChallanId;
    public function __construct($deliveryChallanId)
    {
        $this->deliveryChallanId = $deliveryChallanId;
    }

    public function model(array $row): Model|null
    {
        $description = $row['item_description'] ?? trim($row['description']) ?? null;

        if (blank($description)) {
            return null;
        }

        return new DeliveryChallanItem([
            'delivery_challan_id' => $this->deliveryChallanId,
            'description' => $description,
            'quantity' => (float) ($row['quantity'] ?? 0),
            'unit' => $row['unit'] ?? 'Each',
        ]);
    }
}
