<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Grande bannière d'accueil (« hero ») affichée en haut de la page d'accueil.
 *
 * Utilisation :
 *   <x-hero />                                         → textes par défaut
 *   <x-hero title="Trouvez votre job" subtitle="..." /> → textes personnalisés
 *
 * Les paramètres ont des valeurs par défaut : ils sont donc optionnels dans la balise.
 */
class Hero extends Component
{
    /**
     * @param  string  $title  Le grand titre de la bannière.
     * @param  string  $subtitle  Le texte d'introduction sous le titre.
     */
    public function __construct(
        public string $title = 'Trouvez l\'emploi qui vous ressemble',
        public string $subtitle = 'Parcourez des centaines d\'offres ou publiez la vôtre en quelques minutes.',
    ) {}

    /**
     * Vue affichée : resources/views/components/hero.blade.php
     */
    public function render(): View|Closure|string
    {
        return view('components.hero');
    }
}
