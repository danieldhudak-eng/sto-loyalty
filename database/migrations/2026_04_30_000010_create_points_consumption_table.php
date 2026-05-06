<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_consumption', function (Blueprint $table) {
            $table->id();
            $table->foreignId('points_spend_id')->constrained()->cascadeOnDelete();
            $table->foreignId('points_credit_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('amount');
            $table->timestamp('created_at')->useCurrent();

            $table->index('points_spend_id');
            $table->index('points_credit_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_consumption');
    }
};
