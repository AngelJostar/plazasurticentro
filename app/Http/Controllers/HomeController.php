<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Array de imágenes, pueden ser rutas relativas o absolutas
        $images = [
            'img/banners/BANNER_PODRUCTOS.jpg',
            'img/banners/ESPACIOS_DISPONIBLES.jpg',
        ];

        $imagesMobile = [
            'img/banners/banner-productos-mobil.jpg',
            'img/banners/banner-disponibles-mobil.jpg',
        ];

        return view('home', compact('images', 'imagesMobile'));
    }
}
