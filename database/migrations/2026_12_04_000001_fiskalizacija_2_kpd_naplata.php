<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fiskalizacija 2.0:
 * - KPD 2025 šifra (NN.NN.NN) na usluzi i na stavci računa (obavezna na svakoj stavci eRačuna)
 * - FINA ID poslanog eRačuna, status fiskalizacije eRačuna
 * - eIzvještavanje o naplati (PAYMENT_RECEIVED) — kada i s kojim podacima je prijavljeno
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usluge', function (Blueprint $table) {
            $table->string('kpd', 8)->nullable()->after('naziv');
        });

        Schema::table('racun_stavke', function (Blueprint $table) {
            $table->string('kpd', 8)->nullable()->after('opis');
        });

        Schema::table('racuni', function (Blueprint $table) {
            $table->unsignedBigInteger('eracun_fina_id')->nullable()->after('eracun_poruka_id');
            $table->string('eracun_fisk_status', 40)->nullable()->after('eracun_fina_id');
            $table->text('eracun_fisk_poruka')->nullable()->after('eracun_fisk_status');
            $table->timestamp('eracun_fisk_provjeren_at')->nullable()->after('eracun_fisk_poruka');
            $table->timestamp('naplata_prijavljena_at')->nullable()->after('eracun_fisk_provjeren_at');
            $table->decimal('naplata_iznos', 12, 2)->nullable()->after('naplata_prijavljena_at');
            $table->date('naplata_datum')->nullable()->after('naplata_iznos');
            $table->string('naplata_nacin', 1)->nullable()->after('naplata_datum');
            $table->text('naplata_greska')->nullable()->after('naplata_nacin');
        });
    }

    public function down(): void
    {
        Schema::table('racuni', function (Blueprint $table) {
            $table->dropColumn([
                'eracun_fina_id', 'eracun_fisk_status', 'eracun_fisk_poruka', 'eracun_fisk_provjeren_at',
                'naplata_prijavljena_at', 'naplata_iznos', 'naplata_datum', 'naplata_nacin', 'naplata_greska',
            ]);
        });
        Schema::table('racun_stavke', fn (Blueprint $table) => $table->dropColumn('kpd'));
        Schema::table('usluge', fn (Blueprint $table) => $table->dropColumn('kpd'));
    }
};
