<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_import_id')->constrained()->cascadeOnDelete();
            $table->string('sap_id', 20);
            $table->string('company_name')->nullable();
            $table->string('sales_org', 10);
            $table->decimal('gross_amount', 15, 2);
            $table->char('currency', 3);
            $table->decimal('gross_eur', 15, 6)->nullable();
            $table->boolean('is_storno')->default(false);
            $table->unsignedInteger('row_number');
            $table->text('parse_error')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('sales_import_id');
            $table->index('sap_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_entries');
    }
};
