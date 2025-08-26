<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Belleza - plaza surticentro')
@section('meta_description', '')

@section('content')


    <div class="mb-4">
        <div class="md:hidden">
            <img src="{{ asset('img/belleza/belleza-banner.jpg') }}" alt="belleza banner" title="belleza banner">
        </div>
        <div class="md:block hidden">
            <img src="{{ asset('img/belleza/belleza-banner-desktop.jpg') }}" alt="belleza banner" title="belleza banner">
        </div>
    </div>
    <div class="px-4 text-lg md:text-xl text-center pb-4 md:pb-8 md:pt-4 md:max-w-5xl mx-auto">
        <p>En <strong>Plaza Surticentro</strong> ofrecemos productos de belleza a mayoreo y menudeo directo de importadores,
            como maquillaje, cremas, pelucas, lentes, pestañas y productos para el cabello. Surtimos tu negocio al mejor
            precio.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:max-w-4xl justify-items-center mx-auto mb-4">
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/accesorios-para-cabello-plazasurticentro.jpg') }}"
                title="Accesorios para cabello plaza surticentro" alt="Accesorios para cabello plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/cuidado-del-cabello-plazasurticentro.png') }}"
                title="Cuidado del cabello plaza surticentro" alt="Cuidado del cabello plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/diademas-plazasurticentro.png') }}" title="Diademas plaza surticentro"
                alt="">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/gafas-de-sol-plazasurticentro.jpg') }}" title="Gafas de sol plaza surticentro"
                alt="Gafas de sol plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/maquillaje-plazasurticentro.png') }}" title="maquillaje plaza surticentro"
                alt="maquilaje plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/maquinas-rasuradoras-plazasurticentro.jpg') }}"
                title="maquinas rasuradoras plaza surticentro" alt="maquinas rasuradoras plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/monos-plazasurticentro.jpg') }}" title="moños plaza surticentro"
                alt="moños plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/pelucas-plazasurticentro.png') }}" title="pelucas plaza surticentro"
                alt="pelucas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/pestanas-plazasurticentro.png') }}" title="pestañas plaza surticentro"
                alt="pestañas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/planchas-y-tenasas-plazasurticentro.jpg') }}"
                alt="plancahs y tenazas plaza surticentro" title="planchas y tenazas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/productos-de-belleza-plazasurticentro.jpg') }}"
                alt="productos de belleza plaza surticentro" title="productos de belleza plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/productos-kawaii-plazasurticentro.png') }}"
                alt="productos kawaii plaza surticentro" title="productos kawaii plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/productos-para-cabello-plazasurticentro.jpg') }}"
                alt="productos para cabello plaza surticentro" title="productos para cabello plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/belleza/skincare-plazasurticentro.jpg') }}" alt="skincare plaza surticentro"
                title="skincare plaza surticentro">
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
