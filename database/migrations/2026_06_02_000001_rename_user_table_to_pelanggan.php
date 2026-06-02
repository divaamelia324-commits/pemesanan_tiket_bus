<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user')) {
            Schema::table('pemesanan', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });

            Schema::rename('user', 'pelanggan');

            Schema::table('pemesanan', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('pelanggan')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pelanggan')) {
            Schema::table('pemesanan', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });

            Schema::rename('pelanggan', 'user');

            Schema::table('pemesanan', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('user')->cascadeOnDelete();
            });
        }
    }
};
