<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasIndex('pendaftaran_tari', 'pendaftaran_tari_user_id_index')) {
            Schema::table('pendaftaran_tari', function (Blueprint $table) {
                $table->index('user_id', 'pendaftaran_tari_user_id_index');
            });
        }

        if (Schema::hasIndex('pendaftaran_tari', 'pendaftaran_unique')) {
            Schema::table('pendaftaran_tari', function (Blueprint $table) {
                $table->dropUnique('pendaftaran_unique');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasIndex('pendaftaran_tari', 'pendaftaran_unique')) {
            Schema::table('pendaftaran_tari', function (Blueprint $table) {
                $table->unique(['user_id', 'tarian_id', 'jadwal_id'], 'pendaftaran_unique');
            });
        }

        if (Schema::hasIndex('pendaftaran_tari', 'pendaftaran_tari_user_id_index')) {
            Schema::table('pendaftaran_tari', function (Blueprint $table) {
                $table->dropIndex('pendaftaran_tari_user_id_index');
            });
        }
    }
};
