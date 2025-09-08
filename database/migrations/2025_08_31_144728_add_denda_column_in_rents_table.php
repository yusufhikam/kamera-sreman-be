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
            $table->bigInteger('late_fee_amount')->nullable()->after('total_price');
        });

        Schema::table('units', function (Blueprint $table) {
            $table->bigInteger('late_fee_amount_per_day')->nullable()->after('price_per_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Schema::table('rents', function (Blueprint $table) {
            $table->dropColumn('late_fee_amount');
        });

        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('late_fee_amount_per_day');
        });
    }
};