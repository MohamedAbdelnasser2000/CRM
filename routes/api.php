<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;  
use App\Http\Controllers\Admin\CustomerServices\Courses\ProgramStageController; 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/  
use App\Http\Controllers\WebhookController;
// 👇 هذا مهم جدًا للتحقق من Meta
 
Route::get('/webhook', [WebhookController::class, 'verify']);
Route::post('/webhook', [WebhookController::class, 'handle']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
}); 



// بعد التعديل — مع prefix و name مخصّص
Route::prefix('admin/api')->name('admin.api.')->group(function () {
    Route::apiResource('program-stages', ProgramStageController::class)
        ->names([
            'index' => 'program-stages.index',
            'store' => 'program-stages.store',
            'show' => 'program-stages.show',
            'update' => 'program-stages.update',
            'destroy' => 'program-stages.destroy',
        ]);
});
