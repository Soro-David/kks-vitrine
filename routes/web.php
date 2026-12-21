<?php

use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\SiteSectionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\VitrinePageController;
use App\Http\Controllers\WhatsappQrController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Routes du Site Vitrine (dossier resources/js/vitrine/)
|--------------------------------------------------------------------------
*/
Route::controller(VitrinePageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/services', 'services')->name('vitrine.services');
    Route::get('/realisations', 'realisations')->name('vitrine.realisations');
    Route::get('/conseil-support', 'accompagnement')->name('vitrine.conseil');
    Route::get('/accompagnement', 'accompagnement')->name('vitrine.accompagnement');
    Route::get('/a-propos', 'aPropos')->name('vitrine.apropos');
    Route::get('/contact', 'contact')->name('vitrine.contact');
});

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('vitrine.contact.store');

Route::get('/whatsapp-qr.svg', [WhatsappQrController::class, 'show'])
    ->name('vitrine.whatsapp-qr');

/*
|--------------------------------------------------------------------------
| Routes de l'Espace Authentifié / Administration
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('admin', '/dashboard');
    Route::get('dashboard', [AdminPageController::class, 'dashboard'])->name('dashboard');
    Route::controller(AdminContactMessageController::class)->prefix('messages')->name('messages.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('{contactMessage}/read', 'markAsRead')->name('read');
        Route::delete('{contactMessage}', 'destroy')->name('destroy');
    });
    Route::controller(UserController::class)->prefix('users')->name('users.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::delete('{user}', 'destroy')->name('destroy');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::controller(AdminPageController::class)->group(function () {
            Route::get('accueil', 'accueil')->name('accueil');
            Route::get('services', 'services')->name('services');
            Route::get('realisations', 'realisations')->name('realisations');
            Route::get('accompagnement', 'accompagnement')->name('accompagnement');
            Route::get('contact', 'contact')->name('contact');
            Route::get('a-propos', 'aPropos')->name('apropos');
        });

        Route::controller(SiteSectionController::class)->prefix('sections')->name('sections.')->group(function () {
            Route::post('upload-image', 'uploadImage')->name('upload-image');
            Route::put('{siteSection}', 'update')->name('update');
        });
    });
});

require __DIR__.'/settings.php';

Route::fallback(function () {
    return Inertia::render('vitrine/NotFound')
        ->toResponse(request())
        ->setStatusCode(404);
});
