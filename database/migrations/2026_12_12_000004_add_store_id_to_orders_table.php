<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'store_id')) {
            Schema::table('orders', fn (Blueprint $t) => $t->unsignedBigInteger('store_id')->nullable()->after('user_id')->index());
        }
        // Isi dari catatan checkout tahap 2 ("Ambil di toko: X" / "Dikirim dari toko: X")
        foreach (DB::table('stores')->get(['id', 'name']) as $s) {
            DB::table('orders')->whereNull('store_id')
                ->whereIn('notes', ["Ambil di toko: {$s->name}", "Dikirim dari toko: {$s->name}"])
                ->update(['store_id' => $s->id]);
        }
    }

    public function down(): void {}
};
