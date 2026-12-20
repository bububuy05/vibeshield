<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('scans')) {
            Schema::create('scans', function (Blueprint $table) {
                $table->id();
                $table->string('target_url', 2048);
                $table->string('host')->nullable();
                $table->integer('score')->default(0);
                $table->string('risk_level')->default('Perlu Review');
                $table->string('status')->default('Selesai');
                $table->json('findings')->nullable();
                $table->timestamp('scanned_at')->nullable();
                $table->timestamps();
            });

            return;
        }

        if (Schema::hasColumn('scans', 'url') && !Schema::hasColumn('scans', 'target_url')) {
            Schema::table('scans', function (Blueprint $table) {
                $table->renameColumn('url', 'target_url');
            });
        }

        Schema::table('scans', function (Blueprint $table) {
            if (!Schema::hasColumn('scans', 'target_url')) {
                $table->string('target_url', 2048)->after('id');
            } else {
                $table->string('target_url', 2048)->change();
            }

            if (!Schema::hasColumn('scans', 'host')) {
                $table->string('host')->nullable();
            }

            if (!Schema::hasColumn('scans', 'score')) {
                $table->integer('score')->default(0);
            }

            if (!Schema::hasColumn('scans', 'risk_level')) {
                $table->string('risk_level')->default('Perlu Review');
            }

            if (!Schema::hasColumn('scans', 'status')) {
                $table->string('status')->default('Selesai');
            }

            if (!Schema::hasColumn('scans', 'findings')) {
                $table->json('findings')->nullable();
            }

            if (!Schema::hasColumn('scans', 'scanned_at')) {
                $table->timestamp('scanned_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('scans') && Schema::hasColumn('scans', 'target_url') && !Schema::hasColumn('scans', 'url')) {
            Schema::table('scans', function (Blueprint $table) {
                $table->renameColumn('target_url', 'url');
            });

            Schema::table('scans', function (Blueprint $table) {
                $table->string('url', 255)->change();
            });
        }
    }
};
