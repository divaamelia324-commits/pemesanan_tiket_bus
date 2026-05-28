<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bus', function (Blueprint $table) {
            $table->dropColumn('layout_type');
        });
    }

    public function down(): void
    {
        Schema::table('bus', function (Blueprint $table) {
            $table->string('layout_type')->default('minibus')->after('class_type');
        });
    }
};
