<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-beige-50 text-charcoal-900 antialiased">
        <div class="flex min-h-svh flex-col">
            <header class="bg-forest-950 text-white">
                <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-semibold tracking-tight" wire:navigate>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-wood-400/30 bg-wood-300/15">
                            <x-app-logo-icon class="h-5 w-5 fill-current text-wood-300" />
                        </span>
                        <span>{{ config('app.name', 'WoodNest') }}</span>
                    </a>

                    <a href="{{ route('cabins.index') }}" class="text-xs font-semibold text-wood-200 transition-colors hover:text-white">
                        Explore cabins
                    </a>
                </div>
            </header>

            <main class="flex flex-1 items-center justify-center px-4 py-10 sm:py-14">
                <div class="w-full max-w-md">
                    <div class="rounded-3xl border border-wood-100 bg-white p-6 shadow-xl shadow-forest-950/5 sm:p-8">
                        <div class="flex flex-col gap-6">
                            {{ $slot }}
                        </div>
                    </div>

                    <p class="mt-6 text-center text-[11px] text-zinc-500">
                        WoodNest · Handpicked cabin escapes
                    </p>
                </div>
            </main>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
