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
        Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('table_id')->nullable()->constrained('tables')->nullOnDelete();
    $table->string('no_nota')->unique();
    $table->unsignedInteger('total_harga');
    $table->enum('status_bayar', ['unpaid', 'paid'])->default('paid');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
