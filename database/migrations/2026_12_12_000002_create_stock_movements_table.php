<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tanpa foreign key agar aman dipasang pada database lama dengan tipe id apa pun.
    public function up(): void
    {
        if (Schema::hasTable('stock_movements')) return;
        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('product_id');
            $t->unsignedBigInteger('store_id');
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->unsignedBigInteger('order_id')->nullable()->index();
            $t->string('type', 20);
            $t->integer('quantity');
            $t->integer('stock_before');
            $t->integer('stock_after');
            $t->string('reason', 255);
            $t->timestamps();
            $t->index(['product_id', 'store_id']);
        });
    }

    // Riwayat sengaja tidak dihapus saat rollback.
    public function down(): void {}
};
