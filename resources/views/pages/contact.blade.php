@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="max-w-3xl mx-auto my-20 p-8 bg-white rounded-3xl shadow-2xl text-center relative overflow-hidden">
    
    <!-- Décoration : petits cercles et formes -->
    <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-100 rounded-full opacity-30 animate-pulse"></div>
    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-200 rounded-full opacity-20 animate-pulse"></div>
    
    <h2 class="text-3xl font-extrabold mb-6 text-gray-900">Contactez-moi</h2>
    <p class="text-gray-600 mb-6 max-w-xl mx-auto">Vous pouvez me contacter pour toute demande de création de site web sur mesure ou pour toute question concernant vos projets digitaux.</p>

    <div class="flex flex-col md:flex-row justify-center items-center gap-6">
        <!-- Téléphone -->
        <a href="tel:+33769867281" 
           class="flex items-center bg-blue-50 hover:bg-blue-100 transition rounded-xl px-6 py-4 shadow-md hover:shadow-lg animate-float">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h2l2 5-2 2v6h6l2-2 5 2v2H3V5z" />
            </svg>
            <span class="text-gray-800 font-medium">+33 7 69 86 72 81</span>
        </a>

        <!-- Email -->
        <a href="mailto:alexis.webcrea@gmail.com" 
           class="flex items-center bg-blue-50 hover:bg-blue-100 transition rounded-xl px-6 py-4 shadow-md hover:shadow-lg animate-float animation-delay-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 12H8m0 0l4-4m0 8l-4-4" />
            </svg>
            <span class="text-gray-800 font-medium">alexis.webcrea@gmail.com</span>
        </a>
    </div>

    <!-- Bouton CTA -->
@if(!session('user'))
<div class="mt-10 text-center">
    <a href="/inscription"
       class="inline-block bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 
              text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
        Commencez votre projet
    </a>
</div>
@endif
</section>

<!-- Animations personnalisées -->
<style>
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}
.animate-float {
  animation: float 3s ease-in-out infinite;
}
/* Décalage pour la deuxième animation */
.animation-delay-500 {
  animation-delay: 0.5s;
}
</style>
@endsection
