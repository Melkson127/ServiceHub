<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Companys\CompanyController;
use App\Http\Controllers\Projects\ProjectController;
use App\Http\Controllers\Tickets\TicketController;


Route::redirect('/', '/login')->name('home');



Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('company', [CompanyController::class, 'index'])->name('company.index');
    Route::post('company', [CompanyController::class, 'store'])->name('company.store');
    Route::get('company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::put('company', [CompanyController::class, 'update'])->name('company.update');
    Route::delete('company', [CompanyController::class, 'destroy'])->name('company.destroy');

    Route::get('project', [ProjectController::class, 'index'])->name('project.index');
    Route::post('project', [ProjectController::class, 'store'])->name('project.store');
    Route::get('project/create', [ProjectController::class, 'create'])->name('project.create');
    Route::put('project', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('project', [ProjectController::class, 'destroy'])->name('project.destroy');

    Route::get('ticket', [TicketController::class, 'index'])->name('ticket.index');
    Route::post('ticket', [TicketController::class, 'store'])->name('ticket.store');
    Route::get('ticket/create', [TicketController::class, 'create'])->name('ticket.create');
    Route::put('ticket', [TicketController::class, 'update'])->name('ticket.update');
    Route::delete('ticket', [TicketController::class, 'destroy'])->name('ticket.destroy');
});

require __DIR__ . '/settings.php';
