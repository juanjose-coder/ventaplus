<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos');
            $table->unsignedInteger('cantidad');
            $table->string('unidad', 5)->default('NIU');
            $table->decimal('valor_unitario', 12, 4);    // precio sin impuesto
            $table->decimal('precio', 10, 2);            // precio unitario con impuesto
            $table->decimal('importe', 10, 2);           // cantidad x precio (impuesto incluido)
            // Copia del impuesto aplicado: si mañana cambia el IGV, la venta antigua no se altera
            $table->string('impuesto_nombre', 50);
            $table->decimal('impuesto_tasa', 5, 2);
            $table->decimal('subtotal', 10, 2);          // importe sin impuesto
            $table->decimal('monto_impuesto', 10, 2);    // importe - subtotal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_ventas');
    }
};
