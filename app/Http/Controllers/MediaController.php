<?php

namespace App\Http\Controllers;

use App\Models\Imagen;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    public function show(int $imagen): Response
    {
        $registro = Imagen::findOrFail($imagen);

        return response(base64_decode($registro->contenido), 200, [
            'Content-Type' => $registro->mime,
            // Cada reemplazo crea un id nuevo, así que se puede cachear sin riesgo.
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
