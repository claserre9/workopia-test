<x-layout>
    {{--
        On envoie le composant Hero dans le slot nommé "hero" du layout.
        Seule la page d'accueil le fait, donc le hero n'apparaît que sur cette page.
    --}}
    <x-slot:hero>
        <x-hero />
    </x-slot:hero>

    <h1>Homepage</h1>
</x-layout>
