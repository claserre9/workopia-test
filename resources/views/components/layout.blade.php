<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ 'Workopia | ' . ($title ?? 'Jobs')}}</title>
    @vite('resources/css/app.css')
</head>

{{--
    flex + flex-col + min-h-screen sur <body>, et flex-1 sur <main> :
    le contenu prend tout l'espace libre, ce qui pousse le footer en bas de l'écran
    même quand la page a peu de contenu.
--}}
<body class="flex min-h-screen flex-col bg-gray-100">
<x-header/>

{{--
    Slot nommé "hero" : une page peut y mettre du contenu avec <x-slot:hero> ... </x-slot:hero>.
    @isset vérifie si la page l'a fourni ; les pages qui ne le fournissent pas n'affichent rien ici.
    Il est placé avant <main> pour pouvoir occuper toute la largeur de l'écran.
--}}
@isset($hero)
    {{ $hero }}
@endisset

<main class="container mx-auto mt-4 flex-1 p-4">
    {{$slot}}
</main>

<x-footer/>
</body>
</html>
