<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

//แสดงหน้าแรก
Route::get('/',[ProductController::class, 'index'])->name('products.index');

//แสดงหน้าฟอร์มเพิ่มสินค้า
Route::get('/products/create',[ProductController::class,'create'])->name('products.create');

//สั่งให้สร้างข้อมูลสินค้าใหม่ในฐานข้อมูล
Route::post('/products',[ProductController::class, 'store'])
//รับข้อมูลผ่านเร้า โปรสโต
    ->name('products.store');


    //สั่งเปิดหน้าฟอร์มแก้ไข   {รับidมาแก้ไข}                                     ตั้งชื่อเร้าเพื่อเรียกใช้เส้นทางนี้
Route::get('/product/{products}/edit',[ProductController::class, 'edit']) ->name('products.edit');

    //สั่งให้แก้ไขข้อมูลสินค้าในฐานข้อมูล
Route::put('/products/{products}/update',[ProductController::class, 'update'])
    ->name('products.update');

    //สั่งให้ลบข้อมูลสินค้าในฐานข้อมูล   กำหนดเร้าสำหรับลบ
Route::delete('/products/{products}/delete',[ProductController::class, 'delete'])
    ->name('products.delete');
