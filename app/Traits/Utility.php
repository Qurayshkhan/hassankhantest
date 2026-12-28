<?php

namespace App\Traits;

use App\Models\Company;
use App\Models\DeliveryChallan;
use App\Models\Invoice;
use App\Models\InvoicePra;
use App\Models\Quotation;
use App\Models\Ses;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait Utility
{
    public function getChallanByChallanNumber($number)
    {
        return DeliveryChallan::withTrashed()->where('challan_number', $number)->first();
    }

    public function generateChallanNumber(): string
    {
        $number = 3077;
        do {
            $number++;
        } while ($this->getChallanByChallanNumber($number) !== null);
        return $number;
    }
    public function getQuotationByNumber($number)
    {
        return Quotation::withTrashed()->where('quotation_number', $number)->first();
    }

    public function generateQuotationNumber(): string
    {
        $number = 3338;
        do {
            $number++;
        } while ($this->getQuotationByNumber($number) !== null);
        return $number;
    }

    public function getCompanies()
    {
        return Company::all();
    }

    public function generateDocumentNumber()
    {
        $number = 117;

        do {

            $number++;

        } while ($this->getSesDocumentByNumber($number) !== null);

        return $number;
    }

    public function getSesDocumentByNumber($number)
    {
        return Ses::withTrashed()->where('document_number', $number)->first();
    }

    public function getInvoiceByNumber($number)
    {
        return Invoice::withTrashed()->where('invoice_number', $number)->first();
    }

    public function generateInvoiceNumber()
    {
        $number = 2325;
        do {

            $number++;

        } while ($this->getInvoiceByNumber($number) !== null);

        return $number;
    }


        public function generatePRAInvoiceNumber(): int
    {
        $number = 13;
        do {
            $number++;
        } while (InvoicePra::withTrashed()->where('invoice_number', $number)->exists());

        return $number;
    }
}
