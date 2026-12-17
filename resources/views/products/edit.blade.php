@extends('layout.app')

@section('title','แก้ไขสินค้า')

@section('content')

<style>
    .pony-edit-bg {
        padding: 40px 15px;
        border-radius: 30px;
        background: linear-gradient(135deg, #ffe0f0, #e8dcff, #d9f5ff);
        position: relative;
    }

    .pony-edit-card {
        max-width: 560px;
        margin: auto;
        padding: 35px;
        background: rgba(255,255,255,.94);
        border: 4px solid white;
        outline: 3px dashed #efa9d8;
        border-radius: 35px;
        box-shadow: 0 12px 35px rgba(183,119,201,.25);
    }

    .pony-edit-title {
        text-align: center;
        color: #d46ab5;
        font-size: 30px;
        font-weight: bold;
        text-shadow: 2px 3px 0 #ffe0f2;
    }

    .pony-edit-subtitle {
        text-align: center;
        color: #ad8acb;
        margin-bottom: 28px;
    }

    .pony-edit-label {
        display: block;
        color: #bb69a9;
        font-weight: bold;
        margin: 17px 0 8px;
    }

    .pony-edit-card input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #f3c4e8;
        border-radius: 18px;
        background: #fff9fe;
        color: #936a9e;
        outline: none;
        box-sizing: border-box;
        transition: .3s;
    }

    .pony-edit-card input:focus {
        border-color: #c58ce8;
        background: white;
        box-shadow: 0 0 0 4px #f6e3ff;
        transform: scale(1.02);
    }

    .pony-edit-card button {
        width: 100%;
        margin-top: 28px;
        padding: 15px;
        border: 3px solid white;
        border-radius: 25px;
        background: linear-gradient(90deg, #ff9ed2, #c49aff, #89d9ff);
        color: white;
        font-size: 19px;
        font-weight: bold;
        cursor: pointer;
        transition: .3s;
        box-shadow: 0 6px 0 #d9a5db;
    }

    .pony-edit-card button:hover {
        transform: translateY(-5px) scale(1.03);
        box-shadow: 0 10px 15px #e8b9ed;
    }

    .pony-edit-footer {
        text-align: center;
        color: #c18bc9;
        margin-top: 25px;
        font-size: 14px;
    }

    .pony-edit-decoration {
        text-align: center;
        font-size: 38px;
        margin-bottom: 12px;
    }
</style>

<div class="pony-edit-bg">

    <div class="pony-edit-card">

        <div class="pony-edit-decoration">
            🦄🎀🌸
        </div>

        <h2 class="pony-edit-title">
            Magical Edit Shop ✨
        </h2>

        <p class="pony-edit-subtitle">
            💗 แก้ไขสินค้าในโลก Pony World 💗
            <br>
            เปลี่ยนสินค้าให้สวยปิ๊งกว่าเดิม !
        </p>

        <form action="{{route('products.update', $products)}}" method="post">
            @csrf
            @method('PUT')

            <label for="" class="pony-edit-label">🌷 ชื่อสินค้า</label>
            <input type="text" name="name" value="{{$products->name}}">

            <br>

            <label for="" class="pony-edit-label">💰 ราคา</label>
            <input type="text" name="price" value="{{$products ->price}}">

            <br>

            <label for="" class="pony-edit-label">🧁 รายละเอียด</label>
            <input type="text" name="desc" value="{{$products->desc}}">

            <br>

            <label for="" class="pony-edit-label">🖼️ ลิงค์ภาพ</label>
            <input type="text" name="image" value="{{$products->image}}">

            <br>

            <button type="submit">
                💖 บันทึกการแก้ไข ✨
            </button>

        </form>

        <div class="pony-edit-footer">
            🌈 Friendship is Magic 🌈
            <br>
            ♡ Made with Love ♡
        </div>

    </div>

</div>

@endsection
