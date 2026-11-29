<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AnalyticsController;


Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/actions', [ActionController::class, 'index'])
    ->name('actions.index');

Route::get('/actions/create', [ActionController::class, 'create'])
    ->name('actions.create');

Route::post('/actions', [ActionController::class, 'store'])
    ->name('actions.store');

Route::get('/actions/{action}/edit', [ActionController::class, 'edit'])
    ->name('actions.edit');

Route::put('/actions/{action}', [ActionController::class, 'update'])
    ->name('actions.update');

Route::patch('/actions/{action}/archive', [ActionController::class, 'archive'])
    ->name('actions.archive');

   /****** Категории *******/
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');

Route::put('/categories/{category}', [CategoryController::class, 'update'])
    ->name('categories.update');

Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');
/****** /Категории *******/

/******  События  *******/
Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');

Route::get('/events/create', [EventController::class, 'create'])
    ->name('events.create');

Route::post('/events', [EventController::class, 'store'])
    ->name('events.store');

Route::get('/events/{event}/edit', [EventController::class, 'edit'])
    ->name('events.edit');

Route::put('/events/{event}', [EventController::class, 'update'])
    ->name('events.update');

Route::delete('/events/{event}', [EventController::class, 'destroy'])
    ->name('events.destroy');
/******  /События  *******/

/****** Аналитика *******/
Route::get('/analytics', [AnalyticsController::class, 'index'])
    ->name('analytics.index');
/****** /Аналитика *******/