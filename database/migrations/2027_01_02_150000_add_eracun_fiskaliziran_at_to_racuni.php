<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('racuni', function (Blueprint $table) {
            $table->timestamp('eracun_fiskaliziran_at')->nullable()->after('eracun_fisk_status');
        });
    }

    public function down(): void
    {
        Schema::table('racuni', function (Blueprint $table) {
            $table->dropColumn('eracun_fiskaliziran_at');
        });
    }
};
