{{--
    Vue du composant <x-hero>.

    $title et $subtitle viennent des propriétés publiques de app/View/Components/Hero.php.
    $attributes permet d'ajouter des classes depuis l'extérieur, ex. <x-hero class="mb-8" />.

    Ce composant est pleine largeur : il est affiché par le layout dans le slot nommé "hero",
    en dehors du <main class="container">, pour que le fond aille d'un bord à l'autre de l'écran.
--}}
<section {{ $attributes->class('relative overflow-hidden bg-linear-to-br from-indigo-800 via-blue-700 to-sky-500 text-white') }}>
    {{-- Cercles décoratifs flous en arrière-plan (purement visuels, cachés aux lecteurs d'écran) --}}
    <div aria-hidden="true" class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-sky-300/30 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 right-0 h-96 w-96 rounded-full bg-indigo-400/30 blur-3xl"></div>

    <div class="container relative mx-auto px-4 py-20 text-center md:py-28">
        <h1 class="mx-auto max-w-3xl text-4xl font-extrabold tracking-tight md:text-6xl">
            {{ $title }}
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-lg text-blue-100 md:text-xl">
            {{ $subtitle }}
        </p>

        {{-- Boutons d'action : on utilise route('nom') plutôt qu'une URL écrite à la main --}}
        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <a href="{{ route('jobs') }}"
               class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3 font-semibold text-indigo-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-sky-50">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/>
                </svg>
                Voir les emplois
            </a>

            <a href="{{ route('jobs.create') }}"
               class="inline-flex items-center gap-2 rounded-full px-7 py-3 font-semibold text-white ring-2 ring-white/60 transition hover:bg-white/10 hover:ring-white">
                Publier une offre
            </a>
        </div>
    </div>
</section>
