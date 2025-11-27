<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', [AuthController::class, 'register']);

Route::get('/dashboard', [UserController::class, 'dashboard']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/history', function () {
    return view('history');
});

Route::get('/setting', function () {
    return view('setting');
});

Route::get('/users/edit', function (Request $request) {
    $id = $request->query('id');
    $users = User::where('id', $id)->first();
    return view('edit', ['id' => $id, 'users' => $users]);
});

Route::get('/users/delete', function (Request $request) {
    $id = $request->query('id');
    return view('delete', ['id' => $id]);
});

Route::put('/update/{id}', [UserController::class, 'update']);

Route::delete('/delete/{id}', [UserController::class, 'delete']);
