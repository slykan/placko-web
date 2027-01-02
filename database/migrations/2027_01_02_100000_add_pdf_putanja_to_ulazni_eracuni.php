<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulazni_eracuni', function (Blueprint $table) {
            $table->string('pdf_putanja')->nullable()->after('xml');
        });
    }

    public function down(): void
    {
        Schema::table('ulazni_eracuni', function (Blueprint $table) {
            $table->dropColumn('pdf_putanja');
        });
    }
};
