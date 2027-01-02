<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Status poslanog eRačuna kod primatelja (FINA): zaprimljen, prihvaćen, odbijen… s razlogom i napomenom. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('racuni', function (Blueprint $table) {
            $table->string('eracun_status', 30)->nullable()->after('eracun_fina_id');
            $table->string('eracun_status_razlog', 60)->nullable()->after('eracun_status');
            $table->text('eracun_status_napomena')->nullable()->after('eracun_status_razlog');
            $table->timestamp('eracun_status_at')->nullable()->after('eracun_status_napomena');
        });
    }

    public function down(): void
    {
        Schema::table('racuni', function (Blueprint $table) {
            $table->dropColumn(['eracun_status', 'eracun_status_razlog', 'eracun_status_napomena', 'eracun_status_at']);
        });
    }
};
