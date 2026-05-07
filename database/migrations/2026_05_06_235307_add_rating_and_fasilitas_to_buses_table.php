<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('buses', function (Blueprint $table) {
        // Kita tambah rating saja, karena 'facilities' sudah ada di seeder kamu
        $table->decimal('rating', 3, 1)->default(5.0)->after('name'); 
    });
}

public function down(): void
{
    Schema::table('buses', function (Blueprint $table) {
        $table->dropColumn(['rating', 'fasilitas']);
    });
}
};
