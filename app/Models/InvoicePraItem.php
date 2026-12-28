<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['invoice_pra_id', 'description', 'unit', 'quantity', 'price_per_unit', 'amount_excluding_sale_tax', 'plus_gs_t16', 'line_total', 'position'])]
class InvoicePraItem extends Model
{
    use SoftDeletes;

    protected $table = 'invoice_pra_items';

    public function invoice()
    {
        return $this->belongsTo(InvoicePra::class, 'invoice_pra_id');
    }
}
