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
        Schema::table('config', function (Blueprint $table) {
            if (!Schema::hasColumn('config', 'whatsapp_simulasi_elektronik')) {
                $table->text('whatsapp_simulasi_elektronik')->nullable();
            }
            if (!Schema::hasColumn('config', 'whatsapp_simulasi_emas')) {
                $table->text('whatsapp_simulasi_emas')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('config', function (Blueprint $table) {
            $cols = array_filter(
                ['whatsapp_simulasi_elektronik', 'whatsapp_simulasi_emas'],
                fn ($col) => Schema::hasColumn('config', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
