<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', fn (Blueprint $t) => $t->boolean('is_active')->default(true)->after('password'));
        }
    }

    // Kolom sengaja tidak dihapus: bisa saja sudah ada sebelum migration ini.
    public function down(): void {}
};
