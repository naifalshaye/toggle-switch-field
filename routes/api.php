<?php

use Illuminate\Support\Facades\Route;
use Naif\ToggleSwitchField\Http\Controllers\ToggleController;

/*
|--------------------------------------------------------------------------
| Field API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the FieldServiceProvider inside the "nova:api"
| middleware group (authenticated Nova users who pass the viewNova gate).
| The controller additionally checks the resource policy and the field.
|
*/

Route::post('update-toggle', [ToggleController::class, 'update']);
