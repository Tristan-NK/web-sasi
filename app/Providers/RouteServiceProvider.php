<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        $this->routes(function () {
            // ⚙️ Routes publiques
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // ⚙️ Routes API
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));

            // ⚙️ Routes ADMIN (ce qu’il manquait)
            Route::middleware('web')
                ->prefix('admin')        // => ton URL commencera par /admin
                ->as('admin.')           // => tes noms de routes commenceront par admin.
                ->group(base_path('routes/admin.php'));
        });
    }
}
