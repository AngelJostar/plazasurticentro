<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Renta tu local')
@section('meta_description', '')

@section('content')


    {{-- <div class="bg-gradient-to-b from-[#694feb] to-blue_plaza">
        <h1 class="text-2xl font-bold mb-6 text-center text-white">¿SIEMPRE HAS QUERIDO TENER TU PROPIO NEGOCIO?</h1>
    </div> --}}
    <div class="mx-auto">
        <img src="{{ asset('img/banners/RENTA_TU_LOCAL.jpg') }}" alt="renta tu local" title="renta tu local" class="hidden md:block">
        <img src="{{ asset('img/banners/renta-tu-local-mobil.jpg') }}" alt="renta tu local" title="renta tu local"
            class="md:hidden">
        <h1 class="text-2xl md:text-4xl font-bold text-center text-blue_plaza mx-2 mt-4 md:mt-10 mb-4 md:mb-8 uppercase">¿Te
            gustaría emprender tu propio negocio <br> o crecerlo vendiendo al mayoreo?
        </h1>
        <div class="mx-4 text-center flex flex-col gap-4 max-w-4xl md:mx-auto text-lg md:text-xl">
            <p>Renta un local en la Plaza Surticentro, la inversión es mínima y te damos los PRIMEROS 2 MESES GRATIS
                más descuentos todo el primer año.</p>
            <p>Para más información de la renta de locales contactános a los teléfonos/whatsapp:</p>
            <div class="mx-4 flex flex-col md:flex-row items-center gap-4 md:mx-auto mb-4">
                <div class="bg-red_plaza p-4 rounded-md">
                    <div class="bg-yellow_plaza p-2 rounded-lg">
                        <div class="flex gap-1">
                            <img class="w-7" src="{{ asset('img/icon-whatsapp-black.png') }}" alt="">
                            <a href="https://wa.me/527225377796?text=Hola%2C%20quiero%20informaci%C3%B3n%20de%20la%20renta%20de%20locales%20en%20Plaza%20Surticentro" target="_blank" class="font-bold">+52 722 537 7796</a>
                        </div>
                    </div>
                </div>
                <div class="bg-red_plaza p-4 rounded-md">
                    <div class="bg-yellow_plaza p-2 rounded-lg">
                        <div class="flex gap-1">
                            <img class="w-7" src="{{ asset('img/icon-whatsapp-black.png') }}" alt="">
                            <a href="https://wa.me/525559677039?text=Hola%2C%20quiero%20informaci%C3%B3n%20de%20la%20renta%20de%20locales%20en%20Plaza%20Surticentro" target="_blank"
                                class="font-bold">+52 55 5967 7039</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza">
            <p class="text-white text-center text-2xl uppercase montserrat-700 tracking-[0.25rem] py-4">Llámanos y se tu
                propio jefe</p>
        </div>
        <div class="max-w-4xl md:mx-auto text-lg md:text-xl">
            <p class="mx-4 text-center mt-4">Estamos ubicados en la zona más comercial de Toluca para emprender tu negocio,
                con una alta afluencia peatonal.</p>
            <h2 class="mx-4 text-2xl md:text-3xl text-center text-blue_plaza font-semibold py-4">UBICACIÓN</h2>
            <p class="mx-4 text-center mb-4">Calle Pico de Orizaba # 103
                Col. Valle Verde y Terminal
                C.P. 50140, Toluca
                Estado de México</p>
            <div class="overflow-x-hidden pb-4">
                <h3
                    class="text-center mx-auto max-w-[800px] w-full bg-blue_plaza text-white uppercase text-3xl montserrat-500">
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
            <p class="mx-4 text-center">Encuentranos a dos cuadras de la terminal de camiones de Toluca.
                Entre Paseo Tollocan e Isidro Fabela.
                Esquina con Iztaccíhuatl</p>
            <p class="mx-4 text-center">“Los tres elementos esenciales para alcanzar el éxito en tu negocio son: ubicación,
                ubicación y ubicación” R.Kroc (McDonalds)"</p>
        </div>

        <div class="my-4 md:my-8">
            <img class="md:hidden" src="{{ asset('img/banners/promociona-tu-negocio.jpg') }}"
                alt="banner promociona tu negocio" title="banner promociona tu negocio">
            <img class="hidden md:block" src="{{ asset('img/banners/promociona-tu-negocio-desktop.jpg') }}"
                alt="banner promociona tu negocio" title="banner promociona tu negocio">
        </div>
        <div class="max-w-4xl md:mx-auto text-lg md:text-xl">
            <p class="mx-4 text-center pb-4 "><strong>Otra ventaja:</strong> Tu no vas a gastar en publicidad, nosotros
                <strong>llevamos a los clientes hasta tu local.</strong> Constantemente
                hacemos publicidad para atraer compradores y asi aumentar tus ventas.
            </p>

            <p class="mx-4 text-center mb-4 ">Ùnete a los cientos de locatarios que tienen grandes ganancias vendiéndole a
                mayoreo a
                miles de clientes mensuales. </p>

            <h2 class="mx-4 text-center font-bold">TE OFRECEMOS UN MUY BUEN NEGOCIO</h2>
            <p class="mx-4 text-center font-bold">APROVECHA LOS DESCUENTOS INICIALES, LLÁMANOS PARA RENTAR UN LOCAL A LOS
                TELÉFONOS:
            </p>
            <div class="mx-4 flex flex-col md:flex-row items-center gap-4 md:mx-auto justify-center mt-4 ">
                <div class="bg-red_plaza p-4 rounded-md">
                    <div class="bg-yellow_plaza p-2 rounded-lg">
                        <div class="flex gap-1">
                            <img class="w-7" src="{{ asset('img/icon-whatsapp-black.png') }}" alt="">
                            <a href="https://wa.me/527225377796?text=Hola%2C%20quiero%20informaci%C3%B3n%20de%20la%20renta%20de%20locales%20en%20Plaza%20Surticentro" target="_blank" class="font-bold">+52 722 537 7796</a>
                        </div>
                    </div>
                </div>
                <div class="bg-red_plaza p-4 rounded-md">
                    <div class="bg-yellow_plaza p-2 rounded-lg">
                        <div class="flex gap-1">
                            <img class="w-7" src="{{ asset('img/icon-whatsapp-black.png') }}" alt="">
                            <a href="https://wa.me/525559677039?text=Hola%2C%20quiero%20informaci%C3%B3n%20de%20la%20renta%20de%20locales%20en%20Plaza%20Surticentro" target="_blank"
                                class="font-bold">+52 55 5967 7039</a>
                        </div>
                    </div>
                </div>
            </div>
            <h2 class="text-2xl md:text-3xl text-center text-blue_plaza font-semibold py-4">¿Qué es la Plaza Surticentro?
            </h2>
            <div class="mx-4 text-center">
                <p>Es el único centro mayorista de Toluca, un lugar de oportunidades para inversionistas, para crear o crecer tu negocio ya que es una plaza de mayoreo y menudeo especializada en todo tipo de productos de importación de varios giros. Estamos situados en una zona altamente comercial de Toluca.
                </p>
            </div>
            <h2 class="text-2xl md:text-3xl text-center text-blue_plaza font-semibold py-4">¿Porqué rentar aqui?</h2>
            <div class="mx-4 text-center mb-4">
                <p>Ventajas y facilidades de emprender o crecer tu negocio en la plaza Surticentro:</p>
                <ol class="list-disc list-inside text-start pl-10 mt-2">
                    <li>Meses de renta GRATIS y descuentos todo el primer año</li>
                    <li>Empiezas a trabar al instante</li>
                    <li>Te ayudamos a promocionar tu negocio</li>
                    <li>Venderás al mayoreo y menudeo</li>
                    <li>La ubicación mas comercial de Toluca</li>
                </ol>

            </div>
        </div>
        <div class="bg-gradient-to-b from-[#ff2525] to-red_plaza">
            <p class="text-white text-center text-xl uppercase montserrat-700 tracking-[0.25rem] py-4">¿Qué puedes vender en
                la
                Plaza Surticentro?</p>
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
        <div>
            {{-- bottones --}}
        </div>
        <h2 class="mx-4 text-2xl md:text-3xl text-center text-blue_plaza font-semibold my-8">¿Cómo son los locales?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-4 max-w-4xl mx-auto mb-4">
            <div class="flex flex-col gap-4">
                <div>
                    <img src="{{ asset('img/banners/Pasillos_plazasurticentro_1.jpg') }}" alt="" class="">
                </div>
                <div>
                    <img src="{{ asset('img/banners/Pasillos_plazasurticentro_2.jpg') }}" alt="" class="">
                </div>
            </div>
            <div class="flex flex-col gap-4">
                <div>
                    <img src="{{ asset('img/banners/Pasillos_plazasurticentro_3.jpg') }}" alt="" class="">
                </div>
                <div>
                    <img src="{{ asset('img/banners/Pasillos_plazasurticentro_4.jpg') }}" alt="" class="">
                </div>
            </div>
        </div>
    </div>

@endsection
