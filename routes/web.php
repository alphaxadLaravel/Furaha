<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\ContributionsController;
use App\Http\Controllers\FurahaEventsController;
use App\Http\Controllers\UzuniEventsController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ActivityLogsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/members', [MembersController::class, 'index'])->name('members.index');
Route::get('/members/create', [MembersController::class, 'create'])->name('members.create');
Route::post('/members', [MembersController::class, 'store'])->name('members.store');
Route::get('/members/{id}/edit', [MembersController::class, 'edit'])->name('members.edit');
Route::put('/members/{id}', [MembersController::class, 'update'])->name('members.update');
Route::get('/members/{id}', [MembersController::class, 'show'])->name('members.show');

Route::get('/contributions', [ContributionsController::class, 'index'])->name('contributions.index');
Route::get('/contributions/create', [ContributionsController::class, 'create'])->name('contributions.create');
Route::get('/contributions/bulk', [ContributionsController::class, 'bulk'])->name('contributions.bulk');

Route::get('/furaha-events', [FurahaEventsController::class, 'index'])->name('furaha-events.index');
Route::get('/furaha-events/create', [FurahaEventsController::class, 'create'])->name('furaha-events.create');

Route::get('/uzuni-events', [UzuniEventsController::class, 'index'])->name('uzuni-events.index');
Route::get('/uzuni-events/create', [UzuniEventsController::class, 'create'])->name('uzuni-events.create');

Route::get('/payments', [PaymentsController::class, 'index'])->name('payments.index');
Route::get('/payments/create', [PaymentsController::class, 'create'])->name('payments.create');

Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

Route::get('/users', [UsersController::class, 'index'])->name('users.index');
Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');

Route::redirect('/settings', '/settings/categories');
Route::get('/settings/categories', [SettingsController::class, 'categories'])->name('settings.categories');

Route::get('/activity-logs', [ActivityLogsController::class, 'index'])->name('activity-logs.index');
