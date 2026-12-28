<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['invoices', 'invoices_pra', 'delivery_challans', 'ses'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $columnsToDrop = array_values(array_filter(
                ['signature_text', 'signature_file'],
                fn (string $column) => Schema::hasColumn($tableName, $column),
            ));

            if ($columnsToDrop !== []) {
                Schema::table($tableName, function (Blueprint $table) use ($columnsToDrop) {
                    $table->dropColumn($columnsToDrop);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['invoices', 'invoices_pra', 'delivery_challans', 'ses'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'signature_text')) {
                    $table->string('signature_text')->nullable();
                }

                if (!Schema::hasColumn($tableName, 'signature_file')) {
                    if (in_array($tableName, ['delivery_challans', 'ses'], true)) {
                        $table->longText('signature_file')->nullable();
                    } else {
                        $table->string('signature_file')->nullable();
                    }
                }
            });
        }
    }
};
