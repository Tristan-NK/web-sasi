<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FormationController;

// routes/admin.php est chargé depuis RouteServiceProvider avec un préfixe `admin` et
// un préfixe de nom `admin.`. Ne redéfinissons pas le préfixe `admin` ici sinon
// les routes seront doublées (admin/admin/...).

Route::prefix('formations')->group(function () {
    Route::get('/', [FormationController::class, 'index'])->name('formations.index');
    Route::get('/create', [FormationController::class, 'create'])->name('formations.create');
    Route::post('/', [FormationController::class, 'store'])->name('formations.store');
    Route::get('/{formation}/edit', [FormationController::class, 'edit'])->name('formations.edit');
    Route::put('/{formation}', [FormationController::class, 'update'])->name('formations.update');
    Route::delete('/{formation}', [FormationController::class, 'destroy'])->name('formations.destroy');

    // Route pour les inscriptions (accessible via /admin/formations/inscriptions)
    Route::get('/inscriptions', [FormationController::class, 'inscriptions'])
        ->name('formations.inscriptions');
});
