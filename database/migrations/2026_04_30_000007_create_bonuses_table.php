<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bonus_category_id')->constrained()->restrictOnDelete();
            $table->string('slug', 80)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['digital', 'physical']);
            $table->unsignedInteger('cost_points');
            $table->unsignedInteger('stock')->default(0);
            $table->json('variants')->nullable(); // {"S":12,"M":18,...}
            $table->string('digital_asset_path', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['type', 'is_active']);
            $table->index('bonus_category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonuses');
    }
};
