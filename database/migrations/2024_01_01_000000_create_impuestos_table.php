<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impuestos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->unique();          // IGV, Exonerado, ISC...
            $table->decimal('porcentaje', 5, 2);             // 18.00, 0.00, ...
            $table->boolean('es_defecto')->default(false);   // el que se preselecciona en el producto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impuestos');
    }
};
