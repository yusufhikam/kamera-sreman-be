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
        Schema::table('rents', function (Blueprint $table) {
            $table->enum('payment_status', ['pending', 'confirmed', 'waiting_confirmation', 'paid', 'canceled', 'failed'])->default('pending')->change();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rents', function (Blueprint $table) {
            $table->enum('payment_status', ['pending', 'confirmed', 'waiting_confirmation', 'paid', 'failed'])->default('pending')->change();

        });
    }
};