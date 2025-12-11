<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ======================
// CONTROLADORES BASE
// ======================
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\Auth\CajeraSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Cajera\CustomerController;

// ======================
// CONTROLADORES ADMIN
// ======================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\CashierSessionController;
use App\Http\Controllers\Admin\CreditController;
use App\Http\Controllers\Admin\ProfitController;
// 🔧 futuro: ajustes de costos indirectos
use App\Http\Controllers\Admin\SettingController;

// ======================
// REDIRECCIÓN BASE
// ======================
Route::get('/', fn() => redirect()->route('login'));

// ======================
// AUTH (login / registro / etc.)
// ======================
require __DIR__ . '/auth.php';

// ======================
// PERFIL (usuarios logueados)
// ======================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ======================
// DASHBOARD GENERAL SEGÚN ROL
// ======================
Route::get('/dashboard', function () {
    if (Auth::guard('admin')->check())   return redirect()->route('admin.dashboard');
    if (Auth::guard('cajera')->check())  return redirect()->route('cajera.dashboard');

    $user = Auth::user();
    /** @var \App\Models\User|null $user */
    if ($user && $user->hasRole('administrador')) {
        return redirect()->route('admin.dashboard');
    }
    if ($user && $user->hasRole('cajera')) {
        return redirect()->route('cajera.dashboard');
    }

    abort(403, 'No tienes un rol asignado.');
})->name('dashboard');

// ======================
// LOGOUTS POR GUARD
// ======================
Route::middleware(['session.cookie:session_admin_v2', 'auth:admin'])->group(function () {
    Route::post('/admin/logout', [AdminSessionController::class, 'destroy'])->name('admin.logout');
});
Route::middleware(['session.cookie:session_cajera_v2', 'auth:cajera'])->group(function () {
    Route::post('/cajera/logout', [CajeraSessionController::class, 'destroy'])->name('cajera.logout');
});

// ======================
// 🧭 ADMINISTRADOR
// ======================
Route::middleware([
    'session.cookie:session_admin_v2',
    'auth:admin',
    'role:administrador|admin,admin', // Spatie roles (admin guard)
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // === DASHBOARD ===
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // === PRODUCTOS / TASA / USUARIOS ===
        Route::resource('products', ProductController::class)->except(['show']);

        Route::get('rate/edit', [RateController::class, 'edit'])->name('rate.edit');
        Route::put('rate',      [RateController::class, 'update'])->name('rate.update');

        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

        // === ANALYTICS ===
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

        // === COSTEO: INGREDIENTES Y RECETAS ===
        Route::resource('ingredients', IngredientController::class)
            ->except(['show', 'edit', 'create']);

        Route::prefix('recipes')->name('recipes.')->group(function () {
            Route::get('/', [RecipeController::class, 'index'])->name('index');
            Route::get('/{product}/edit', [RecipeController::class, 'edit'])->name('edit');
            Route::post('/{product}', [RecipeController::class, 'store'])->name('store');
            Route::put('/{product}/{ingredientId}', [RecipeController::class, 'update'])->name('update');
            Route::delete('/{product}/{ingredientId}', [RecipeController::class, 'destroy'])->name('destroy');
        });

        // === 💰 MÓDULO DE GANANCIAS / COSTOS ===
        Route::get('profits',       [ProfitController::class, 'index'])->name('profits.index');
        Route::post('profits/cost', [ProfitController::class, 'storeCost'])->name('profits.cost.store');

        // === ⚙️ FUTURO: AJUSTES DE COSTOS INDIRECTOS ===
        Route::get('settings/costos', [SettingController::class, 'edit'])->name('settings.costs.edit');
        Route::post('settings/costos', [SettingController::class, 'update'])->name('settings.costs.update');

        // === GESTIÓN (Cajas / Deudas) ===
        Route::prefix('gestion')->name('sales.')->group(function () {
            Route::get('cajas',                 [CashierSessionController::class, 'index'])->name('sessions.index');
            Route::get('cajas/{session}',       [CashierSessionController::class, 'show'])->name('sessions.show');
            Route::post('cajas/{session}/cerrar', [CashierSessionController::class, 'close'])->name('sessions.close');
            Route::get('cajas/{session}/reporte', [CashierSessionController::class, 'pdf'])->name('sessions.pdf');

            Route::get('deudas',                 [CreditController::class, 'index'])->name('credits.index');
            Route::get('deudas/{order}',         [CreditController::class, 'show'])->name('credits.show');
            Route::post('deudas/{order}/cerrar', [CreditController::class, 'close'])->name('credits.close');
        });

        // === VENTAS PARA ADMIN (Deshabilitado) ===
        Route::prefix('ventas-admin-disabled')->name('orders_disabled.')->group(function () {
            Route::get('nueva',            [\App\Http\Controllers\Cajera\OrderController::class, 'create'])->name('create');
            Route::post('',                [\App\Http\Controllers\Cajera\OrderController::class, 'store'])->name('store');
            Route::get('{order}',          [\App\Http\Controllers\Cajera\OrderController::class, 'show'])->name('show');
            Route::get('{order}/ticket',   [\App\Http\Controllers\Cajera\OrderController::class, 'ticket'])->name('ticket');
        });
    });

// ======================
// 💵 CAJERA
// ======================
Route::middleware([
    'session.cookie:session_cajera_v2',
    'auth:cajera',
    'role:cajera,cajera',
])
    ->prefix('cajera')
    ->name('cajera.')
    ->group(function () {
        Route::get('/dashboard',            [\App\Http\Controllers\Cajera\DashboardController::class, 'index'])->name('dashboard');
        Route::get('ventas/nueva',          [\App\Http\Controllers\Cajera\OrderController::class, 'create'])->name('orders.create');
        Route::post('ventas',               [\App\Http\Controllers\Cajera\OrderController::class, 'store'])->name('orders.store');
        Route::get('ventas/{order}',        [\App\Http\Controllers\Cajera\OrderController::class, 'show'])->name('orders.show');
        Route::get('ventas/{order}/ticket', [\App\Http\Controllers\Cajera\OrderController::class, 'ticket'])->name('orders.ticket');

        // CLIENTES
        Route::get('clientes/buscar',  [CustomerController::class, 'lookup'])->name('customers.lookup');
        Route::get('clientes/listado', [CustomerController::class, 'list'])->name('customers.list');
    });
