<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', "Lupe's Lunch") }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-[var(--bg-page)] text-[var(--text-primary)] antialiased">
    <div class="min-h-screen flex flex-col">
      @include('layouts.navigation')

      @isset($header)
        {{-- Mantenemos un padding arriba para separar del menú de tarjetas --}}
        <header class="px-4 pt-6 sm:px-6 lg:px-8">
          <div class="header-card rounded-3xl border border-[var(--border-subtle)] bg-[var(--bg-surface)] px-6 py-6 shadow-lg shadow-black/5 lg:px-8">
            {{ $header }}
          </div>
        </header>
      @endisset

      {{-- CORRECCIÓN: Se redujo el padding-top de pt-6 a pt-4 para juntar el contenido a su header --}}
      <main class="flex-1 px-4 pb-12 pt-4 sm:px-6 lg:px-8">
        {{ $slot }}
      </main>
    </div>
  </body>
</html>
