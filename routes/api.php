<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShipperController;
use App\Http\Resources\AuthResource;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('user', function () {
    return new AuthResource(Auth::user());
})->middleware('auth:sanctum');

Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('countries', function () {
    return sendResponse("Countries", Country::all());
});

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('permissions')->controller(PermissionController::class)->group(function () {
        Route::get('', 'index')->middleware("authorize:Permission access");
        Route::post('store', 'store')->middleware("authorize:Permission create");
        Route::post('update', 'update')->middleware("authorize:Permission update");
        Route::post('delete', 'delete')->middleware("authorize:Permission delete");
        Route::get('all', 'all')->middleware("authorize:Permission access");
    });

    Route::prefix('roles')->controller(RoleController::class)->group(function () {
        Route::get('', 'index')->middleware("authorize:Role access");
        Route::post('store', 'store')->middleware("authorize:Role create");
        Route::post('edit/{id}', 'edit')->middleware("authorize:Role update");
        Route::post('update', 'update')->middleware("authorize:Role update");
        Route::post('delete', 'delete')->middleware("authorize:Role delete");
        Route::get('all', 'all');
    });

    Route::prefix('shippers')->controller(ShipperController::class)->group(function () {
        Route::get('', 'index')->middleware("authorize:Shipper access");
        Route::post('store', 'store')->middleware("authorize:Shipper create");
        Route::post('edit/{id}', 'edit')->middleware("authorize:Shipper update");
        Route::post('update', 'update')->middleware("authorize:Shipper update");
        Route::post('delete', 'delete')->middleware("authorize:Shipper delete");
        Route::get('all', 'all');
    });

    Route::prefix('room_types')->controller(RoomTypeController::class)->group(function () {
        Route::get('', 'index')->middleware("authorize:RoomType access");
        Route::post('store', 'store')->middleware("authorize:RoomType create");
        Route::post('update', 'update')->middleware("authorize:RoomType update");
        Route::post('delete', 'delete')->middleware("authorize:RoomType delete");
        Route::get('all', 'all');
    });


    Route::prefix('settings')->controller(SettingController::class)->group(function () {
        Route::post('update', 'update');
        Route::post('update_password', 'update_password');
    });
});
