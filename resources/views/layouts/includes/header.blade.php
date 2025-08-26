<header>
    <div>
        <nav class="bg-red_plaza text-white p-4 relative flex items-center justify-between md:justify-around">
            <!-- Logo o título del sitio (opcional) -->
            <a href="{{ route('home') }}">
                <div class="text-xl font-bold">
                    <img src="{{ asset('img/Logo_plaza_surticentro.svg') }}" alt="" class="w-40">
                </div>
            </a>
            <!-- Ícono de menú (hamburguesa) solo visible en pantallas pequeñas -->
            <div id="hamburger" class="cursor-pointer space-y-1 md:hidden pl-32">
                <span class="block w-6 h-0.5 bg-white"></span>
                <span class="block w-6 h-0.5 bg-white"></span>
                <span class="block w-6 h-0.5 bg-white"></span>
            </div>
            <!-- Menú de navegación -->
            <div>
                <ul id="menu"
                    class="overflow-hidden md:overflow-visible transition-all duration-100 ease-in-out max-h-0 absolute z-20 top-full w-full right-0 bg-red_plaza  shadow-lg md:static md:mt-0 md:flex md:space-x-4 md:bg-transparent md:shadow-none md:rounded-none md:max-h-none">
                    <li>
                        <a href="{{ route('home') }}"
                            class="block px-4 py-2 hover:bg-gray-600 md:hover:bg-transparent md:hover:text-gray-300 font-bold">
                            Inicio
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('renta-tu-local') }}"
                            class="block px-4 py-2 hover:bg-gray-600 md:hover:bg-transparent md:hover:text-gray-300 font-bold">
                            Renta tu local
                        </a>
                    </li>
                    <!-- Producto con submenu -->
                    <li class="relative md:hidden">
                        <a href="#" id="productos-toggle"
                            class="flex justify-between items-center px-4 py-2 hover:bg-gray-600 md:hover:bg-transparent md:hover:text-gray-300 font-bold">
                            Productos
                            <span id="productos-icon" class="transform transition-transform duration-300">▼</span>
                        </a>
                        <!-- Submenú que contiene las categorías -->
                        <ul id="productos-submenu" class="overflow-hidden transition-all duration-300 ease-in-out max-h-0">
                            <li>
                                <a href="{{ route('belleza') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Belleza</a>
                            </li>
                            <li>
                                <a href="{{ route('hogar') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Hogar</a>
                            </li>
                            <li>
                                <a href="{{ route('moda') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Moda</a>
                            </li>
                            <li>
                                <a href="{{ route('bisuteria') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Bisutería</a>
                            </li>
                            <li>
                                <a href="{{ route('tecnologia') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Tecnología</a>
                            </li>
                            <li>
                                <a href="{{ route('temporada') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Temporada</a>
                            </li>
                            <li>
                                <a href="{{ route('fiestas') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Fiesta</a>
                            </li>
                            <li>
                                <a href="{{ route('juguetes') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Juguetes</a>
                            </li>
                            <li>
                                <a href="{{ route('papeleria') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Papelería</a>
                            </li>
                        </ul>
                    </li>

                    <li class="hidden md:block relative">
                        <a href="#" id="btnProductos" class="flex justify-between items-center px-4 py-2 font-bold">
                            Productos
                            <span id="iconoProductos" class="transform transition-transform duration-300">▼</span>
                        </a>
                        <!-- Submenú que contiene las categorías -->
                        <ul id="menuProductos" class="absolute z-20 bg-red_plaza top-16 hidden">
                            <li>
                                <a href="{{ route('belleza') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Belleza</a>
                            </li>
                            <li>
                                <a href="{{ route('hogar') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Hogar</a>
                            </li>
                            <li>
                                <a href="{{ route('moda') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Moda</a>
                            </li>
                            <li>
                                <a href="{{ route('bisuteria') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Bisutería</a>
                            </li>
                            <li>
                                <a href="{{ route('tecnologia') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Tecnología</a>
                            </li>
                            <li>
                                <a href="{{ route('temporada') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Temporada</a>
                            </li>
                            <li>
                                <a href="{{ route('fiestas') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Fiesta</a>
                            </li>
                            <li>
                                <a href="{{ route('juguetes') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Juguetes</a>
                            </li>
                            <li>
                                <a href="{{ route('papeleria') }}" class="block px-6 py-2 hover:bg-gray-600 font-bold">Papelería</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('contacto') }}"
                            class="block px-4 py-2 hover:bg-gray-600 md:hover:bg-transparent md:hover:text-gray-300 font-bold">
                            Ubicación y Contacto
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hamburger = document.getElementById('hamburger');
        const menu = document.getElementById('menu');
        const productosToggle = document.getElementById('productos-toggle');
        const productosSubmenu = document.getElementById('productos-submenu');
        const productosIcon = document.getElementById('productos-icon');

        // Toggle para el menú principal (hamburguesa)
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation();
            if (menu.classList.contains('max-h-0')) {
                menu.classList.remove('max-h-0');
                menu.classList.add('max-h-[38rem]');
            } else {
                menu.classList.remove('max-h-[38rem]');
                menu.classList.add('max-h-0');
            }
        });

        // Toggle para el submenu de Productos
        productosToggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (productosSubmenu.classList.contains('max-h-0')) {
                productosSubmenu.classList.remove('max-h-0');
                // Ajusta "max-h-40" según la altura real del submenu
                productosSubmenu.classList.add('max-h-[23rem]');
                productosIcon.innerHTML = "▲"; // Icono hacia arriba
            } else {
                productosSubmenu.classList.remove('max-h-[23rem]');
                productosSubmenu.classList.add('max-h-0');
                productosIcon.innerHTML = "▼"; // Icono hacia abajo
            }
        });

        // Cerrar el menú principal si se hace click fuera de él
        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !hamburger.contains(e.target)) {
                menu.classList.remove('max-h-[38rem]');
                menu.classList.add('max-h-0');
            }
        });


        const btnProductos = document.getElementById("btnProductos");
        const menuProductos = document.getElementById("menuProductos");
        const iconoProductos = document.getElementById("iconoProductos");

        btnProductos.addEventListener("click", function(event) {
            event.preventDefault(); // Evita el salto de la página al hacer clic
            menuProductos.classList.toggle("hidden"); // Muestra u oculta el menú
            iconoProductos.classList.toggle("rotate-180"); // Rota la flecha cuando se abre
        });

        // Cierra el menú si se hace clic fuera de él
        document.addEventListener("click", function(event) {
            if (!btnProductos.contains(event.target) && !menuProductos.contains(event
                    .target)) {
                menuProductos.classList.add("hidden");
                iconoProductos.classList.remove("rotate-180"); // Restablece la flecha
            }
        });
    });
</script>
