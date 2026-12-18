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
use App\Imports\DeliveryChallanItemImport;
use App\Imports\InvoiceItemImport;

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
                return $this->bulkCreateQuotationItems($file, $date);
            case 'delivery-challans':
                return $this->bulkCreateDeliveryChallanItems($file, $date);
            case 'invoices':
                return $this->bulkCreateInvoiceItems($file, $date);
            case 'ses':
                // Handle ses import
                break;
            default:
                // Handle unknown type
                break;
        }
    }

    public function bulkCreateQuotationItems($file, $date)
    {

        $quotation = $this->quotationRepository->create(['date' => Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d') , 'user_id' => Auth::id(), 'company_id' => 1, 'quotation_number' => $this->generateQuotationNumber(), 'validity' => 7]);

        Excel::import(
            new QuotationItemImport($quotation->id),
            $file
        );

        return $quotation;

    }

    public function bulkCreateDeliveryChallanItems($file, $date)
    {
        $deliveryChallan = $this->deliveryChallanRepository->create([
            'user_id' => Auth::id(),
            'company_id' => 1,
            'challan_number' => $this->generateChallanNumber(),
            'delivery_date' => Carbon::createFromFormat('d/m/Y',$date)->format('Y-m-d'),
        ]);

        Excel::import(new DeliveryChallanItemImport($deliveryChallan->id), $file);

        return $deliveryChallan;
    }

    public function bulkCreateInvoiceItems($file, $date)
    {
        $invoice = $this->invoiceRepository->create([
            'user_id' => Auth::id(),
            'company_id' => 1,
            'invoice_number' => $this->generateInvoiceNumber(),
            'date' => Carbon::createFromFormat('d/m/Y',$date)->format('Y-m-d'),
        ]);

        Excel::import(new InvoiceItemImport($invoice->id), $file);

        return $invoice;
    }

}
