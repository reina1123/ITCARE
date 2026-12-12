<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('order_status_logs')) return;
        Schema::create('order_status_logs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('order_id')->index();
            $t->string('field', 10); // status | payment
            $t->string('from_value', 20)->nullable();
            $t->string('to_value', 20);
            $t->string('note', 255)->nullable();
            $t->unsignedBigInteger('changed_by')->nullable()->index();
            $t->timestamps();
        });
    }

    public function down(): void {}
};
