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
        Schema::table('rent_items', function (Blueprint $table) {
            $table->string('unit_name')->after('unit_id');
            $table->string('unit_type')->after('unit_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rent_items', function (Blueprint $table) {
            $table->dropColumn('unit_name');
            $table->dropColumn('unit_type');
        });
    }
};