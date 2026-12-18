<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tvrtka_postavke', function (Blueprint $table) {
            $table->timestamp('eracun_provjereno_at')->nullable();
            $table->unsignedInteger('eracun_provjera_ukupno')->nullable();
            $table->unsignedInteger('eracun_provjera_novih')->nullable();
            $table->string('eracun_provjera_greska', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tvrtka_postavke', function (Blueprint $table) {
            $table->dropColumn(['eracun_provjereno_at', 'eracun_provjera_ukupno', 'eracun_provjera_novih', 'eracun_provjera_greska']);
        });
    }
};
