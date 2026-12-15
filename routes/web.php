<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;

//ส่วนที่กำหนดเส้นทาง
Route::get('/', [CardController::class, 'index'])->name('card.index');

Route::get('/hello',function() {
    return "Hello,Punyaphon!!" ;
});

//รับค่า3ค่า รับ,ส่ง,อวยพร
Route::get('/card/{to}/{from}/{wish}',[CardController::class,'show'])->name('card.show');
