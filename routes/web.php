<?php

use App\Models\Home;
use App\Models\About;
use App\Models\Instructor;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\GoogleAuthController;

Route::get('/', function () {
    $homes = Home::orderBy('id', 'DESC')->limit(2)->get();
    return view('compro.index', compact('homes'));
})->name('home.index');

Route::get('about', function () {
    $about = About::orderBy('id', 'DESC')->first();
    $instructor = Instructor::orderBy('id', 'DESC')->limit(4)->get();
    return view('compro.about', compact('about', 'instructor'));
})->name('about.index');

Route::get('courses', function () {
    return view('compro.courses');
})->name('courses.index');

Route::get('testimonial', function () {
    return view('compro.testimonial');
})->name('testimonial.index');

Route::get('team', function () {
    return view('compro.team');
})->name('team.index');

Route::get('404', function () {
    return view('compro.404');
})->name('404.index');

Route::get('contact', function () {
    return view('compro.contact');
})->name('contact.index');

Route::get('login', function () {
    return view('admin.login');
})->name('login.index');

Route::get('dashboard', function () {
    return view('admin.app');
});

Route::get('homeadmin', [App\Http\Controllers\HomeController::class, 'index'])->name('homeadmin.index');

Route::get('homeadmin/create', [App\Http\Controllers\HomeController::class, 'create'])->name('homeadmin.create');

Route::post('homeadmin/store', [App\Http\Controllers\HomeController::class, 'store'])->name('homeadmin.store');

Route::get('homeadmin/edit/{id}', [App\Http\Controllers\HomeController::class, 'edit'])->name('homeadmin.edit');

Route::put('homeadmin/update/{id}', [App\Http\Controllers\HomeController::class, 'update'])->name('homeadmin.update');

Route::delete('homeadmin/destroy/{id}', [App\Http\Controllers\HomeController::class, 'destroy'])->name('homeadmin.destroy');

Route::resource('aboutadmin', App\Http\Controllers\AboutController::class);

Route::post('aboutadmin/store', [App\Http\Controllers\AboutController::class, 'store'])->name('aboutadmin.store');

Route::put('aboutadmin/edit/{id}', [App\Http\Controllers\AboutController::class, 'edit'])->name('aboutadmin.edit');

Route::put('aboutadmin/update/{id}', [App\Http\Controllers\AboutController::class, 'update'])->name('aboutadmin.update');

Route::delete('aboutadmin/destroy/{id}', [App\Http\Controllers\AboutController::class, 'destroy'])->name('aboutadmin.destroy');

Route::resource('instructoradmin', App\Http\Controllers\InstructorController::class);

Route::post('instructoradmin/store', [App\Http\Controllers\InstructorController::class, 'store'])->name('instructoradmin.store');

Route::put('instructoradmin/edit/{id}', [App\Http\Controllers\InstructorController::class, 'edit'])->name('instructoradmin.edit');

Route::put('instructoradmin/update/{id}', [App\Http\Controllers\InstructorController::class, 'update'])->name('instructoradmin.update');

Route::delete('instructoradmin/destroy/{id}', [App\Http\Controllers\InstructorController::class, 'destroy'])->name('instructoradmin.destroy');

//contact start
Route::post('contact/store', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

Route::get('contactadmin/index', [App\Http\Controllers\ContactController::class, 'index'])->name('contactadmin.index');

Route::post('contactadmin/reply/{id}', [App\Http\Controllers\ContactController::class, 'reply'])->name('contactadmin.reply');

Route::delete('contactadmin/{id}', [App\Http\Controllers\ContactController::class, 'destroy'])->name('contactadmin.destroy');
//contact end

Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('google-auth');

Route::get('auth/google/call-back', [GoogleAuthController::class, 'callbackGoogle']);

Route::get('/logout', [GoogleAuthController::class, 'logout'])->name('logout');
