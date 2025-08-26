<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Papelería - Plaza Surticentro')
@section('meta_description', '')

@section('content')

    <div class="mb-4">
        <div class="md:hidden">
            <img src="{{ asset('img/papeleria/papeleria-banner.jpg') }}" alt="papelería banner" title="papelería banner">
        </div>
        <div class="md:block hidden">
            <img src="{{ asset('img/papeleria/papeleria-banner-desktop.jpg') }}" alt="papelería banner" title="papelería banner">
        </div>
    </div>
    <div class="px-4 text-lg md:text-xl text-center pb-4 md:pb-8 md:pt-4 md:max-w-5xl mx-auto">
        <p>En <strong>Plaza Surticentro</strong> ofrecemos artículos de papelería de diseñador a mayoreo y menudeo directo de importadores, como stikers, papelería kawai, lápices, plumas, plumones, lapcieros, gomas, y mucho mas.
            Surtimos tu negocio al mejor precio.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:max-w-4xl justify-items-center mx-auto mb-4">
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/cortinas-plazasurticentro.jpg') }}" alt="cortinas plaza surticentro" title="cortinas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/globos-2-plazasurticentro.jpg') }}" alt="globos plaza surticentro" title="globos plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/globos-plazasurticentro.jpg') }}" alt="globos plaza surticentro" title="globos plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/lonchera-plazasurticentro.jpg') }}" alt="lonchera plaza surticentro" title="lonchera plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/mochilas-plazasurticentro.jpg') }}" alt="mochilas plaza surticentro" title="mochilas plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/papeleria-kawaii-2-plazasurticentro.jpg') }}" alt="papeleria kawaii plaza surticentro" title="papeleria kawaii plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/papeleria-kawaii-plazasurticentro.jpg') }}" alt="papeleria kawaii plaza surticentro" title="papeleria kawaii plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/papeleria-plazasurticentro.jpg') }}" alt="papeleria plaza surticentro" title="papeleria plaza surticentro">
        </div>
        <div class="md:max-w-[30rem]">
            <img src="{{ asset('img/papeleria/stickers-plazasurticentro.jpg') }}" alt="stickers plaza surticentro" title="stickers plaza surticentro">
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
