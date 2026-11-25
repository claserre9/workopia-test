{{--
    Vue du composant <x-nav-link>.

    Ce composant a une classe PHP (app/View/Components/NavLink.php), donc :
      - Les props sont déclarées dans le constructeur de la classe, PAS avec @props.
        (@props sert uniquement aux composants "anonymes", c'est-à-dire sans classe.)
      - Les variables disponibles ici sont les propriétés publiques de la classe :
          $url    → l'adresse du lien
          $active → true si c'est la page courante
          $mobile → true pour la version du menu mobile

    Variables fournies automatiquement par Laravel dans TOUS les composants :
      - $slot       → le contenu placé entre <x-nav-link> et </x-nav-link> (ex. "Emplois").
      - $attributes → les autres attributs HTML passés à la balise (class, id, data-*, ...).

    $attributes->class([...]) fonctionne comme la directive @class :
      - une chaîne seule est toujours ajoutée ;
      - 'classe' => condition n'est ajoutée que si la condition est vraie ;
      - les classes passées depuis l'extérieur (ex. <x-nav-link class="ml-2">) sont fusionnées
        avec celles-ci au lieu de les écraser.
--}}
<a href="{{ $url }}"
   {{ $attributes->class([
       'rounded-md py-2 font-medium transition',
       'px-4 text-sm' => ! $mobile,
       'px-3 text-base' => $mobile,
       'bg-white/20 text-white' => $active,
       'text-blue-100 hover:bg-white/10 hover:text-white' => ! $active,
   ]) }}
   {{-- aria-current indique aux lecteurs d'écran quelle est la page courante --}}
   @if ($active) aria-current="page" @endif>
    {{ $slot }}
</a>
