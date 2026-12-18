<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        //ดึงข้อมูลทั้งหมดจากฐานข้อมูล
        $products = Product::all();

        return view('products.index',compact('products'));
    }

    public function create(){
        //ส่งข้อมูลไปหน้าฟอร์มเพิ่มสินค้า (วิว)
        return view('products.create');
    }
//รับข้อมูลจากฟอร์ม
    public function store(Request $request){
        Product::create([
            'name'=> $request->name,
             'price'=> $request->price,
              'desc'=> $request->desc,
               'image'=> $request->image,
        ]);
//บันทึกเสร็จ ระบบจะกลับไปหน้าแสดงรายการสินค้า และเห็นสินค้าที่เพิ่มใหม่
        return redirect()->route('products.index');
    }

    public function edit(Product $products){
        return view('products.edit',compact('products'));
    }

    public function update(Request $request, Product $products){
        $products->update([
            'name'=> $request->name,
             'price'=> $request->price,
              'desc'=> $request->desc,
               'image'=> $request->image,
        ]);

        return redirect()->route('products.index');
    }

    public function delete(Product $products){
        $products->delete();

        return redirect()->route('products.index');
    }
}
