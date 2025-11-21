@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<div 
    x-data="{ modalOpen: false, modalTitle: '', modalDesc: '', modalImg: '' }"
    class="bg-[#0f0f11] text-white min-h-screen overflow-hidden"
>

    <!-- HERO SECTION -->
    <section class="relative w-full h-[85vh] flex items-center">

        <!-- Image en fond -->
        <img 
            src="{{ asset('images/hero-design.jpg') }}" 
            class="absolute inset-0 w-full h-full object-cover opacity-20"
        >

        <!-- Overlay sombre haut de gamme -->
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b0b0d] via-[#0b0b0df5] to-black/40"></div>

        <!-- Halo décoratif -->
        <div class="absolute -left-20 top-1/3 w-[420px] h-[420px] bg-[#ff7a1a]/20 blur-[150px]"></div>
        <div class="absolute right-0 bottom-20 w-[350px] h-[350px] bg-indigo-500/20 blur-[140px]"></div>

        <!-- Texte -->
        <div class="relative z-20 px-10 lg:px-24 max-w-3xl">

            <h1 class="text-6xl lg:text-7xl font-extrabold leading-tight mb-6 drop-shadow-xl">
                Créons un design <br>
                <span class="text-[#ff7a1a]">d’exception</span>
            </h1>

            <p class="text-gray-300 text-xl max-w-xl mb-10 opacity-90">
                Un site moderne, élégant et optimisé pour propulser votre présence digitale.
            </p>

            @if(session('user'))
                <a href="{{ route('rdv') }}" 
                   class="inline-block bg-[#ff7a1a] hover:bg-[#e56a0f] px-8 py-4 rounded-full 
                          text-lg font-semibold shadow-[0_10px_30px_rgba(0,0,0,0.6)] 
                          hover:scale-105 transition-all">
                    Prendre rendez-vous
                </a>
            @endif

        </div>

    </section>

    <!-- SECTION PROJETS -->
    <section class="py-24 px-8 lg:px-20 bg-[#0f0f11] relative">

        <!-- Halo top -->
        <div class="absolute inset-x-0 -top-12 mx-auto w-96 h-96 bg-indigo-500/10 blur-[150px]"></div>

        <h2 class="text-4xl font-semibold mb-16 text-center tracking-wide text-white/90">
            Nos univers de création
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            @php
                $cards = [
                    ['img' => 'satisfaction.jpg', 'title' => 'Satisfaction garantie', 'desc' => "Votre réussite est notre priorité."],
                    ['img' => 'possibilitejpg.jpg', 'title' => 'Des possibilités infinies', 'desc' => "Sites vitrines, e-commerce ou sur mesure."],
                    ['img' => 'ambition.jpg', 'title' => "L'ambition du design", 'desc' => "Des créations qui repoussent les limites."],
                    ['img' => 'OIP.jpg', 'title' => 'Créativité & Innovation', 'desc' => "Une expérience digitale unique."]
                ];
            @endphp

            @foreach($cards as $c)
            <div class="relative group overflow-hidden rounded-3xl border border-white/10 
                        bg-[#1a1a1d]/40 backdrop-blur-xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.7)]
                        hover:-translate-y-2 transition duration-500 cursor-pointer">

                <img 
                    src="{{ asset('images/' . $c['img']) }}"
                    alt="{{ $c['title'] }}"
                    class="w-full h-64 object-cover transform group-hover:scale-110 
                           transition duration-[900ms]"
                    data-title="{{ $c['title'] }}"
                    data-desc="{{ $c['desc'] }}"
                    data-img="{{ asset('images/' . $c['img']) }}"
                    @click="
                        modalTitle = $event.target.dataset.title;
                        modalDesc  = $event.target.dataset.desc;
                        modalImg   = $event.target.dataset.img;
                        modalOpen  = true;
                    "
                >

                <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/80 opacity-0 
                            group-hover:opacity-100 transition duration-500 flex items-end p-6">

                    <h3 class="text-xl font-semibold">{{ $c['title'] }}</h3>
                </div>

            </div>
            @endforeach

        </div>

    </section>

    <!-- SECTION AVIS -->
    <section class="py-24 px-8 lg:px-20 bg-[#141417] relative">

        <h2 class="text-4xl font-semibold mb-16 text-center tracking-wide text-white/90">
            Ils nous font confiance
        </h2>

        @if($avis->isEmpty())
            <p class="text-center text-gray-400 italic">
                Aucun avis pour le moment.
            </p>
        @else

            <div class="overflow-hidden relative">

                <div class="flex gap-8 animate-scroll hover:[animation-play-state:paused]">

                    @foreach($avis as $av)
                    <div class="min-w-[320px] bg-[#1a1a1d] rounded-2xl shadow-xl p-6 flex-shrink-0 
                                border border-white/10 backdrop-blur-xl">

                        <p class="text-gray-300 mb-4 italic">"{{ $av->commentaire }}"</p>

                        <div class="flex items-center">
                            <span class="font-semibold text-white">
                                {{ $av->user->firstname }} {{ $av->user->name }}
                            </span>

                            <span class="text-yellow-400 ml-auto drop-shadow">
                                @for($i=0; $i < $av->note; $i++)
                                    ★
                                @endfor
                            </span>
                        </div>

                    </div>
                    @endforeach

                </div>

            </div>

        @endif

        @if(session('user'))
            <div class="text-center mt-10">
                <a href="{{ route('avis.create') }}" 
                    class="bg-[#ff7a1a] hover:bg-[#e56a0f] px-8 py-3 rounded-full text-white 
                           font-semibold shadow-[0_10px_30px_rgba(0,0,0,0.6)] hover:scale-105 transition">
                    Laisser un avis
                </a>
            </div>
        @endif

    </section>

    <!-- MESSAGERIE FLOTTANTE -->
    @if(session('user'))
        <a href="{{ route('messages.index') }}" class="fixed bottom-8 right-8 z-50">
            <div class="relative w-14 h-14">
                <img src="{{ asset('images/messagerie.png') }}" 
                     class="w-full h-full hover:scale-110 transition">
                @if($nouveauxMessages > 0)
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full animate-pulse"></span>
                @endif
            </div>
        </a>
    @endif
                <!-- INSTAGRAM FLOTTANT -->
<a href="https://www.instagram.com/__alexis__c_/" target="_blank" 
   class="fixed bottom-8 right-24 z-50">
    <div class="relative w-14 h-14">
        <img src="{{ asset('images/instagram.png') }}" 
             class="w-full h-full hover:scale-110 transition">
    </div>
</a>

    <!-- MODALE -->
    <div 
        x-show="modalOpen"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black/70 backdrop-blur-sm z-50"
        @keydown.escape.window="modalOpen=false">

        <div class="bg-[#1a1a1d] p-8 rounded-2xl shadow-2xl w-11/12 max-w-lg border border-white/10"
             @click.stop>

            <img :src="modalImg" class="w-full h-64 object-cover rounded-xl mb-6">

            <h3 class="text-3xl font-semibold mb-2 text-white" x-text="modalTitle"></h3>

            <p class="text-gray-300" x-text="modalDesc"></p>

            <div class="text-right mt-6">
                <button @click="modalOpen=false"
                        class="px-5 py-2 bg-[#ff7a1a] hover:bg-[#e56a0f] rounded-lg">
                    Fermer
                </button>
            </div>

        </div>

    </div>

</div>

<script src="//unpkg.com/alpinejs" defer></script>

<style>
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
