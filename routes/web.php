<?php

use App\Models\Project;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactAdminController;

Route::get('/', [PortfolioController::class, 'home'])->name('home');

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

#Route::get('/home', function() {
  #  return view('home');
#})->name('home');

#Route::get('/about', function () {
 #   return view('about');
#})->name('about');

Route::prefix('portfolio')->group(function() {
    Route::get('/', fn() => view('portfolio.home'))->name('portfolio.home');
    Route::get('/about', fn() => view('portfolio.about'))->name('portfolio.about');

    Route::get('/projects', [PortfolioController::class, 'projects'])->name('portfolio.projects');
    Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])->name('portfolio.projects.show');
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


Route::get('/about', fn() => view('about'))->name('about');
Route::get('/education', [PortfolioController::class, 'education'])->name('education');
Route::get('/experience', [PortfolioController::class, 'experience'])->name('experience');
Route::get('/projects', fn() => view('projects'))->name('projects');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('projects/trash', [ProjectController::class, 'trash'])->name('projects.trash');
    Route::patch('projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::delete('projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');

    Route::prefix('project')->name('project.')->middleware('auth')->group(function () {
        
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('clear-cache', [DashboardController::class, 'clearCache'])->name('clear-cache');

        Route::get('contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');

    });

Route::post('projects/{project}/gallery', [ProjectGalleryController::class, 'store'])
        ->name('projects.gallery.store');
    
Route::put('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'update'])
        ->name('projects.gallery.update');

Route::delete('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])
        ->name('projects.gallery.destroy');

Route::resource('projects', ProjectController::class);

});

Route::get('/dashboard', function () {
    return redirect()->route('projects.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/profile-saya', function () {
    return view('profile-saya');
})->middleware('auth')->name('profile.saya');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

require __DIR__.'/auth.php';

