@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<section 
    class="max-w-3xl mx-auto my-24 p-10 
           rounded-3xl shadow-2xl text-center relative overflow-hidden
           bg-white/10 dark:bg-white/5 backdrop-blur-xl 
           border border-white/10 transition"
>

    <!-- Effets décoratifs -->
    <div class="absolute -top-20 -left-20 w-56 h-56 
                bg-blue-500/20 rounded-full blur-3xl"></div>

    <div class="absolute -bottom-24 -right-24 w-72 h-72 
                bg-blue-700/20 rounded-full blur-3xl"></div>

    <!-- Titre -->
    <h2 class="text-4xl font-extrabold mb-6 text-blue-400 drop-shadow-xl">
        Contactez-moi
    </h2>

    <p class="text-gray-300 mb-10 max-w-xl mx-auto leading-relaxed">
        Vous pouvez me contacter pour toute demande de création de site web moderne, 
        élégant et performant — ou simplement si vous avez une question.
    </p>

    <!-- Bloc contact -->
    <div class="flex flex-col md:flex-row justify-center items-center gap-6">

        <!-- Téléphone -->
        <a href="tel:+33769867281" 
           class="flex items-center px-7 py-4 rounded-2xl
                  bg-blue-500/10 hover:bg-blue-500/20
                  border border-white/10 backdrop-blur-lg
                  shadow-lg hover:shadow-blue-900/40 transition
                  animate-float">
            
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-7 w-7 text-blue-400 mr-3" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" 
                      d="M3 5h2l2 5-2 2v6h6l2-2 5 2v2H3V5z"/>
            </svg>

            <span class="text-white font-medium text-lg">+33 7 69 86 72 81</span>
        </a>

        <!-- Email -->
        <a href="mailto:alexis.webcrea@gmail.com" 
           class="flex items-center px-7 py-4 rounded-2xl
                  bg-blue-500/10 hover:bg-blue-500/20
                  border border-white/10 backdrop-blur-lg
                  shadow-lg hover:shadow-blue-900/40 transition
                  animate-float animation-delay-500">
            
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-7 w-7 text-blue-400 mr-3" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" 
                      d="M16 12H8m0 0l4-4m0 8l-4-4"/>
            </svg>

            <span class="text-white font-medium text-lg">alexis.webcrea@gmail.com</span>
        </a>

    </div>

    <!-- CTA -->
    @if(!session('user'))
    <div class="mt-12 text-center">
        <a href="/inscription"
           class="inline-block px-10 py-4 rounded-full text-lg font-semibold
                  bg-gradient-to-r from-blue-500 to-blue-700
                  hover:from-blue-600 hover:to-blue-800
                  text-white shadow-xl hover:shadow-2xl transition">
            Commencez votre projet
        </a>
    </div>
    @endif

</section>

<!-- Animations -->
<style>
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}
.animate-float {
  animation: float 3s ease-in-out infinite;
}
.animation-delay-500 {
  animation-delay: 0.5s;
}
</style>

@endsection
