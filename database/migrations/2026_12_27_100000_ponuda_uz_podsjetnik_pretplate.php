<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ponude', function (Blueprint $table) {
            $table->foreignId('pretplata_id')->nullable()->after('klijent_id')->constrained('pretplate')->nullOnDelete();
        });

        Schema::table('tvrtka_postavke', function (Blueprint $table) {
            $table->boolean('pretplate_salji_ponudu')->default(true)->after('pretplate_email_cc');
        });
    }

    public function down(): void
    {
        Schema::table('ponude', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pretplata_id');
        });

        Schema::table('tvrtka_postavke', function (Blueprint $table) {
            $table->dropColumn('pretplate_salji_ponudu');
        });
    }
};
