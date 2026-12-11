<?php

namespace App\Services;

use App\Repositories\DeliveryChallanRepository;
use App\Repositories\InvoiceRepository;
use App\Repositories\QuotationRepository;
use App\Repositories\SesRepository;
use App\Traits\Utility;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\QuotationItemImport;
use Carbon\Carbon;

class ImportService
{
    use Utility;
    public $quotationRepository, $deliveryChallanRepository, $invoiceRepository, $sesRepository;

    public function __construct(QuotationRepository $quotationRepository, DeliveryChallanRepository $deliveryChallanRepository, InvoiceRepository $invoiceRepository, SesRepository $sesRepository)
    {
        $this->quotationRepository = $quotationRepository;
        $this->deliveryChallanRepository = $deliveryChallanRepository;
        $this->invoiceRepository = $invoiceRepository;
        $this->sesRepository = $sesRepository;

    }
    public function import($type, $file, $date)
    {
        switch ($type) {
            case 'quotations':
                return $this->bulkCreateQuotation($file, $date);
            case 'delivery-challans':
                // Handle delivery challans import
                break;
            case 'invoices':
                // Handle invoices import
                break;
            case 'ses':
                // Handle ses import
                break;
            default:
                // Handle unknown type
                break;
        }
    }

    public function bulkCreateQuotation($file, $date)
    {

        $quotation = $this->quotationRepository->create(['date' => Carbon::createFromDate($date)->format('Y-m-d') , 'user_id' => Auth::id(), 'company_id' => 1, 'quotation_number' => $this->generateQuotationNumber(), 'validity' => 7]);

        Excel::import(
            new QuotationItemImport($quotation->id),
            $file
        );

        return $quotation;

    }

}
