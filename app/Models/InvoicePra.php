<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['invoice_number', 'date', 'po_number', 'pay_method', 'company_id', 'user_id'])]
class InvoicePra extends Model
{
    use SoftDeletes;

    protected $table = 'invoices_pra';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function items()
    {
        return $this->hasMany(InvoicePraItem::class, 'invoice_pra_id')->orderBy('position')->orderBy('id');
    }
}
