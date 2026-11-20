@props(['title' => 'Luxury Cabin Booking Platform'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth scroll-pt-20">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="bg-beige-50 text-charcoal-900 antialiased selection:bg-wood-300 selection:text-wood-950">
        {{ $slot }}

        @fluxScripts
    </body>
</html>
