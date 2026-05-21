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
        Schema::create('dispatch_order', function (Blueprint $table) {

            $table->id();

            $table->foreignId('dispatch_id')
               ->constrained()
               ->cascadeOnDelete();

            $table->foreignId('order_id')
               ->constrained()
               ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
               'dispatch_id',
               'order_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatch_order');
    }
};
