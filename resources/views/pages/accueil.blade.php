@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div 
    x-data="{ modalOpen: false, modalTitle: '', modalDesc: '', modalImg: '' }" 
    class="bg-gradient-to-b from-white to-gray-100 min-h-screen flex flex-col items-center py-12 px-4"
>

    <!-- Cache Alpine avant chargement -->
    <style>[x-cloak]{display:none !important;}</style>

    <!-- Titre principal -->
    <div class="text-center mb-12">
        <h1 class="text-5xl font-extrabold text-gray-900 mb-4 drop-shadow-md">Bienvenue sur WebCrea !</h1>
        <p class="text-gray-600 text-xl font-serif italic max-w-2xl mx-auto">
            Ensemble, donnons vie à un site web moderne, performant et adapté à vos objectifs.
        </p>
    </div>

    <!-- Section projets -->
    <section class="max-w-6xl w-full p-6">
        <h2 class="text-4xl font-bold mb-12 text-center text-gray-800">Construisons votre succès digital</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Image 1 -->
            <div class="overflow-hidden rounded-2xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl cursor-pointer relative">
                <img 
                    data-title="Satisfaction garantie"
                    data-desc="Votre réussite est notre priorité. Nous plaçons la satisfaction client au cœur de chaque projet."
                    data-img="{{ asset('images/satisfaction.jpg') }}"
                    @click="
                        modalTitle = $event.target.dataset.title;
                        modalDesc  = $event.target.dataset.desc;
                        modalImg   = $event.target.dataset.img;
                        modalOpen  = true;
                    "
                    src="{{ asset('images/satisfaction.jpg') }}" 
                    alt="Satisfaction client" 
                    class="w-full h-60 object-cover"
                >
            </div>

            <!-- Image 2 -->
            <div class="overflow-hidden rounded-2xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl cursor-pointer relative">
                <img 
                    data-title="Des possibilités infinies"
                    data-desc="Que ce soit un site vitrine, e-commerce ou sur mesure, nous réalisons vos ambitions digitales."
                    data-img="{{ asset('images/possibilitejpg.jpg') }}"
                    @click="
                        modalTitle = $event.target.dataset.title;
                        modalDesc  = $event.target.dataset.desc;
                        modalImg   = $event.target.dataset.img;
                        modalOpen  = true;
                    "
                    src="{{ asset('images/possibilitejpg.jpg') }}" 
                    alt="Possibilités infinies" 
                    class="w-full h-60 object-cover"
                >
            </div>

            <!-- Image 3 -->
            <div class="overflow-hidden rounded-2xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl cursor-pointer relative">
                <img 
                    data-title="L'ambition au service du design"
                    data-desc="Chaque projet est une opportunité d'innover et de repousser les limites du design web."
                    data-img="{{ asset('images/ambition.jpg') }}"
                    @click="
                        modalTitle = $event.target.dataset.title;
                        modalDesc  = $event.target.dataset.desc;
                        modalImg   = $event.target.dataset.img;
                        modalOpen  = true;
                    "
                    src="{{ asset('images/ambition.jpg') }}" 
                    alt="Ambition" 
                    class="w-full h-60 object-cover"
                >
            </div>

            <!-- Image 4 -->
            <div class="overflow-hidden rounded-2xl shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl cursor-pointer relative">
                <img 
                    data-title="Créativité & Innovation"
                    data-desc="Nos équipes conjuguent créativité et technologie pour offrir une expérience digitale unique."
                    data-img="{{ asset('images/OIP.jpg') }}"
                    @click="
                        modalTitle = $event.target.dataset.title;
                        modalDesc  = $event.target.dataset.desc;
                        modalImg   = $event.target.dataset.img;
                        modalOpen  = true;
                    "
                    src="{{ asset('images/OIP.jpg') }}" 
                    alt="Créativité" 
                    class="w-full h-60 object-cover"
                >
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="text-center mt-12 space-x-6">
            @if(session('user'))
                <a href="{{ route('rdv') }}" 
                   class="inline-block bg-gradient-to-r from-blue-600 to-blue-500 hover:from-green-600 hover:to-green-700 
                          text-white font-semibold py-4 px-8 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-lg">
                    Prendre rendez-vous
                </a>
            @endif
        </div>
    </section>

    <!-- Section avis utilisateurs -->
    <section class="max-w-6xl w-full mt-20 px-6">
        <h2 class="text-4xl font-bold mb-8 text-center text-gray-800">Ce que nos utilisateurs disent</h2>

        <!-- Conteneur du défilement -->
        <div class="overflow-hidden relative">
            <div class="flex gap-6 animate-scroll">
                @foreach($avis as $av)
                    <div class="min-w-[300px] bg-white rounded-2xl shadow-lg p-6 flex-shrink-0">
                        <p class="text-gray-700 mb-4 italic">"{{ $av->commentaire }}"</p>
                        <div class="flex items-center">
                            <div class="font-semibold text-gray-900">{{ $av->user->firstname }} {{ $av->user->name }}</div>
                            <div class="ml-auto text-yellow-500">
                                @for($i=0; $i < $av->note; $i++)
                                    ★
                                @endfor
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Duplication pour un défilement fluide -->
                @foreach($avis as $av)
                    <div class="min-w-[300px] bg-white rounded-2xl shadow-lg p-6 flex-shrink-0 opacity-60">
                        <p class="text-gray-700 mb-4 italic">"{{ $av->commentaire }}"</p>
                        <div class="flex items-center">
                            <div class="font-semibold text-gray-900">{{ $av->user->firstname }} {{ $av->user->name }}</div>
                            <div class="ml-auto text-yellow-500">
                                @for($i=0; $i < $av->note; $i++)
                                    ★
                                @endfor
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if(session('user'))
            <div class="text-center mt-6">
                <a href="{{ route('avis.create') }}"
                   class="inline-block bg-gradient-to-r from-purple-500 to-pink-500 hover:from-pink-500 hover:to-purple-500 
                          text-white font-semibold py-3 px-6 rounded-full shadow-md hover:shadow-xl transition-all duration-300">
                    Laisser un avis
                </a>
            </div>
        @endif
    </section>

    <!-- Icône messagerie -->
    @if(session('user'))
        <a href="{{ route('messages.index') }}" class="fixed bottom-6 right-6 z-50">
            <div class="relative w-12 h-12">
                <img src="{{ asset('images/messagerie.png') }}" alt="Messagerie" class="w-full h-full hover:scale-110 transition-transform">
                @if($nouveauxMessages > 0)
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                @endif
            </div>
        </a>
    @endif

    <!-- === MODALE GLOBALE (UNIQUE) === -->
    <div 
        x-show="modalOpen" 
        x-cloak 
        x-transition.opacity.duration.200ms
        @keydown.escape.window="modalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center"
        style="display: none;"
    >
        <div @click="modalOpen = false" class="absolute inset-0 bg-black/60"></div>

        <div @click.stop class="relative bg-white rounded-2xl p-6 w-11/12 max-w-lg shadow-2xl z-10">
            <div class="flex items-start gap-4">
                <img :src="modalImg" alt="" class="w-24 h-24 object-cover rounded-lg flex-shrink-0">
                <div>
                    <h3 class="text-2xl font-semibold" x-text="modalTitle"></h3>
                    <p class="text-gray-600 mt-2" x-text="modalDesc"></p>
                </div>
            </div>

            <div class="mt-6 text-right">
                <button @click="modalOpen = false" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                    Fermer
                </button>
            </div>
        </div>
    </div>

</div>

<script src="//unpkg.com/alpinejs" defer></script>

<style>
/* Cache la scrollbar */
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

/* Animation du défilement des avis */
@keyframes scroll {
  0%   { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}

.animate-scroll {
  display: flex;
  animation: scroll 40s linear infinite;
  width: max-content;
}
</style>
@endsection
