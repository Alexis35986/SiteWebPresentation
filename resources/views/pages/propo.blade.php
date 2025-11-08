@extends('layouts.app')

@section('title', 'À propos')

@section('content')
<section class="relative bg-gray-100 py-20">
    <div class="max-w-4xl mx-auto px-6 md:px-0">

        <!-- Carte principale -->
        <div class="bg-white rounded-3xl shadow-2xl p-10 md:p-16 text-center relative overflow-hidden">
            
            <!-- Décorations flottantes -->
            <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-100 rounded-full opacity-30 animate-pulse"></div>
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-200 rounded-full opacity-20 animate-pulse"></div>

            <!-- Titre principal -->
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-8 drop-shadow-md">
                Je transforme vos idées en sites web
            </h1>

            <!-- Texte principal -->
            <p class="text-gray-700 text-lg md:text-xl mb-6">
                Je m'appelle <span class="font-semibold text-blue-600">Alexis Cerqueira</span>, diplômé de l'Université de Poitiers, et je mets mon expertise à votre service pour créer des sites web sur mesure.
            </p>

            <p class="text-gray-700 text-lg md:text-xl mb-6">
                Fort de plusieurs expériences en développement web et en création de logiciels full-stack, je vous propose des <span class="font-semibold text-blue-500">solutions modernes, performantes et personnalisables</span> selon vos besoins.
            </p>

            <p class="text-gray-700 text-lg md:text-xl">
                Mon objectif : vous offrir un site <span class="font-semibold text-blue-600">élégant, responsive et optimisé</span> pour vos utilisateurs, avec une interface intuitive et des fonctionnalités adaptées à votre activité.
            </p>
        </div>
    </div>
</section>
@endsection
