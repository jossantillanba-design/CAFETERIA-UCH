<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

class Imagen extends Model
{
    protected $table = 'imagenes';

    protected $fillable = ['nombre', 'mime', 'contenido'];

    /**
     * Crea la tabla la primera vez que se necesita, para no depender de ejecutar
     * `php artisan migrate` en producción (en Vercel no se ejecuta solo).
     */
    public static function asegurarTabla(): void
    {
        if (Schema::hasTable('imagenes')) {
            return;
        }

        Schema::create('imagenes', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre')->nullable();
            $table->string('mime', 50);
            $table->longText('contenido');
            $table->timestamps();
        });
    }

    public static function desdeArchivo(UploadedFile $archivo): self
    {
        static::asegurarTabla();

        return static::create([
            'nombre' => mb_substr($archivo->getClientOriginalName(), 0, 255),
            'mime' => $archivo->getMimeType() ?: 'image/jpeg',
            'contenido' => base64_encode(file_get_contents($archivo->getRealPath())),
        ]);
    }

    public function getUrlAttribute(): string
    {
        return '/media/'.$this->id;
    }

    /** Borra la imagen si la ruta guardada apunta a /media/{id}. Devuelve true si era una imagen de la BD. */
    public static function eliminarPorRuta(?string $ruta): bool
    {
        if ($ruta && preg_match('#^/media/(\d+)$#', $ruta, $coincidencia)) {
            static::whereKey((int) $coincidencia[1])->delete();

            return true;
        }

        return false;
    }
}
