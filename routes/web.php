<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Livewire\Backoffice\ContactManager;
use App\Livewire\Backoffice\Dashboard;
use App\Livewire\Backoffice\DemandMatcher;
use App\Livewire\Backoffice\FinanceManager;
use App\Livewire\Backoffice\KanbanPipeline;
use App\Livewire\Backoffice\LiveCustomizer;
use App\Livewire\Backoffice\MarketingSyndication;
use App\Livewire\Backoffice\NotaryDesk;
use App\Livewire\Backoffice\OwnerManager;
use App\Livewire\Backoffice\PropertyDetail;
use App\Livewire\Backoffice\PropertyManager;
use App\Livewire\Backoffice\PropertyWizard;
use App\Livewire\Backoffice\RentalDesk;
use App\Livewire\Backoffice\SecuritySettings;
use App\Livewire\Backoffice\ValuationEstimator;
use App\Livewire\Backoffice\VisitManager;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Público White-Label
|--------------------------------------------------------------------------
*/
Route::controller(PortalController::class)->group(function () {
    Route::get('/', 'home')->name('portal.home');
    Route::get('/propiedades', 'catalog')->name('portal.catalog');
    Route::get('/propiedad/{slug}', 'property')->name('portal.property');
    Route::get('/vender-valoracion-ia', 'valuation')->name('portal.valuation');
    Route::get('/la-agencia', 'agency')->name('portal.agency');
    Route::get('/servicios', 'services')->name('portal.services');
    Route::get('/zonas-prime', 'neighborhoods')->name('portal.neighborhoods');
    Route::get('/contacto', 'contact')->name('portal.contact');
    Route::get('/p/{slug}', 'customPage')->name('portal.custom_page');
    Route::get('/aviso-legal', fn (\Illuminate\Http\Request $request) => app(\App\Http\Controllers\PortalController::class)->legalPage('legal', $request))->name('portal.legal');
    Route::get('/privacidad', fn (\Illuminate\Http\Request $request) => app(\App\Http\Controllers\PortalController::class)->legalPage('privacy', $request))->name('portal.privacy');
    Route::get('/cookies', fn (\Illuminate\Http\Request $request) => app(\App\Http\Controllers\PortalController::class)->legalPage('cookies', $request))->name('portal.cookies');
    Route::get('/protocolo-pbc', fn (\Illuminate\Http\Request $request) => app(\App\Http\Controllers\PortalController::class)->legalPage('pbc', $request))->name('portal.pbc');
    Route::post('/lead/contacto', 'submitLead')->name('portal.submit_lead');
});

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::post('/login/quick/{user}', 'quickLogin')->name('login.quick');
    Route::post('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------
| Backoffice Privado de Agencia (Livewire + Blade)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/inmuebles', PropertyManager::class)->name('properties');
    Route::get('/inmuebles/crear', PropertyWizard::class)->name('properties.create');
    Route::get('/inmuebles/{property}', PropertyDetail::class)->name('properties.show');
    Route::get('/propietarios', OwnerManager::class)->name('owners');
    Route::get('/matching', DemandMatcher::class)->name('matching');
    Route::get('/pipeline', KanbanPipeline::class)->name('pipeline');
    Route::get('/visitas', VisitManager::class)->name('visits');
    Route::get('/contactos', OwnerManager::class)->name('contacts');
    Route::get('/expedientes', NotaryDesk::class)->name('notary');
    Route::get('/arras', NotaryDesk::class)->name('arras');
    Route::get('/alquileres', RentalDesk::class)->name('rentals');
    Route::get('/portales', MarketingSyndication::class)->name('marketing');
    Route::get('/honorarios', FinanceManager::class)->name('finances');
    Route::get('/tasaciones', ValuationEstimator::class)->name('valuations');
    Route::get('/ajustes', SecuritySettings::class)->name('settings');
    Route::get('/customizer', LiveCustomizer::class)->name('customizer');
    Route::post('/customizer/upload-image', [App\Http\Controllers\CustomizerUploadController::class, 'upload'])->name('customizer.upload_image');
});
