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
        Schema::create('item_pedido_sabor', function (Blueprint $table) {
            $table->foreignId('id_item')->constrained('item_pedido', 'id_item');
            $table->foreignId('id_sabor')->constrained('sabor', 'id_sabor');

            $table->primary(['id_item', 'id_sabor']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_pedido_sabor');
    }
};
