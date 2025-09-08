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
        Schema::create('rents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->bigInteger('total_price');
            $table->string('jaminan');
            $table->enum('rent_status', ['pending', 'active', 'done', 'canceled']);
            $table->enum('payment_status', ['pending', 'paid', 'dp', 'failed'])->default('pending');
            $table->enum('payment_method', ['bank_transfer', 'cash'])->default('cash');
            $table->string('payment_proof')->nullable();            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rents');
    }
};