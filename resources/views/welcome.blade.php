@extends('layouts.app')

@section('titulo', 'Resort Frente al Mar - Inicio')

@section('contenido')
    <header class="relative h-screen flex items-center justify-center text-center">
        <div class="absolute inset-0 bg-cover bg-center z-0" style="background-image: url('https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
        
        <div class="absolute inset-0 bg-black/40 z-10"></div>
        
        <div class="relative z-20 text-white max-w-4xl px-6 mt-16">
            <h1 class="text-6xl md:text-8xl mb-6 fuente-serif tracking-wide">El Rancho</h1>
            <p class="text-lg md:text-xl font-light tracking-widest uppercase leading-relaxed">
                Extendido a lo largo de la costa frente al mar.
            </p>
        </div>
    </header>

    <section class="py-32 px-6 max-w-3xl mx-auto text-center">
        <h2 class="text-4xl fuente-serif text-stone-900 mb-8">La Historia</h2>
        <p class="text-stone-600 leading-loose text-lg font-light">
            Todo empezó con seis amigos, un viaje inolvidable y el sueño de compartir con el mundo una propiedad entrañable. Mientras exploraban las hectáreas, compartieron su visión de lo que podría llegar a ser la propiedad con una comunidad detrás.
        </p>
    </section>

    <section class="max-w-7xl mx-auto px-6 pb-32 space-y-32">
        
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="h-[500px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="El Destino" class="w-full h-full object-cover hover:scale-105 transition duration-700">
            </div>
            <div class="space-y-6 lg:pl-12">
                <h3 class="text-4xl fuente-serif text-stone-900">El Destino</h3>
                <p class="text-stone-600 leading-relaxed font-light text-lg">
                    Una ubicación privilegiada en la incomparable costa debido a su reputación como destino para practicar el surf. Las montañas colosales y los bosques tropicales secos también forman parte de este paisaje.
                </p>
                <a href="#" class="inline-block border-b border-stone-400 pb-1 uppercase tracking-widest text-xs font-bold mt-4 hover:text-stone-500 transition">Explorar el destino</a>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="space-y-6 lg:pr-12 order-2 md:order-1">
                <h3 class="text-4xl fuente-serif text-stone-900">Las Cinco Playas</h3>
                <p class="text-stone-600 leading-relaxed font-light text-lg">
                    La extensa propiedad no tiene una, ni dos… sino cinco playas paradisíacas. Imagina poder pasar de lunes a viernes en una playa diferente cada día disfrutando del paisaje.
                </p>
                <a href="#" class="inline-block border-b border-stone-400 pb-1 uppercase tracking-widest text-xs font-bold mt-4 hover:text-stone-500 transition">Ver alojamientos</a>
            </div>
            <div class="h-[500px] overflow-hidden order-1 md:order-2">
                <img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Playas" class="w-full h-full object-cover hover:scale-105 transition duration-700">
            </div>
        </div>

    </section>
@endsection