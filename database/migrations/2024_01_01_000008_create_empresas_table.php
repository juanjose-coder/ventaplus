<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Datos del emisor de los comprobantes. Es una tabla de un solo registro.
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('ruc', 11);
            $table->string('razon_social', 150);
            $table->string('nombre_comercial', 150)->nullable();
            $table->string('direccion_fiscal', 200);              // domicilio fiscal
            $table->string('direccion_establecimiento', 200)->nullable(); // punto de emisión
            $table->string('telefono', 20)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('logo', 200)->nullable();              // ruta dentro de public/
            $table->string('serie_boleta', 4)->default('B001');   // la serie de boleta empieza con B
            $table->string('serie_factura', 4)->default('F001');  // la serie de factura empieza con F
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
