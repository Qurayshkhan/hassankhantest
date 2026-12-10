<?php

namespace App\Traits;

use App\Models\Company;
use App\Models\DeliveryChallan;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Ses;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait Utility
{
    public function getChallanByChallanNumber($number)
    {
        return DeliveryChallan::where('challan_number', $number)->first();
    }

    public function generateChallanNumber(): string
    {
        return DB::transaction(function () {

            $latestChallan = DeliveryChallan::whereRaw(
                'challan_number REGEXP "^[0-9]+$"'
            )
                ->whereRaw('CAST(challan_number AS UNSIGNED) >= 1001')
                ->whereRaw('CAST(challan_number AS UNSIGNED) < 100000000')
                ->orderByRaw('CAST(challan_number AS UNSIGNED) DESC')
                ->lockForUpdate()
                ->first();

            $nextSequence = $latestChallan
                ? ((int) $latestChallan->challan_number + 1)
                : 1001;

            return (string) $nextSequence;
        });
    }
    public function getQuotationByNumber($number)
    {
        return Quotation::where('quotation_number', $number)->first();
    }


    public function generateQuotationNumber(): string
    {
        return DB::transaction(function () {

            $latestQuotation = Quotation::whereRaw(
                'quotation_number REGEXP "^[0-9]+$"'
            )
                ->whereRaw('CAST(quotation_number AS UNSIGNED) >= 1001')
                ->whereRaw('CAST(quotation_number AS UNSIGNED) < 100000000')
                ->orderByRaw('CAST(quotation_number AS UNSIGNED) DESC')
                ->lockForUpdate()
                ->first();

            $nextSequence = $latestQuotation
                ? ((int) $latestQuotation->quotation_number + 1)
                : 1001;

            return (string) $nextSequence;
        });
    }

    public function getCompanies()
    {
        return Company::all();
    }

    public function generateDocumentNumber(): string
    {
        return DB::transaction(function () {

            $latestSes = Ses::whereRaw(
                'id REGEXP "^[0-9]+$"'
            )
                ->whereRaw('CAST(id AS UNSIGNED) >= 1001')
                ->whereRaw('CAST(id AS UNSIGNED) < 100000000')
                ->orderByRaw('CAST(id AS UNSIGNED) DESC')
                ->lockForUpdate()
                ->first();

            $nextSequence = $latestSes
                ? ((int) $latestSes->id + 1)
                : 1001;

            return (string) $nextSequence;
        });
    }

    public function getSesDocumentByNumber($number)
    {
        return Ses::where('document_number', $number)->first();
    }

    public function getInvoiceByNumber($number)
    {
        return Invoice::where('invoice_number', $number)->first();
    }

    public function generateInvoiceNumber(): string
    {
        return DB::transaction(function () {

            $latestInvoice = Invoice::whereRaw(
                'invoice_number REGEXP "^[0-9]+$"'
            )
                ->whereRaw('CAST(invoice_number AS UNSIGNED) >= 1001')
                ->whereRaw('CAST(invoice_number AS UNSIGNED) < 100000000')
                ->orderByRaw('CAST(invoice_number AS UNSIGNED) DESC')
                ->lockForUpdate()
                ->first();

            $nextSequence = $latestInvoice
                ? ((int) $latestInvoice->invoice_number + 1)
                : 1001;

            return (string) $nextSequence;
        });
    }
}
