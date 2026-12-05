<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapor_pagelaran', function (Blueprint $table) {
            $table->unsignedTinyInteger('nilai_wiraga')->nullable();
            $table->unsignedTinyInteger('nilai_wirama')->nullable();
            $table->unsignedTinyInteger('nilai_wirasa')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rapor_pagelaran', function (Blueprint $table) {
            $table->dropColumn(['nilai_wiraga', 'nilai_wirama', 'nilai_wirasa']);
        });
    }
};
