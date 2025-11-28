<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tipo_producto_id')->constrained('tipo_productos')->onDelete('cascade');
        $table->string('nombre');
        $table->text('descripcion')->nullable();
        $table->decimal('precio_original', 12, 2)->default(0); // remate desde 0
        $table->decimal('precio_actual', 12, 2)->default(0);
        $table->unsignedInteger('stock')->default(0);
        $table->string('imagen')->nullable();
        $table->boolean('activo')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
