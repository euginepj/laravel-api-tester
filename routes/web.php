<?php

use Illuminate\Support\Facades\Route;
use Euginepj\ApiTester\Http\Controllers\ApiTesterController;

Route::group([
    'prefix' => config('api-tester.route_prefix', 'test-mobile'),
    'middleware' => config('api-tester.middleware', ['web']),
], function () {
    Route::get('/', [ApiTesterController::class, 'index'])->name('mobile-tester.index');
    Route::post('/request', [ApiTesterController::class, 'store'])->name('mobile-tester.store');
    Route::post('/run-direct', [ApiTesterController::class, 'runDirect'])->name('mobile-tester.run-direct');
    Route::post('/request/{index}/run', [ApiTesterController::class, 'run'])->name('mobile-tester.run');
    Route::delete('/request/{index}', [ApiTesterController::class, 'destroy'])->name('mobile-tester.destroy');
    Route::post('/requests/clear', [ApiTesterController::class, 'clearAll'])->name('mobile-tester.clear-all');
    Route::post('/response/clear', [ApiTesterController::class, 'clearResponse'])->name('mobile-tester.clear-response');
});
