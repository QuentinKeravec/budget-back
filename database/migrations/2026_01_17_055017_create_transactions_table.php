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
            $table->string('label');
            $table->decimal('amount', 15, 2)->default(0.00);
            $table->foreignId('from_account_id')->nullable();
            $table->foreignId('to_account_id')->nullable();
            $table->string('description')->nullable();
            $table->foreignId('transaction_type_id');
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
