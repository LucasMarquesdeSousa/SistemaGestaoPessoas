<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeopleController;

Route::get('/people', [PeopleController::class, 'getAllPeoples']);
Route::post('/people', [PeopleController::class, 'postPeoples']);
Route::put('/people', [PeopleController::class, 'putPeoples']);
Route::delete('/people/{id}', [PeopleController::class, 'deletePeoples']);
