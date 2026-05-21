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
        Schema::create('dispatches', function (Blueprint $table) {

            $table->id();

            $table->string('code')->unique();

            $table->date('dispatch_date');

            $table->string('vehicle');

            $table->string('driver');

            $table->enum('status', [
                'programado',
                'en_preparacion',
                'en_ruta',
                'finalizado',
                 'cancelado'
            ])->default('programado');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatches');
    }
};
