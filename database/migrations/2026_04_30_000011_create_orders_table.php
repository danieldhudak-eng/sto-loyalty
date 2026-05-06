<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('bonus_id')->constrained()->restrictOnDelete();
            $table->foreignId('points_spend_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['pending', 'on_hold', 'accepted', 'declined', 'delivered', 'downloaded'])
                  ->default('pending');
            $table->string('variant_selected', 10)->nullable();
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->json('delivery_address')->nullable();
            $table->text('admin_note')->nullable();
            $table->text('declined_reason')->nullable();
            $table->unsignedBigInteger('refund_credit_id')->nullable();
            $table->unsignedTinyInteger('download_count')->default(0);
            $table->timestamp('last_downloaded_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('declined_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index(['status', 'created_at']);
            $table->index('bonus_id');
        });

        // FK back to points_credits (created after both tables exist)
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('refund_credit_id')->references('id')->on('points_credits')->nullOnDelete();
        });

        // FK from points_spends.order_id back to orders
        Schema::table('points_spends', function (Blueprint $table) {
            $table->foreign('order_id')->references('id')->on('orders')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('points_spends', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });
        Schema::dropIfExists('orders');
    }
};
