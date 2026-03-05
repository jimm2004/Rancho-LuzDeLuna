<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Mi Proyecto')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap');
        
        body {
            font-family: 'Lato', sans-serif;
            color: #333;
        }
        h1, h2, h3, .fuente-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="antialiased bg-stone-50">

    <nav class="absolute w-full z-50 top-0 px-6 py-6 flex justify-between items-center text-white bg-black/20 backdrop-blur-sm">
        <div class="text-2xl font-bold tracking-widest fuente-serif uppercase">
            El Rancho
        </div>
        
        <div class="hidden md:flex space-x-8 text-sm uppercase tracking-widest font-light">
            <a href="#" class="hover:text-stone-300 transition">Alojamientos</a>
            <a href="#" class="hover:text-stone-300 transition">Experiencias</a>
            <a href="#" class="hover:text-stone-300 transition">Eventos</a>
        </div>
        
        <div>
            <a href="#" class="border border-white px-6 py-3 hover:bg-white hover:text-black transition uppercase text-xs tracking-widest">
                Reservar Ahora
            </a>
        </div>
    </nav>

    <main>
        @yield('contenido')
    </main>

    <footer class="bg-[#1a1a1a] text-stone-400 py-16 mt-20 text-sm">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-12 text-left">
            <div>
                <h4 class="text-white fuente-serif text-2xl mb-6">El Rancho</h4>
                <p class="leading-relaxed">Dirección: Comarca Limón #1,<br>Carretera Las Salinas,<br>Tola-Rivas, Nicaragua</p>
            </div>
            <div>
                <h4 class="text-white fuente-serif text-xl mb-6">Explorar</h4>
                <ul class="space-y-3 uppercase tracking-wider text-xs">
                    <li><a href="#" class="hover:text-white transition">La Historia</a></li>
                    <li><a href="#" class="hover:text-white transition">Galería</a></li>
                    <li><a href="#" class="hover:text-white transition">Sostenibilidad</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white fuente-serif text-xl mb-6">Conectar</h4>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-white transition uppercase text-xs tracking-wider">Instagram</a>
                    <a href="#" class="hover:text-white transition uppercase text-xs tracking-wider">Facebook</a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-16 border-t border-stone-800 pt-8 flex justify-between text-xs uppercase tracking-wider">
            <p>&copy; {{ date('Y') }} Todos los derechos reservados.</p>
            <div class="space-x-4">
                <a href="#" class="hover:text-white">Términos</a>
                <a href="#" class="hover:text-white">Accesibilidad</a>
            </div>
        </div>
    </footer>

</body>
</html>