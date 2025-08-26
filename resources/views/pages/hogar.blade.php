<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Hogar - plaza surticentro')
@section('meta_description', '')

@section('content')

    <div class="mb-4">
        <div class="md:hidden">
            <img src="{{ asset('img/hogar/hogar-banner.jpg') }}" alt="hogar banner " title="hogar banner">
        </div>
        <div class="md:block hidden">
            <img src="{{ asset('img/hogar/hogar-banner-desktop.jpg') }}" alt="hogar banner" title="hogar banner">
        </div>
    </div>
    <div class="px-4 text-lg md:text-xl text-center pb-4 md:pb-8 md:pt-4 md:max-w-5xl mx-auto">
        <p>En <strong>Plaza Surticentro</strong> ofrecemos productos para tu hogar a mayoreo y menudeo directo de importadores, como decoración, electrodomésticos, maletas, platos, sombrillas, y mas.
            Surtimos tu negocio al mejor precio.

        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:max-w-4xl justify-items-center mx-auto mb-4">
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/articulos-para-el-hogar-plazasurticentro.jpg') }}" alt="articulos para el hogar plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/bolsas-plazasurticentro.jpg') }}" alt="bolsas plaza surticentro" title="bolsas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/cubiertos-plazasurticentro.jpg') }}" alt="cubiertos plaza surticentro" title="cubiertos plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/decoracion-2-plazasurticentro.jpg') }}" alt="decoracion 2 plaza surticentro" title="decoracion 2 plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/decoracion-plazasurticentro.jpg') }}" alt="decoracion plaza surticentro" title="decoracion plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/electrodomesticos-plazasurticentro.jpg') }}" alt="electrodomesticos plaza surticentro" title="electrodomesticos plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/hervidor-plazasurticentro.jpg') }}" alt="hervidor plaza surticentro" title="hervidor plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/platos-plazasurticentro.jpg') }}" alt="platos plaza surticentro" title="platos plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/productos-ecologicos-plazasurticentro.jpg') }}" alt="productos ecologicos plaza surticentro" title="productos ecologicos plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/sandalias-plazasurticentro.png') }}" alt="sandalia plaza surticentro" title="sandalia plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/sombrillas-plazasurticentro.jpg') }}" alt="sombrillas plaza surticentro" title="sombrillas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/hogar/termos-plazasurticentro.jpg') }}" alt="termos plaza surticentro" title="termos plaza surticentro">
        </div>
    </div>
    <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza mt-8">
        <p class="text-white text-center text-3xl uppercase montserrat-700 tracking-[0.25rem] py-4">Conoce nuestros
            productos</p>
    </div>
    <div class="flex flex-col items-center w-full mb-4 md:max-w-5xl mx-auto">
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



@endsection
