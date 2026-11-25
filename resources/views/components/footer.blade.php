{{--
    Vue du composant <x-footer>.

    $links() et $currentYear() sont des MÉTHODES publiques de app/View/Components/Footer.php.
    Remarque les parenthèses : $links est une méthode, il faut donc l'appeler avec $links().
--}}
<footer {{ $attributes->class('border-t border-white/10 bg-slate-900 text-slate-300') }}>
    <div class="container mx-auto px-4 py-10">
        <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
            {{-- Logo (même style que dans le header) --}}
            <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white">
                Work<span class="text-sky-300">opia</span>
            </a>

            <nav aria-label="Liens du pied de page">
                <ul class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm">
                    @foreach ($links() as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="transition hover:text-white">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <p class="mt-8 border-t border-white/10 pt-6 text-center text-sm text-slate-400">
            &copy; {{ $currentYear() }} Workopia. Tous droits réservés.
        </p>
    </div>
</footer>
