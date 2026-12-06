<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('rutin_sejak')->nullable();
            $table->unsignedBigInteger('rutin_tarian_id')->nullable();
        });
        Schema::table('pendaftaran_tari', function (Blueprint $table) {
            $table->string('rutin_key')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_tari', fn (Blueprint $table) => $table->dropColumn('rutin_key'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['rutin_sejak', 'rutin_tarian_id']));
    }
};
