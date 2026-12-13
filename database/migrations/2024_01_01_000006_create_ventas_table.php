<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_comprobante', 10);              // boleta | factura
            $table->string('serie', 4);                          // B001, F001
            $table->unsignedInteger('correlativo');              // 1, 2, 3...
            $table->string('numero', 30)->unique();              // B001-00000001
            $table->foreignId('cliente_id')->constrained('clientes');
            // Copia de los datos del cliente al emitir (el comprobante no cambia si luego se edita el cliente)
            $table->string('cliente_nombre', 150);
            $table->string('cliente_tipo_doc', 1);               // 1 = DNI, 6 = RUC, 0 = sin documento
            $table->string('cliente_documento', 11)->nullable();
            $table->string('cliente_direccion', 200)->nullable();
            // Copia de los datos de la empresa emisora al emitir
            $table->json('emisor');
            $table->foreignId('user_id')->constrained('users');
            $table->dateTime('fecha');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('impuestos', 10, 2);       // suma de los impuestos de todas las líneas
            $table->decimal('total', 10, 2);
            $table->timestamps();

            $table->unique(['serie', 'correlativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
