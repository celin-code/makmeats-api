<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE products MODIFY unit ENUM('lb', 'kg', 'unidad', 'caja') NOT NULL DEFAULT 'lb'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE products MODIFY unit ENUM('kg', 'unidad', 'caja') NOT NULL DEFAULT 'kg'");
    }
};