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
        Schema::create('pedido', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->foreignId('id_cliente')->constrained('cliente', 'id_cliente');
            $table->foreignId('id_produto')->constrained('produto');
            $table->decimal('vl_total', 10, 2);
            $table->timestamps('dt_pedido');
            $table->string('ds_observacao', 50)->nullable();
            $table->foreignId('id_status')->constrained('status_pedido', 'id_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido');
    }
};
