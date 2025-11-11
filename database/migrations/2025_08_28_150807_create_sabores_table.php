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
        Schema::create('sabores', function (Blueprint $table) {
            $table->id('id_sabor');
            $table->string('nm_sabor', 30);
            $table->string('ds_ingredientes', 50);
            $table->decimal('vl_adicional', 10, 2);
            $table->string('foto_sabor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sabores');
    }
};
