<?php

use App\Http\Controllers\AdminAppelloController;
use App\Http\Controllers\AdminAssociazioneController;
use App\Http\Controllers\AdminAulaController;
use App\Http\Controllers\AdminCorsoController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminDocenteController;
use App\Http\Controllers\AdminInsegnamentoController;
use App\Http\Controllers\AdminImportController;
use App\Http\Controllers\AdminSessioneController;
use App\Http\Controllers\AppelloConflictController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\DocenteAppelloController;
use App\Http\Controllers\DocenteDashboardController;
use App\Http\Controllers\DocenteInsegnamentoController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.attempt');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', HomeController::class)
    ->middleware('auth')
    ->name('home');

Route::post(
    '/appelli/verifica-conflitti',
    AppelloConflictController::class
)
    ->middleware(['auth', 'role:admin,docente'])
    ->name('appelli.conflitti');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)
            ->name('dashboard');

        Route::get(
            '/docenti',
            [AdminDocenteController::class, 'index']
        )->name('docenti.index');
        Route::post(
            '/docenti',
            [AdminDocenteController::class, 'store']
        )->name('docenti.store');
        Route::put(
            '/docenti/{id}',
            [AdminDocenteController::class, 'update']
        )->whereNumber('id')->name('docenti.update');
        Route::patch(
            '/docenti/{id}/stato',
            [AdminDocenteController::class, 'toggle']
        )->whereNumber('id')->name('docenti.toggle');

        Route::get(
            '/corsi',
            [AdminCorsoController::class, 'index']
        )->name('corsi.index');
        Route::post(
            '/corsi',
            [AdminCorsoController::class, 'store']
        )->name('corsi.store');
        Route::put(
            '/corsi/{id}',
            [AdminCorsoController::class, 'update']
        )->whereNumber('id')->name('corsi.update');
        Route::patch(
            '/corsi/{id}/stato',
            [AdminCorsoController::class, 'toggle']
        )->whereNumber('id')->name('corsi.toggle');

        Route::get(
            '/insegnamenti',
            [AdminInsegnamentoController::class, 'index']
        )->name('insegnamenti.index');
        Route::post(
            '/insegnamenti',
            [AdminInsegnamentoController::class, 'store']
        )->name('insegnamenti.store');
        Route::put(
            '/insegnamenti/{id}',
            [AdminInsegnamentoController::class, 'update']
        )->whereNumber('id')->name('insegnamenti.update');
        Route::patch(
            '/insegnamenti/{id}/stato',
            [AdminInsegnamentoController::class, 'toggle']
        )->whereNumber('id')->name('insegnamenti.toggle');

        Route::get(
            '/associazioni',
            [AdminAssociazioneController::class, 'index']
        )->name('associazioni.index');
        Route::post(
            '/associazioni',
            [AdminAssociazioneController::class, 'store']
        )->name('associazioni.store');
        Route::delete(
            '/associazioni/{id}',
            [AdminAssociazioneController::class, 'destroy']
        )->whereNumber('id')->name('associazioni.destroy');

        Route::get(
            '/importazione',
            [AdminImportController::class, 'index']
        )->name('importazione.index');

        Route::post(
            '/importazione',
            [AdminImportController::class, 'import']
        )->name('importazione.import');

        Route::get(
            '/importazione/modello',
            [AdminImportController::class, 'template']
        )->name('importazione.modello');

        Route::get(
            '/aule',
            [AdminAulaController::class, 'index']
        )->name('aule.index');
        Route::post(
            '/aule',
            [AdminAulaController::class, 'store']
        )->name('aule.store');
        Route::put(
            '/aule/{id}',
            [AdminAulaController::class, 'update']
        )->whereNumber('id')->name('aule.update');
        Route::patch(
            '/aule/{id}/stato',
            [AdminAulaController::class, 'toggle']
        )->whereNumber('id')->name('aule.toggle');

        Route::get(
            '/sessioni',
            [AdminSessioneController::class, 'index']
        )->name('sessioni.index');
        Route::post(
            '/sessioni',
            [AdminSessioneController::class, 'store']
        )->name('sessioni.store');
        Route::put(
            '/sessioni/{id}',
            [AdminSessioneController::class, 'update']
        )->whereNumber('id')->name('sessioni.update');
        Route::patch(
            '/sessioni/{id}/stato',
            [AdminSessioneController::class, 'changeStatus']
        )->whereNumber('id')->name('sessioni.status');

        Route::get(
            '/appelli',
            [AdminAppelloController::class, 'index']
        )->name('appelli.index');
        Route::post(
            '/appelli',
            [AdminAppelloController::class, 'store']
        )->name('appelli.store');
        Route::put(
            '/appelli/{id}',
            [AdminAppelloController::class, 'update']
        )->whereNumber('id')->name('appelli.update');
        Route::delete(
            '/appelli/{id}',
            [AdminAppelloController::class, 'destroy']
        )->whereNumber('id')->name('appelli.destroy');

        Route::get(
            '/calendario',
            [CalendarioController::class, 'adminIndex']
        )->name('calendario.index');

        Route::get(
            '/calendario/dati',
            [CalendarioController::class, 'adminData']
        )->name('calendario.data');
    });

Route::middleware(['auth', 'role:docente'])
    ->prefix('docente')
    ->name('docente.')
    ->group(function (): void {
        Route::get('/dashboard', DocenteDashboardController::class)
            ->name('dashboard');

        Route::get(
            '/insegnamenti',
            [DocenteInsegnamentoController::class, 'index']
        )->name('insegnamenti.index');

        Route::get(
            '/appelli',
            [DocenteAppelloController::class, 'index']
        )->name('appelli.index');
        Route::post(
            '/appelli',
            [DocenteAppelloController::class, 'store']
        )->name('appelli.store');
        Route::put(
            '/appelli/{id}',
            [DocenteAppelloController::class, 'update']
        )->whereNumber('id')->name('appelli.update');
        Route::delete(
            '/appelli/{id}',
            [DocenteAppelloController::class, 'destroy']
        )->whereNumber('id')->name('appelli.destroy');

        Route::get(
            '/calendario',
            [CalendarioController::class, 'docenteIndex']
        )->name('calendario.index');

        Route::get(
            '/calendario/dati',
            [CalendarioController::class, 'docenteData']
        )->name('calendario.data');
    });
