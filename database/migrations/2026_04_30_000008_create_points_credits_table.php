<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_credits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('sales_import_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('amount_initial');
            $table->unsignedInteger('amount_remaining');
            $table->timestamp('credited_at')->useCurrent();
            $table->timestamp('expires_at');
            $table->timestamp('expired_at')->nullable();
            $table->enum('source', ['import', 'refund', 'manual_adjustment']);
            $table->string('source_ref', 50)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            // Primary balance query: customer_id + expires_at + expired_at
            $table->index(['customer_id', 'expires_at']);
            $table->index('sales_import_id');
            $table->index('source');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_credits');
    }
};
