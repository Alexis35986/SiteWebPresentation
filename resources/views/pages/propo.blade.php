@extends('layouts.app')

@section('title', 'À propos')

@section('content')

<div 
    x-data="{ dark: window.matchMedia('(prefers-color-scheme: dark)').matches }"
    x-bind:class="
        dark 
            ? 'bg-[#0b0f19] text-gray-100' 
            : 'bg-[#eef2f8] text-gray-900'
    "
    class="min-h-screen overflow-x-hidden transition-colors duration-500"
>

    <!-- SECTION PARALLAX -->
    <section class="relative h-[70vh] flex items-center justify-center">

        <!-- Parallax BG -->
        <div 
            id="parallax-bg"
            class="absolute inset-0 bg-[url('/images/hero-design.jpg')] bg-cover bg-center opacity-40"
        ></div>

        <!-- Overlay moderne bleu profond -->
        <div class="absolute inset-0 bg-gradient-to-b 
                    from-blue-900/50 via-blue-800/40 to-black/70 
                    backdrop-blur-[2px]"></div>

        <!-- Titre -->
        <div class="relative z-10 text-center">
            <h1 class="text-5xl md:text-6xl font-extrabold drop-shadow-xl">
                À propos de <span class="text-blue-400">moi</span>
            </h1>
            <p class="mt-4 text-xl opacity-90 max-w-2xl mx-auto text-blue-200 drop-shadow">
                Développeur web passionné, créateur d’expériences uniques.
            </p>
        </div>

    </section>


    <!-- SCROLL INTERSTITIEL -->
    <section class="py-32 px-8 md:px-20 opacity-0" id="section-intro">

        <h2 class="text-4xl font-bold mb-10 text-center text-blue-500">
            Mon parcours & ma vision
        </h2>

        <p class="text-lg leading-relaxed max-w-3xl mx-auto mb-6 text-center opacity-80">
    Passionné par le développement web, je conçois des sites modernes, performants et pensés pour offrir la meilleure expérience utilisateur possible.
</p>


        <p class="text-lg leading-relaxed max-w-3xl mx-auto text-center opacity-80">
            Mon objectif : Transformer vos idées en produits numériques élégants, rapides et accessibles.
        </p>

    </section>


    <!-- GRID 3D TILT -->
    <section class="py-20 px-8 md:px-20">

        <h2 class="text-4xl font-bold text-center mb-16 text-blue-500">
            Compétences & Expertises
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

            @php
                $skills = [
                    ['icon' => '💻', 'title' => 'Développement Web', 'text' => "Applications rapides, sécurisées & scalables."],
                    ['icon' => '🎨', 'title' => 'Design UI/UX', 'text' => "Interfaces modernes, intuitives & épurées."],
                    ['icon' => '⚡', 'title' => 'Performance', 'text' => "Optimisation avancée pour un maximum de vitesse."],
                ];
            @endphp

            @foreach($skills as $s)
                <div 
                    class="p-10 rounded-3xl shadow-2xl 
                           bg-white/10 dark:bg-white/5
                           border border-white/10
                           backdrop-blur-xl
                           transform transition duration-500 
                           hover:scale-[1.05] hover:bg-blue-500/30 hover:shadow-blue-900/40"
                    data-tilt
                    data-tilt-max="17"
                    data-tilt-speed="350"
                >
                    <div class="text-5xl mb-4">{{ $s['icon'] }}</div>
                    <h3 class="text-2xl font-semibold mb-3 text-blue-400">{{ $s['title'] }}</h3>
                    <p class="opacity-80">{{ $s['text'] }}</p>
                </div>
            @endforeach

        </div>

    </section>


    <!-- SECTION CTA -->
    <section class="py-32 px-8 md:px-20 bg-gradient-to-b from-blue-700 to-blue-900 text-white">

        <div class="max-w-4xl mx-auto text-center opacity-0" id="gsap-cta">

            <h2 class="text-4xl font-bold mb-6 drop-shadow-lg">
                Ensemble, construisons votre projet
            </h2>

            <p class="text-xl mb-10 opacity-95">
                Un site sur mesure, pensé pour vos utilisateurs et votre réussite digitale.
            </p>

            @if(session('user'))
                <a href="{{ route('rdv') }}"
                   class="bg-white text-blue-800 font-bold px-10 py-4 rounded-full shadow-xl 
                          hover:bg-blue-200 transition">
                    Prendre rendez-vous
                </a>
            @endif

        </div>

    </section>

</div>


<!-- LIBS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.2/vanilla-tilt.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<script>
gsap.registerPlugin(ScrollTrigger);

// Parallax
document.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    document.getElementById('parallax-bg').style.transform = `translateY(${scrolled * 0.4}px)`;
});

// GSAP animations
gsap.to("#section-intro", { 
    opacity: 1, 
    y: -30, 
    duration: 1.5, 
    scrollTrigger: { trigger: "#section-intro" }
});

gsap.to("#gsap-cta", { 
    opacity: 1, 
    y: -20, 
    duration: 1.3, 
    scrollTrigger: { trigger: "#gsap-cta" }
});
</script>

@endsection
