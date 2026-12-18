<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\OrganizationUserController;
use App\Http\Controllers\IndividualUserController;

//Public Authentication APIs
Route::middleware('throttle:login')->post('/register', [AuthController::class, 'register'])
->name('auth.register');
Route::middleware('throttle:login')->post('/login', [AuthController::class, 'login'])
->name('auth.login');

// Protected authentication APIs
Route::middleware('auth:api')
    ->middleware('throttle:api')
    ->prefix('auth')
    ->group(function () {

        Route::get('/me', [AuthController::class, 'me'])
            ->name('auth.me');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('auth.logout');

    });

// Route::middleware(['auth:api', 'check.user.status'])->group(function(){
//     Route::get('/users', [UserController::class, 'index']);
//     Route::get('/users/{id}', [UserController::class, 'show']);
//     Route::post('/users', [UserController::class, 'store']);
//     Route::put('/users/{id}', [UserController::class, 'update']);
//     Route::patch('/users/{id}', [UserController::class, 'update']);
//     Route::delete('/users/{id}', [UserController::class, 'destroy']);

//     Route::post('/employees', [EmployeeController::class, 'store']);
// });

// Protected APIs
Route::middleware(['auth:api'])->middleware('throttle:api')->group(function () {

    // Organization APIs

    Route::prefix('organizations')->group(function () {

        Route::get('/', [OrganizationController::class, 'index']);

        Route::post('/', [OrganizationController::class, 'store']);

        Route::get('/{id}', [OrganizationController::class, 'show'])
            ->whereNumber('id');

        Route::put('/{id}', [OrganizationController::class, 'update'])
            ->whereNumber('id');

        Route::patch('/{id}', [OrganizationController::class, 'update'])
            ->whereNumber('id');

        Route::delete('/{id}', [OrganizationController::class, 'destroy'])
            ->whereNumber('id');
    });


    // Organization User APIs
    Route::prefix('organizations/{organizationId}/users')
        ->whereNumber('organizationId')
        ->group(function () {

            // List organization members
            Route::get('/', [
                OrganizationUserController::class,
                'index'
            ]);

            // Add an existing user
            Route::post('/', [
                OrganizationUserController::class,
                'storeExistingUser'
            ]);

            // Create a new user under an organization
            Route::post('/create', [
                OrganizationUserController::class,
                'storeNewUser'
            ]);

            // Remove a user from an organization
            Route::delete('/{userId}', [
                OrganizationUserController::class,
                'destroy'
            ])->whereNumber('userId');
        });

    // Individual Users
    Route::prefix('users')->group(function () {

        Route::get('/', [
            IndividualUserController::class,
            'index'
        ]);

        Route::post('/', [
            IndividualUserController::class,
            'store'
        ]);

        Route::get('/{id}', [
            IndividualUserController::class,
            'show'
        ])->whereNumber('id');

        Route::put('/{id}', [
            IndividualUserController::class,
            'update'
        ])->whereNumber('id');

        Route::patch('/{id}', [
            IndividualUserController::class,
            'update'
        ])->whereNumber('id');

        Route::delete('/{id}', [
            IndividualUserController::class,
            'destroy'
        ])->whereNumber('id');
    });


    // User Organization APIs
    Route::get('/users/{userId}/organizations', [
        OrganizationUserController::class,
        'userOrganizations'
    ])->whereNumber('userId');

});

Route::middleware('auth:api')->middleware('throttle:api')->group(function () {
    Route::get('/profile', function (Request $request) {
        return $request->user();
    });
});