<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('payroll_group_id')->nullable()->constrained('payroll_groups')->onDelete('cascade');
            $table->enum('store_number', ['1', '2']);   // Tienda 1 o 2
            $table->date('date_sale');
            $table->decimal('final_price', 10, 2);
            $table->decimal('commission', 10, 2)->default(0);
            $table->integer('points')->default(0);
            $table->enum('payment_method', ['cash', 'qr', 'mixed']);
            $table->json('payment_split')->nullable();  // Ej: {"cash":100,"qr":150}
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
