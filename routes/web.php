<?php

use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function () {

    // Daftar
    // Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Utama
    Route::get('/admin',                                        \Dashboard\Dashboard::class);
    Route::get('/admin/aboutus/tentangkami',                    \Aboutus\Tentangkami::class);
    Route::get('/admin/header/{type}',                          \Header\Header::class);
    Route::get('/admin/aboutus/profilekepengurusan/{type}',     \Aboutus\Profilekepengurusan::class);
    Route::get('/admin/infoterbaru/kategoriberita',             \Infoterbaru\Kategoriberita::class);
    Route::get('/admin/infoterbaru/berita/{type}',              \Infoterbaru\Berita::class);
    Route::get('/admin/karir/lowongankerja/{type}',             \Karir\Lowongankerja::class);
    Route::get('/admin/karir/jumlahlulusan',                    \Karir\Jumlahlulusan::class);
    Route::get('/admin/galeri/galeri/{type}',                   \Galeri\Galeri::class);
    Route::get('/admin/galeri/kategorigaleri',                  \Galeri\Kategorigaleri::class);
    Route::get('/admin/alumni/dataalumni',                      \Alumni\Dataalumni::class);
    Route::get('/admin/alumni/formalumni',                      \Alumni\Formalumni::class);
    Route::get('/admin/kontak/hubin',                           \Kontak\Hubin::class);
    Route::get('/admin/question',                               \Question\Question::class);
    Route::get('/admin/event',                                  \Event\Event::class);
    Route::get('/admin/configuration',                          \Configuration\Configuration::class);
    Route::get('/admin/siswa/formalumni',                       \Siswa\FormAlumni::class);
});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/',                                             \Main\Index::class);
    Route::get('/aboutus/tentangkami',                          \Aboutus\Aboutus::class);
    Route::get('/aboutus/profilekepengurusan',                  \Aboutus\ProfileKepengurusan::class);
    Route::get('/infoterbaru/{type}',                           \Berita\Berita::class);
    Route::get('/infoterbaru/{slug}/{judul}',                   \Berita\Baca::class);
    Route::get('/galeri',                                       \Galeri\Galeri::class);
    Route::get('/karir/lowongankerja',                          \Karir\LowonganKerja::class);
    Route::get('/karir/jumlahlulusan',                          \Karir\JumlahLulusan::class);
    Route::get('/galeri',                                       \Galeri\Galeri::class);
    Route::get('/alumni/dataalumni',                            \Alumni\DataAlumni::class);
    Route::get('/alumni/statistikalumni',                       \Alumni\StatistikDataAlumni::class);
    Route::get('/alumni/formalumni',                            \Alumni\FormAlumni::class);
    Route::get('/kontak/hubin',                                 \Kontak\Hubin::class);
    Route::get('/kontak/formalumni',                            \Kontak\FormAlumni::class);

});

