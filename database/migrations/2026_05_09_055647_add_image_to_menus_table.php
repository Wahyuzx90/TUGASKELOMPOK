<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Jalankan: php artisan migrate
     * Atau jika fresh: php artisan migrate:fresh --seed
     */
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Tambah kolom image setelah kolom emoji
            $table->string('image')->nullable()->after('emoji');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};