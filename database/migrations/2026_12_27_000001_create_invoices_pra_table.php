<?php

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices_pra', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignIdFor(Company::class)->nullable()->constrained('companies')->cascadeOnDelete();
            $table->bigInteger('invoice_number')->unique();
            $table->date('date')->nullable();
            $table->bigInteger('po_number')->nullable();
            $table->string('pay_method')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices_pra');
    }
};
