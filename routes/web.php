<?php

use Illuminate\Support\Facades\Route;

/*
 * The React SPA is a single anchor-scrolled page — this catch-all just serves
 * the Blade shell for anything that isn't the public API, storage, the Vite
 * build output, or Filament (its panel path, Livewire endpoints, and its
 * published static assets).
 */
Route::view('/{any?}', 'app')
    ->where('any', '^(?!api|storage|build|loginadmn|livewire|css/filament|js/filament|fonts/filament).*$')
    ->name('spa');
