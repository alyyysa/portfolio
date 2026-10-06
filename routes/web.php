<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/halo-dunia', function() {
    return view('halo_dunia'); 
});

Route::get('/halo/{nama}', function ($nama) { 
    return '<h1>Halo ' . $nama . '</h1>'; 
});


Route::get('/halo/{nama?}', function ($nama = 'Tanpa Nama') { 
    return '<h1>Halo ' . $nama . '</h1>'; 
});

Route::redirect('/lama', '/baru');

Route::get('/home', function() {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::prefix('portfolio')->group(function() {
    Route::get('/', fn() => view('portfolio.home'))->name('portfolio.home');
    Route::get('/about', fn() => view('portfolio.about'))->name('portfolio.about');
    Route::get('/projects', fn() => view('portfolio.projects'))->name('portfolio.projects');
});


Route::get('/halo-blade', function() {
    return view('halo', ['data' => 'Ini adalah Contoh data']);
});


Route::get('/cek-umur', function() {
    return view('kondisi', ['umur' => 19]);
});


Route::get('/looping', function() {
    return view('loop', [
        'projects' => ['Project A', 'Project B', 'Project C']
    ]);
});


Route::get('/', fn() => view('home'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/education', fn() => view('education'))->name('education');
Route::get('/projects', fn() => view('projects'))->name('projects');

Route::get('projects/trash', [ProjectController::class, 'trash'])->name('projects.trash');
Route::patch('projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
Route::delete('projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');

Route::resource('projects', ProjectController::class);

