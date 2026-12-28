<?php

use App\Models\InvoicePra;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoice_pra_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(InvoicePra::class, 'invoice_pra_id')->nullable()->constrained('invoices_pra')->cascadeOnDelete();
            $table->longText('description')->nullable();
            $table->string('unit')->nullable();
            $table->double('quantity')->default(0);
            $table->double('price_per_unit')->default(0);
            $table->double('amount_excluding_sale_tax')->default(0);
            $table->double('plus_gs_t16')->default(0);
            $table->double('line_total')->default(0);
            $table->unsignedInteger('position')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_pra_items');
    }
};
