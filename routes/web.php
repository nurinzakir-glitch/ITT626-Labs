<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Models\User;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\DayController;
use App\Http\Controllers\LecturerGroupController;
use App\Http\Controllers\TimetableController;

/*
|--------------------------------------------------------------------------
| LOGIN PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('login');
})->name('login');

/*
|--------------------------------------------------------------------------
| LOGIN PROCESS
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    return back()
        ->with('error', 'Invalid login')
        ->withInput();
})->name('login.process');

/*
|--------------------------------------------------------------------------
| REGISTER PAGE
|--------------------------------------------------------------------------
*/

Route::get('/register', function () {
    return view('register');
})->name('register');

/*
|--------------------------------------------------------------------------
| REGISTER PROCESS
|--------------------------------------------------------------------------
*/

Route::post('/register', function (Request $request) {

    $validated = $request->validate([
        'name'         => ['required', 'string', 'max:255'],
        'email'        => ['required', 'email', 'max:255', 'unique:users,email'],
        'phone_number' => ['nullable', 'string', 'max:20'],
        'address'      => ['nullable', 'string'],
        'password'     => ['required', 'confirmed', 'min:6'],
    ]);

    $user = User::create([
        'name'         => $validated['name'],
        'email'        => $validated['email'],
        'phone_number' => $validated['phone_number'] ?? null,
        'address'      => $validated['address'] ?? null,
        'password'     => Hash::make($validated['password']),
    ]);

    Auth::login($user);

    return redirect()->route('dashboard');
})->name('register.process');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('home');
    })->name('dashboard');

    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::resource('students', StudentController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('halls', HallController::class);
    Route::resource('days', DayController::class);
    Route::resource('groups', LecturerGroupController::class);
    Route::resource('timetables', TimetableController::class);
});