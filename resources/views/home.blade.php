<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Página de Inicio')
@section('meta_description', 'Esta es la meta descripción de la página de inicio')

@section('content')
    {{-- <h1 class="text-3xl font-bold mb-6 text-center">Bienvenido a mi sitio</h1> --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-1 md:gap-2 my-1 md:my-2">
        <div>
            <img src="{{ asset('img/banners/Pasillos_plazasurticentro_1.jpg') }}" alt="pasillos de plaza surticentro">
        </div>
        <div>
            <img src="{{ asset('img/banners/Pasillos_plazasurticentro_2.jpg') }}" alt="pasillos de plaza surticentro">
        </div>
        <div>
            <img src="{{ asset('img/banners/Pasillos_plazasurticentro_3.jpg') }}" alt="pasillos de plaza surticentro">
        </div>
        <div>
            <img src="{{ asset('img/banners/Pasillos_plazasurticentro_4.jpg') }}" alt="pasillos de plaza surticentro">
        </div>
    </div>

    <!-- Carrusel con Swiper -->
    <div class="swiper mySwiper max-w-full mx-auto relative">
        <!-- Contenedor de las diapositivas -->
        <div class="swiper-wrapper">
            @foreach ($images as $image)
                <div class="swiper-slide">
                    <picture>
                        <!-- Cuando la pantalla sea menor a 768px, se carga la imagen móvil -->
                        <source media="(max-width: 768px)" srcset="{{ asset($imagesMobile[$loop->index]) }}">
                        <!-- Por defecto se carga la imagen para escritorio -->
                        <img src="{{ asset($image) }}" alt="Slide" class="w-full h-auto object-cover" />
                    </picture>
                </div>
            @endforeach
        </div>

        <!-- Paginación (puntos) -->
        <div class="swiper-pagination"></div>

        <!-- Flechas de navegación -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
    <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza">
        <p class="text-white text-center text-3xl uppercase montserrat-700 tracking-[0.25rem] py-4">Conoce nuestros
            productos</p>
    </div>
    <div class="flex flex-col items-center mx-auto w-full mb-4">
        <div class="px-1">
            <div class="flex gap-1 md:gap-8 md:px-10 pt-1 md:pt-8">
                <div class="border-container">
                    <a href="{{ route('belleza') }}"><img class="rounded-xl"
                            src="{{ asset('img/banners/categoria-belleza.jpg') }}" alt=""></a>
                </div>
                <div class="border-container">
                    <a href="{{ route('hogar') }}">
                        <img class="rounded-xl" src="{{ asset('img/banners/categoria-hogar.jpg') }}" alt="">
                    </a>
                </div>
                <div class="border-container">
                    <a href="{{ route('moda') }}">
                        <img class="rounded-xl" src="{{ asset('img/banners/categoria-moda.jpg') }}" alt="">
                    </a>
                </div>
            </div>
            <div class="flex gap-1 md:gap-8 md:px-10 py-1 md:py-8">
                <div class="border-container">
                    <a href="{{ route('bisuteria') }}">
                        <img class="rounded-xl w-full" src="{{ asset('img/banners/categoria-bisuteria.jpg') }}"
                            alt="">
                    </a>
                </div>
                <div class="border-container">
                    <a href="{{ route('tecnologia') }}">
                        <img class="rounded-xl w-full" src="{{ asset('img/banners/categoria-tecnologia.jpg') }}"
                            alt="">
                    </a>
                </div>
                <div class="border-container">
                    <a href="{{ route('temporada') }}">
                        <img class="rounded-xl w-full" src="{{ asset('img/banners/categoria-temporada.jpg') }}"
                            alt="">
                    </a>
                </div>
            </div>
            <div class="flex gap-1 md:gap-8 pb-1 md:px-10">
                <div class="border-container">
                    <a href="{{ route('fiestas') }}">
                        <img class="rounded-xl w-full" src="{{ asset('img/banners/categoria-fiesta.jpg') }}"
                            alt="">
                    </a>
                </div>
                <div class="border-container">
                    <a href="{{ route('juguetes') }}">
                        <img class="rounded-xl w-full" src="{{ asset('img/banners/categoria-juguetes.jpg') }}"
                            alt="">
                    </a>
                </div>
                <div class="border-container">
                    <a href="{{ route('papeleria') }}">
                        <img class="rounded-xl w-full" src="{{ asset('img/banners/categoria-papeleria.jpg') }}"
                            alt="">
                    </a>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza">
        <p class="text-white text-center text-3xl uppercase montserrat-700 tracking-[0.25rem] py-4">Servicios</p>
    </div>
    <div class="flex flex-col md:flex-row py-2 justify-center">
        <div>
            <div class="p-2">
                <img class="border-container"
                    src="{{ asset('img/banners/preguntas-frecuentes-plazasurticentro.jpg') }}" alt="">
            </div>
            <div class="p-2">
                <img class="border-container"
                    src="{{ asset('img/banners/redes-sociales-plazasurticentro.jpg') }}" alt="">
            </div>
        </div>
        <div>
            <div class="p-2">
                <img class="border-container"
                    src="{{ asset('img/banners/quejas-sugerencias-plazasurticentro.jpg') }}" alt="">
            </div>
            <div class="p-2">
                <img class="border-container"
                    src="{{ asset('img/banners/unete-nosotros-plazasurticentro.jpg') }}" alt="">
            </div>
        </div>
    </div> --}}
    <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza mb-4">
        <p class="text-white text-center text-3xl uppercase montserrat-700 tracking-[0.25rem] py-4">Ubicación de nuestra
            plaza</p>
    </div>
    <div class="overflow-x-hidden pb-4">
        <h3 class="text-center mx-auto max-w-[800px] w-full bg-blue_plaza text-white uppercase text-3xl montserrat-500">
            Plaza Surticentro</h3>

        <!-- Contenedor que centra y limita a 800px en escritorio -->
        <div class="mx-auto max-w-[800px] w-full">
            <!-- Contenedor que mantiene la proporción (16:9) del iframe -->
            <div class="relative w-full pb-[56.25%] overflow-hidden">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.0523119265363!2d-99.64495588943726!3d19.28009118189179!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cd89fd4038f497%3A0x4e468f9932ee97fc!2sPlaza%20Surticentro%20Toluca!5e0!3m2!1ses-419!2smx!4v1740421561619!5m2!1ses-419!2smx"
                    class="border-0 absolute top-0 left-0 w-full h-full" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
    <div>
        <div class="md:hidden">
            <img src="{{ asset('img/banners/renta-tu-local-2.jpg') }}" alt="juguetes banner " title="juguetes banner">
        </div>
        <div class="md:block hidden">
            <img src="{{ asset('img/banners/renta-tu-local-desktop-2.jpg') }}" alt="juguetes banner" title="juguetes banner">
        </div>
    </div>
    {{-- <div>
        <h2 class="text-4xl text-center text-red_plaza ">Nuestros locatarios</h2>

    </div> --}}
@endsection


@push('styles')
    <style>
        .border-container {
            display: inline-block;
            padding: 5px;
            /* Espacio interno simulando el borde */
            border: 2px solid transparent;
            border-radius: 1rem;
            /* Borde inicial transparente */
            transition: all 0.2s ease-in-out;
            /* Transición suave */
        }

        .border-container:hover {
            border-color: #BA171F;
            /* Cambia el color del borde al pasar el mouse */
            background-color: #BA171F;
            /* Opcional: efecto de fondo */
        }
    </style>
@endpush


@push('scripts')
    <!-- CSS y JS de Swiper (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const swiper = new Swiper('.mySwiper', {
                loop: true, // Hacer que el carrusel sea infinito
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                // Descomenta si deseas autoplay
                // autoplay: {
                //   delay: 3000,
                //   disableOnInteraction: false,
                // },
            });
        });
    </script>
@endpush
