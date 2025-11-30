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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name', 50);
            $table->decimal('amount', 10, 2);
            $table->string('transaction_type', 10);
            $table->string('category', 25)->nullable();
            $table->string('note', 150)->nullable();
            
            $table->decimal('original_amount', 10, 2)->nullable();
            $table->string('original_currency', 3)->default('USD');
            $table->decimal('exchange_rate', 15, 6)->default(1.0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
