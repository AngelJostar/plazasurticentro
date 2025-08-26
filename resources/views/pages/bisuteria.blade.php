<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Belleza - plaza surticentro')
@section('meta_description', '')

@section('content')

    <div class="mb-4">
        <div class="md:hidden">
            <img src="{{ asset('img/bisuteria/joyas-banner.jpg') }}" alt="joyas banner" title="joyas banner">
        </div>
        <div class="md:block hidden">
            <img src="{{ asset('img/bisuteria/joyas-banner-desktop.jpg') }}" alt="joyas banner" title="joyas banner">
        </div>
    </div>
    <div class="px-4 text-lg md:text-xl text-center pb-4 md:pb-8 md:pt-4 md:max-w-5xl mx-auto">
        <p>En <strong>Plaza Surticentro</strong> ofrecemos productos de bisutería y joyas a mayoreo y menudeo directo de importadores, como anillos, aretes, arracadas, joyería de fantasía, pulseras y mucho mas.
            Surtimos tu negocio al mejor precio.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:max-w-4xl justify-items-center mx-auto mb-4">
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/anillos-de-amistad-plazasurticentro.webp') }}"
                alt="anillos de amistad plaza surticentro" title="anillos de amistad plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/aretes-brillantes-plazasurticentro.webp') }}"
                alt="aretes brillantes plaza surticentro" title="aretes brillantes plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/aretes-plazasurticentro.webp') }}" alt="aretes plaza surticentro"
                title="aretes plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/arracadas-plazasurticentro.webp') }}" alt="arracadas plaza surticentro"
                title="arracadas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/bisuteria-plazasurticentro.webp') }}" alt="bisuteria plaza surticentro"
                title="bisuteria plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/collares-plazasurticentro.webp') }}" alt="collares plaza surticentro"
                title="collares plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/nillos-de-moda-plazasurticentro.webp') }}"
                alt="anillos de moda plaza surticentro" title="anillos de moda plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/bisuteria/pulseras-plazasurticentro.webp') }}" alt="pulseras plaza surticentro"
                title="pulseras plaza surticentro">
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
