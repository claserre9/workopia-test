<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Composant Blade "classe" pour un lien de navigation.
 *
 * Utilisation dans une vue :  <x-nav-link :url="route('jobs')" :active="true">Emplois</x-nav-link>
 *
 * Comment Laravel fait le lien entre la balise et cette classe :
 *  - <x-nav-link> → le nom "nav-link" (kebab-case) devient la classe NavLink (PascalCase)
 *    dans app/View/Components. Si la classe n'existait pas, Laravel chercherait
 *    seulement la vue resources/views/components/nav-link.blade.php ("composant anonyme").
 *  - Chaque attribut de la balise dont le nom correspond à un paramètre du constructeur
 *    est passé à ce paramètre (url="..." → $url, active → $active, etc.).
 *  - Les attributs qui ne correspondent à AUCUN paramètre (ex. class="ml-2", id="...")
 *    ne sont pas perdus : ils sont regroupés dans $attributes, disponible dans la vue.
 */
class NavLink extends Component
{
    /**
     * Grâce à la "promotion de propriétés" de PHP 8 (le mot-clé public devant chaque
     * paramètre), chaque paramètre devient une propriété publique de la classe.
     * Toute propriété PUBLIQUE est automatiquement disponible comme variable dans la vue :
     * $url, $active et $mobile seront utilisables dans nav-link.blade.php.
     *
     * @param  string  $url  L'adresse du lien (obligatoire : pas de valeur par défaut).
     * @param  bool  $active  true si le lien correspond à la page courante (style « sélectionné »).
     * @param  bool  $mobile  true pour le style du menu mobile (texte plus grand).
     */
    public function __construct(
        public string $url,
        public bool $active = false,
        public bool $mobile = false,
    ) {}

    /**
     * Indique quelle vue Blade affiche ce composant.
     * 'components.nav-link' = resources/views/components/nav-link.blade.php
     */
    public function render(): View|Closure|string
    {
        return view('components.nav-link');
    }
}
