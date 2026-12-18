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
        Schema::table('utm_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('utm_logs', 'utm_gpb')) {
                $table->string('utm_gpb', 150)->nullable()->after('utm_content');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('utm_logs', function (Blueprint $table) {
            if (Schema::hasColumn('utm_logs', 'utm_gpb')) {
                $table->dropColumn('utm_gpb');
            }
        });
    }
};
