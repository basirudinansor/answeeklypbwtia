<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Basirudin Ansor",
        "nim" => "A12312345678",
        "prodi" => "Teknologi Informasi",
        "gambar" => "ans.jpeg",
    ]);
});


Route::get('/berita', [BeritaController::class, 'tampilberita']);
Route::get('berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);

Route::get('/contact', function () {
    return view('contact');
});
/// retrive
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');
/// create
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');
Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');
/// update
Route::get('/tampildata/{id}', [MahasiswaController::class, 'getMahasiswa'])->name('tampildata');
Route::post('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])->name('editmahasiswa');
/// delete
Route::get('/deletedata/{id}', [MahasiswaController::class, 'deletedata'])->name('deletedata');
