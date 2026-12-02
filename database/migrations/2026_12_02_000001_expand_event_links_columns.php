<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->text('portofolio_link')->nullable()->change();
            $table->text('sinopsis_link')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('portofolio_link', 255)->nullable()->change();
            $table->string('sinopsis_link', 255)->nullable()->change();
        });
    }
};
