<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sap_id', 20)->unique();
            $table->string('company_name');
            $table->string('city', 100)->nullable();
            $table->string('sales_org', 10);
            $table->char('currency', 3)->default('EUR');
            $table->string('email')->nullable();
            $table->enum('status', ['pending_invite', 'active', 'suspended'])->default('pending_invite');
            $table->json('delivery_address')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('sales_org');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
