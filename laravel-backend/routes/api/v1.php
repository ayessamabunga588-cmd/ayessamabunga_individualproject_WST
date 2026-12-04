Route::prefix('v1/auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth:api');
});