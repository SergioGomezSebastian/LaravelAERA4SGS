<?php
 
namespace App\Http\Controllers;
 
class EstadisticasControllerSGS extends Controller
{
    public function __invoke()
    {
        $videojuegos = VideojuegoControllerSGS::catalogo();
 
        $total = count($videojuegos);
        $plataformas = count(array_unique(array_column($videojuegos, 'plataforma')));
        $precioMedio = round(array_sum(array_column($videojuegos, 'precio')) / $total, 2);
 
        return view('estadisticas', compact('total', 'plataformas', 'precioMedio'));
    }
}