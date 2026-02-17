<?php

use App\Http\Controllers\JournalistController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get("/journalist", [JournalistController::class, "index"])->name('journalist');
//http://127.0.0.1:8000/name/marcos

Route::get("/name/{name}", [JournalistController::class, "sayName"]);

// Al darle un nombre a la ruta, luego la puedo utilizar para referenciarla desde el resto de mi proyecto
Route::get("/journalist/create", [JournalistController::class, "create"])->name('journalist.create');

Route::post("/journalist", [JournalistController::class, "store"])->name('journalist.store');

Route::get("/journalist/{id}", [JournalistController::class, "show"]);
Route::get("/journalist/{id}/edit", [JournalistController::class, "edit"])->name('journalist.edit');
Route::put("/journalist/{id}", [JournalistController::class, "update"])->name('journalist.update');
Route::delete("/journalist/{id}", [JournalistController::class, "destroy"])->name('journalist.destroy');

Route::resource("/article", ArticleController::class);


