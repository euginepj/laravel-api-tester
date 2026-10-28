<?php

use Illuminate\Support\Facades\Route;
use Euginepj\ApiTester\Http\Controllers\ApiTesterController;

Route::group([
    'prefix' => config('api-tester.route_prefix', 'api-tester'),
    'middleware' => config('api-tester.middleware', ['web']),
], function () {
    Route::get('/', [ApiTesterController::class, 'index'])->name('api-tester.index');
    Route::post('/request', [ApiTesterController::class, 'store'])->name('api-tester.store');
    Route::post('/run-direct', [ApiTesterController::class, 'runDirect'])->name('api-tester.run-direct');
    Route::post('/request/{index}/run', [ApiTesterController::class, 'run'])->name('api-tester.run');
    Route::delete('/request/{index}', [ApiTesterController::class, 'destroy'])->name('api-tester.destroy');
    Route::post('/requests/clear', [ApiTesterController::class, 'clearAll'])->name('api-tester.clear-all');
    Route::post('/response/clear', [ApiTesterController::class, 'clearResponse'])->name('api-tester.clear-response');
});
