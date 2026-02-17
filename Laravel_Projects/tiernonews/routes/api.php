<?php
use App\Http\Controllers\JournalistApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//endpoint para busquedas de prueba de Journalists:
Route::get('/journalist/search',[JournalistApiController::class, "search"]);

Route::get("/journalist/{id}", [JournalistApiController::class, "show"]);
Route::post("/journalist", [JournalistApiController::class, "store"]);
Route::put("/journalist/{id}", [JournalistApiController::class, "update"]);
Route::delete("/journalist/{id}", [JournalistApiController::class, "destroy"]);

Route::delete('delete', [ArticleApiController::class, 'deleteByReeaders']);