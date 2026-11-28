<?php

namespace App\Providers;

use App\Models\User;
use App\Services\DestaqueSapatilha;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('administrar', fn (User $utilizador): bool => $utilizador->is_admin === true);
        Gate::define('usar-favoritos', fn (User $utilizador): bool => $utilizador->is_admin === false);
        View::composer(
            ['loja.inicio', 'sapatilhas.index', 'sapatilhas.show', 'marcas.index', 'marcas.show'],
            fn ($view) => $view->with('destaque', app(DestaqueSapatilha::class)->escolher(request()->session())),
        );
    }
}
