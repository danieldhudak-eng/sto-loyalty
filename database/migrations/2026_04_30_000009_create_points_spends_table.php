<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_spends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            // order_id added after orders table via foreign key — see migration 000011
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedInteger('amount');
            $table->enum('type', ['order', 'storno', 'expiry', 'manual_debit']);
            $table->foreignId('sales_import_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('customer_id');
            $table->index('order_id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_spends');
    }
};
