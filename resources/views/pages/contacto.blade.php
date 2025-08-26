<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Ubicación - Plaza Surticentro')
@section('meta_description', 'Plaza Surticentro somos un centro mayorista en Toluca con locales que ofrecen una amplia variedad de productos. Un espacio ideal para compras cómodas y accesibles.')
@section('og_image', asset('img/banners/UBICACION.jpg'))


@section('content')
    <div class="bg-yellow_plaza py-4">
        <h1 class="text-3xl font-bold text-center">Ubicación y Contacto</h1>
    </div>

    <div class="flex flex-col mx-auto">
        <div class="max-w-6xl px-4 lg:flex lg:justify-between lg:items-center mx-auto lg:mb-4">
            <div class="lg:w-1/2">
                <h2 class="mx-4 text-2xl md:text-3xl text-center text-blue_plaza font-semibold py-4">Dirección</h2>
                <p class="text-center">Calle Pico de Orizaba # 103 Col. Valle Verde y Terminal C.P. 50140, Toluca Estado de
                    México
                </p>
            </div>
            <div class="lg:w-1/2">
                <h2 class="mx-4 text-2xl md:text-3xl text-center text-blue_plaza font-semibold">Horario</h2>
                <p class="my-4 text-center"><strong>Lunes a Domingo 9a.m. - 7 p.m.</strong></p>
            </div>
            <!-- Contenedor que centra y limita a 800px en escritorio -->
        </div>
        <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza lg:mb-4">
            <p class="text-white text-center text-2xl md:text-3xl montserrat-700  py-4">Mapa del lugar</p>
        </div>
        <div class="mx-auto max-w-[62rem] w-full mb-4">
            <!-- Contenedor con altura fija -->
            <div class="relative w-full lg:h-[500px] h-[350px] overflow-hidden">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.0523119265363!2d-99.64495588943726!3d19.28009118189179!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cd89fd4038f497%3A0x4e468f9932ee97fc!2sPlaza%20Surticentro%20Toluca!5e0!3m2!1ses-419!2smx!4v1740421561619!5m2!1ses-419!2smx"
                    class="border-0 absolute top-0 left-0 w-full h-full" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
        <div class="bg-gradient-to-b from-[#4f3e9b] to-blue_plaza lg:mb-4">
            <p class="text-white text-center text-2xl md:text-3xl  montserrat-700 py-4">Plaza Surticentro</p>
        </div>
        <div class="grid grid-cols-2 justify-items-center mx-auto mb-4 max-w-6xl">
            <div>
                <img src="{{ asset('img/banners/locacion-1.jpg') }}" alt="locación de plaza surticentro"
                    title="locación de plaza surticentro">
            </div>
            <div>
                <img src="{{ asset('img/banners/locacion-2.jpg') }}" alt="locación de plaza surticentro"
                    title="locación de plaza surticentro">
            </div>
            <div>
                <img src="{{ asset('img/banners/locacion-3.jpg') }}" alt="locación de plaza surticentro"
                    title="locación de plaza surticentro">
            </div>
            <div>
                <img src="{{ asset('img/banners/locacion-4.jpg') }}" alt="locación de plaza surticentro"
                    title="locación de plaza surticentro">
            </div>
        </div>

        <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza">
            <p class="text-white text-center text-2xl md:text-3xl montserrat-700 py-4">Referencias para que no te pierdas.
            </p>
        </div>
        <div class="mb-4 lg:my-4 mx-auto lg:flex lg:items-center lg:gap-12">
            <div class="md:w-[30rem]">
                <img src="{{ asset('img/croquis-plazasurticentro.jpg') }}" alt="">
                <div class="flex justify-around items-center gap-2">
                    <button
                        class="focus:outline-none text-black bg-yellow_plaza hover:bg-yellow-500 rounded-xl font-semibold text-md px-5 py-2.5 mb-2 w-1/2"><a
                            href="https://maps.app.goo.gl/Uy7wA9SV5DPxcNAfA" target="_blank">Google Maps</a></button>
                    <button
                        class="focus:outline-none text-black bg-yellow_plaza hover:bg-yellow-500 rounded-xl font-semibold text-md px-5 py-2.5 mb-2 w-1/2"><a
                            href="https://ul.waze.com/ul?place=ChIJl_Q4QP2JzYUR_JfuMpmPRk4&ll=19.28009120%2C-99.64237560&navigate=yes&utm_campaign=default&utm_source=waze_website&utm_medium=lm_share_location" target="_blank">Waze</a></button>
                </div>
            </div>
            <div class="bg-red_plaza w-80 h-80 hidden lg:flex items-center justify-center rounded-full">
                <img class="w-[15rem]" src="{{ asset('img/Logo_plaza_surticentro.svg') }}" alt="">
            </div>
        </div>
        {{-- <div class="bg-gradient-to-b from-[#4f3e9b] to-blue_plaza">
            <p class="text-white text-center text-2xl md:text-3xl uppercase montserrat-700 tracking-[0.25rem] py-4">Conoce
                nuestros
                productos</p>
        </div> --}}
        <div class="mb-4">
            <img class="md:hidden" src="{{ asset('img/banners/banner-surte-tu-negocio.jpg') }}" alt=" banner surte tu negocio"
                title="banner surte tu negocio">
            <img class="hidden md:block" src="{{ asset('img/banners/banner-surte-tu-negocio-desktop.jpg') }}" alt="banner surte tu negocio"
                title="banner surte tu negocio">
        </div>
        <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza">
            <p class="text-white text-center text-3xl uppercase montserrat-700 tracking-[0.25rem] py-4">Conoce algunos de nuestros productos</p>
        </div>
        <div class="flex flex-col items-center mx-auto max-w-6xl mb-4">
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
        <div class="mx-auto text-2xl md:text-4xl font-bold mt-8 mb-10">
            <p>¡Y MUCHO MÁS!</p>
        </div>
    </div>

@endsection
