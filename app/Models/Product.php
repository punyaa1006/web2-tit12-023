<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//เก็บข้อมูลสินค้าใหม่
class Product extends Model
{
    //กำหนดช่องข้อมูลที่อนุญาตให้บันทึก
    protected $fillable = [
        'name',
        'price',
        'desc',
        'image'
    ];

    //ปิดการบันทึกวันที่,เวลาอัตโนมัติ
    public $timestamps = false;
}
