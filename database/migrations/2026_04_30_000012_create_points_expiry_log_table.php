<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_expiry_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('points_credit_id')->constrained()->restrictOnDelete();
            $table->foreignId('points_spend_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('expired_amount');
            $table->date('run_date');
            $table->timestamp('expired_at')->useCurrent();

            // Idempotency: one expiry log per credit per run date
            $table->unique(['points_credit_id', 'run_date']);
            $table->index('run_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_expiry_log');
    }
};
