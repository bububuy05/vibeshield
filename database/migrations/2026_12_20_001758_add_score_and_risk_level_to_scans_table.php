<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scans', function (Blueprint $table) {
            if (!Schema::hasColumn('scans', 'score')) {
                $table->integer('score')->default(0);
            }

            if (!Schema::hasColumn('scans', 'risk_level')) {
                $table->string('risk_level')->default('Perlu Review');
            }
        });
    }

    public function down(): void
    {
        Schema::table('scans', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['score', 'risk_level'],
                fn (string $column) => Schema::hasColumn('scans', $column)
            ));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};