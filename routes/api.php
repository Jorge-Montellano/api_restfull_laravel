<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MascotaController;

Route::apiResource('/mascotas', MascotaController::class);
