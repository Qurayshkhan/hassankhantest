<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Services\ImportService;
use Illuminate\Support\Facades\DB;
class ImportController extends Controller
{
    public $importService;

    public function __construct(ImportService $importService)
    {

        $this->importService = $importService;
    }
    public function create()
    {
        return Inertia::render('Imports/Create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:quotations,delivery-challans,invoices,ses',
            'date' => 'required',
            'file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
        ]);

        try {
            DB::beginTransaction();

            $this->importService->import(
                $validated['type'],
                $validated['file'],
                $validated['date']
            );

            DB::commit();

            Inertia::flash('toast', [
                'type' => 'success',
                'message' => __('Import completed successfully.')
            ]);

            return to_route('imports.create');

        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            Inertia::flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);

            return to_route('imports.create');
        }
    }

}
