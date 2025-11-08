<?php

use Illuminate\Support\Facades\Route;

// ==================== CONTROLLERS PUBLICS ====================
use App\Http\Controllers\FormationController;
use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\PrestationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\AproposController; // ✅ Import ajouté ici !

// ==================== CONTROLLERS ADMIN ====================
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\FormationController as AdminFormationController;
use App\Http\Controllers\Admin\ActualiteController as AdminActualiteController;
use App\Http\Controllers\Admin\PrestationController as AdminPrestationController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\HomeContentController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\RemaboxController; // ✅ Import unique

// ===========================================================
// ==================== ROUTES PUBLIQUES =====================
// ===========================================================

// Page d’accueil
Route::get('/', function () {
    return view('index');
});

// Formulaire de contact (public)
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Formations (public)
Route::get('/formation', [FormationController::class, 'index'])->name('formation.index');
Route::get('/formation/{id}/inscription', [FormationController::class, 'showForm'])->name('formation.inscription');
Route::post('/formation/inscription', [FormationController::class, 'store'])->name('formation.store');

// Actualités (public)
Route::get('/actualites', [ActualiteController::class, 'index'])->name('actualites.index');

// Prestations (public)
Route::get('/prestations', [PrestationController::class, 'index'])->name('prestations.index');

// Newsletter (abonnement public)
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

// ==================== ROUTE REMABOX (PUBLIQUE) ====================
Route::get('/remabox', [RemaboxController::class, 'showPublic'])->name('remabox');

// Mentions légales et politique
Route::view('/mentions-legales', 'pages.mentions-legales')->name('mentions-legales');
Route::view('/politique-confidentialite', 'pages.politique-confidentialite')->name('politique-confidentialite');

// Page publique "À propos"
Route::get('/apropos', [AproposController::class, 'index'])->name('apropos');

// ===========================================================
// ==================== DASHBOARD ADMIN ======================
// ===========================================================

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

// ==================== DASHBOARD UTILISATEUR ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard');
    })->name('dashboard');
});

// ==================== REGISTER (BREEZE) ====================
Route::get('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'store'])
    ->middleware('guest');

// ==================== AUTH (BREEZE) ====================
require __DIR__ . '/auth.php';

// ===========================================================
// ==================== ROUTES ADMIN =========================
// ===========================================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        // Tableau de bord
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Ressources principales
        Route::resource('formations', AdminFormationController::class);
        Route::resource('actualites', AdminActualiteController::class);
        Route::resource('prestations', AdminPrestationController::class);

        // Inscriptions aux formations
        Route::get('formations/inscriptions', [AdminFormationController::class, 'inscriptions'])
            ->name('formations.inscriptions');

        // Contacts
        Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');

        // Newsletters
        Route::get('newsletters', [AdminNewsletterController::class, 'index'])->name('newsletters.index');

        // Paramètres
        Route::resource('settings', AdminSettingController::class)->only(['index', 'edit', 'update']);

        // Contenu Accueil
        Route::get('/home', [HomeContentController::class, 'index'])->name('home.index');
        Route::get('/home/edit', [HomeContentController::class, 'edit'])->name('home.edit');
        Route::post('/home/update', [HomeContentController::class, 'update'])->name('home.update');

        // ✅ Gestion du contenu Remabox (admin)
        Route::resource('remabox', RemaboxController::class);

        // ✅ Gestion de la page "À propos"
        Route::get('/apropos', [AproposController::class, 'adminIndex'])->name('apropos');
        Route::post('/apropos', [AproposController::class, 'update'])->name('apropos.update');
        
        // === À PROPOS (Admin) ===
Route::get('/apropos/edit', [\App\Http\Controllers\Admin\AproposController::class, 'edit'])
    ->name('apropos.edit');
Route::post('/apropos/update', [\App\Http\Controllers\Admin\AproposController::class, 'update'])
    ->name('apropos.update');

// ✅ Activer / Désactiver une formation
Route::patch('/formations/{id}/toggle', [AdminFormationController::class, 'toggle'])
    ->name('formations.toggle');

    
        // ✅ Nouvelle route pour activer/désactiver une formation
        Route::patch('/formations/{id}/toggle', [App\Http\Controllers\Admin\FormationController::class, 'toggle'])
            ->name('formations.toggle');
    });
