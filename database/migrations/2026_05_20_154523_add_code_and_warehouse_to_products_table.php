<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AGREGA CÓDIGO Y BODEGA A PRODUCTOS
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            if (!Schema::hasColumn('products', 'code')) {
                $table->string('code')
                    ->unique()
                    ->after('id');
            }

            if (!Schema::hasColumn('products', 'warehouse')) {
                $table->string('warehouse')
                    ->nullable()
                    ->after('code');
            }
        });
    }

    /**
     * ELIMINA CÓDIGO Y BODEGA DE PRODUCTOS
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            if (Schema::hasColumn('products', 'warehouse')) {
                $table->dropColumn('warehouse');
            }

            if (Schema::hasColumn('products', 'code')) {
                $table->dropColumn('code');
            }
        });
    }
};