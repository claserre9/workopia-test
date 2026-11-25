<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Pied de page affiché sur toutes les pages (via le layout).
 *
 * Ce composant ne reçoit aucune prop : le constructeur vide a donc été supprimé
 * (PHP utilise alors le constructeur par défaut de la classe parente).
 *
 * Nouveauté par rapport aux autres composants : les MÉTHODES publiques sont aussi
 * disponibles dans la vue. currentYear() s'appelle dans Blade avec {{ $currentYear() }}.
 * Pratique pour garder la logique PHP dans la classe et la vue simple.
 */
class Footer extends Component
{
    /**
     * L'année courante, pour le copyright (toujours à jour, pas besoin de la modifier chaque année).
     */
    public function currentYear(): int
    {
        return now()->year;
    }

    /**
     * Les liens du pied de page.
     * Dans la vue : @foreach ($links() as $link) ...
     *
     * @return array<int, array{label: string, url: string}>
     */
    public function links(): array
    {
        return [
            ['label' => 'Accueil', 'url' => url('/')],
            ['label' => 'Emplois', 'url' => route('jobs')],
            ['label' => 'Publier une offre', 'url' => route('jobs.create')],
        ];
    }

    /**
     * Vue affichée : resources/views/components/footer.blade.php
     */
    public function render(): View|Closure|string
    {
        return view('components.footer');
    }
}
