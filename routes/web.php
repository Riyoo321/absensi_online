<?php

use App\Http\Controllers\AbsenController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\PresenceDetailController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

// admin
Route::group(['middleware'=>'auth'],function(){
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route:: resource('presence',PresenceController::class);
    Route:: delete('presence/delete/{id}',[PresenceDetailController::class,'destroy'])->name('presence-detail.destroy'); 
    Route:: get ('presence-detail/export-pdf/{id}',[PresenceDetailController::class,'exportPdf'])->name('presence-detail.export-pdf');
    
});


// public
Route::get('absen/{slug}',[AbsenController::class, 'index'])->name('absen.index');
Route::post('absen/slug/{id}',[AbsenController::class, 'save'])->name('absen.save');
FacadesAuth::routes();

