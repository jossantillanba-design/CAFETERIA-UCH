<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Imágenes subidas desde el panel (productos y carrusel de menús).
     * Vercel tiene el disco de solo lectura, por eso se guardan en la base de datos.
     */
    public function up(): void
    {
        if (Schema::hasTable('imagenes')) {
            return; // ya creada automáticamente por la app
        }

        Schema::create('imagenes', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre')->nullable();
            $table->string('mime', 50);
            $table->longText('contenido'); // base64
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes');
    }
};
