<?php
use App\Http\Controllers\Api\{LicenseController, UpdateController};
use Illuminate\Support\Facades\Route;
Route::post('/license/verify', [LicenseController::class,'verify'])->middleware('throttle:60,1');
Route::get('/updates/check', [UpdateController::class,'check'])->middleware('throttle:60,1');
Route::get('/health', fn () => response()->json(['ok'=>true,'version'=>config('shayanpos.version')]));
