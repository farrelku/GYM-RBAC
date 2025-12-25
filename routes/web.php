<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PembayaranController1;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AhliGiziController;
use App\Http\Controllers\BookingKelasController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PersonalTrainingController;
use App\Http\Controllers\PromoDanDiskonController;
use App\Http\Controllers\PromoYangDigunakanController;
use App\Http\Controllers\RencanaDietController;
use App\Http\Controllers\InstrukturController;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin', function() {
   return view('admin.admin');
});
 
Route::resource('/admin/anggota', AnggotaController::class);

Route::resource('/admin/pembayaranonpag', PembayaranController1::class);

Route::resource('/admin/pembayaran', PembayaranController::class);

Route::resource('/admin/ahligizi', AhliGiziController::class);

Route::get('/admin/bookingkelas', [BookingKelasController::class, 'index'])
    ->name('bookingkelas.index');

Route::resource('/admin/instruktur', InstrukturController::class);

Route::resource('/admin/kelas', KelasController::class);

Route::resource('/admin/personaltraining', PersonalTrainingController::class );

Route::get('/admin/promodandiskon', [PromoDanDiskonController::class, 'index'])
    ->name('promodandiskon.index');

Route::resource('/admin/promoyangdigunakan', PromoYangDigunakanController::class);

Route::resource('/admin/rencanadiet', RencanaDietController::class);

// HAK IZIN ADMIN

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('admin.admin');
    })->name('admin.admin');

    Route::resource('anggota', AnggotaController::class);
    Route::resource('pembayaranonpag', PembayaranController1::class);
    Route::resource('pembayaran', PembayaranController::class);
    Route::resource('ahligizi', AhliGiziController::class);
    Route::resource('bookingkelas', BookingKelasController::class);
    Route::resource('instruktur', InstrukturController::class);
    Route::resource('kelas', KelasController::class);

    Route::resource('personaltraining', PersonalTrainingController::class);
    
    Route::resource('promodandiskon', PromoDanDiskonController::class);
     Route::resource('rencanadiet', RencanaDietController::class);
  

});

Route::resource('/staff/anggota', AnggotaController::class);
Route::resource('/staff/pembayaran', PembayaranController::class);
Route::resource('/staff/promodandiskon', PromoDanDiskonController::class);
Route::resource('/staff/bookingkelas', BookingKelas::class);

Route::middleware(['auth', 'role:staff'])->prefix('staff')->group(function () {

    Route::get('/', function () {
        return view('staff.staff');
    })->name('staff.staff');

    Route::resource('anggota', AnggotaController::class);
   
    Route::resource('pembayaran', PembayaranController::class);
 
    Route::resource('bookingkelas', BookingKelasController::class);
  
  

   
    
    Route::resource('promodandiskon', PromoDanDiskonController::class);
    
  

});


Route::resource('/member/kelas', KelasController::class);
Route::resource('/member/bookingkelas', BookingKelasContorller::class);
Route::resource('/member/rencanadiet', BookingKelasController::class);

Route::middleware(['auth', 'role:member'])->prefix('member')->group(function () {

    Route::get('/', function () {
        return view('member.member');
    })->name('member');

    Route::resource('anggota', AnggotaController::class);
   
    Route::resource('pembayaran', PembayaranController::class);
 
    Route::resource('bookingkelas', BookingKelasController::class);
  
  

   
    
    Route::resource('promodandiskon', PromoDanDiskonController::class);
    
  

});