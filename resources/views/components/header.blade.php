@php
    $links = [
        ['label' => 'Accueil', 'url' => url('/'), 'active' => request()->is('/')],
        ['label' => 'Emplois', 'url' => route('jobs'), 'active' => request()->is('jobs') || (request()->is('jobs/*') && ! request()->routeIs('jobs.create'))],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-white/10 bg-linear-to-r from-indigo-700 via-blue-700 to-sky-600 shadow-lg">
    <div class="container mx-auto px-4">
        <input type="checkbox" id="mobile-menu-toggle" class="peer hidden">

        <div class="flex h-16 items-center justify-between">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="group flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 ring-1 ring-white/25 transition group-hover:bg-white/25">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7h-4V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1ZM10 5h4v2h-4V5Z"/>
                    </svg>
                </span>
                <span class="text-xl font-bold tracking-tight text-white">
                    Work<span class="text-sky-200">opia</span>
                </span>
            </a>

            {{-- Navigation desktop --}}
            <nav class="hidden items-center gap-1 md:flex">
                @foreach ($links as $link)
                    {{--
                        Le ":" devant un attribut signifie « ceci est du PHP, pas du texte ».
                          :url="$link['url']"   → passe la VALEUR de la variable
                          url="$link['url']"    → passerait littéralement le texte "$link['url']"
                        Pour un booléen il faut donc écrire :active="..." (sinon on passerait une chaîne).
                    --}}
                    <x-nav-link :url="$link['url']" :active="$link['active']">
                        {{ $link['label'] }}
                    </x-nav-link>
                @endforeach

                <a href="{{ route('jobs.create') }}"
                   class="ml-3 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2 text-sm font-semibold text-indigo-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-sky-50 hover:shadow-md">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    Publier une offre
                </a>
            </nav>

            {{-- Bouton menu mobile --}}
            <label for="mobile-menu-toggle"
                   class="cursor-pointer rounded-md p-2 text-white transition hover:bg-white/10 md:hidden"
                   aria-label="Ouvrir le menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </label>
        </div>

        {{-- Navigation mobile --}}
        <nav class="hidden flex-col gap-1 border-t border-white/10 pb-4 pt-2 peer-checked:flex md:hidden">
            @foreach ($links as $link)
                {{-- Un attribut sans valeur (ici "mobile") est reçu comme true par le composant. --}}
                <x-nav-link :url="$link['url']" :active="$link['active']" mobile>
                    {{ $link['label'] }}
                </x-nav-link>
            @endforeach

            <a href="{{ route('jobs.create') }}"
               class="mt-2 rounded-full bg-white px-4 py-2 text-center font-semibold text-indigo-700 transition hover:bg-sky-50">
                Publier une offre
            </a>
        </nav>
    </div>
</header>
