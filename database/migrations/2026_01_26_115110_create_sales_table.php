<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_no')->unique();

            $table->foreignId('user_id')->constrained();
            $table->foreignId('customer_id')->nullable()->constrained();

            // Financials
            $table->decimal('subtotal', 10, 2);
            $table->foreignId('discount_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('vat_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            // Payment
            $table->decimal('paid_amount', 12, 2);
            $table->string('payment_type');
            $table->timestamp('sale_date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
