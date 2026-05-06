<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_imports', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->char('file_hash', 64);
            $table->char('period', 7); // YYYY-MM
            $table->string('sales_org', 10)->nullable();
            $table->enum('status', ['uploaded', 'previewed', 'committed', 'reverted', 'failed'])->default('uploaded');
            $table->unsignedInteger('row_count')->nullable();
            $table->unsignedInteger('customer_count')->nullable();
            $table->unsignedBigInteger('total_points')->nullable();
            $table->timestamp('committed_at')->nullable();
            $table->timestamp('reverted_at')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('committed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('file_hash');
            $table->index('period');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_imports');
    }
};
