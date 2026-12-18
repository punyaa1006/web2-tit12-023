@extends('layout.app')

@section('titel','เพิ่มสินค้าใหม่')

@section('content')

<style>
    .pony-bg {
        padding: 35px 15px;
        border-radius: 30px;
        background: linear-gradient(135deg, #ffd9ec, #e8d8ff, #d5f3ff);
    }

    .pony-card {
        max-width: 560px;
        margin: auto;
        padding: 35px;
        border-radius: 35px;
        background: rgba(255,255,255,.93);
        border: 4px solid white;
        outline: 3px dashed #efa9d8;
        box-shadow: 0 12px 35px rgba(183,119,201,.25);
    }

    .pony-title {
        text-align: center;
        color: #d46ab5;
        font-size: 30px;
        font-weight: 900;
    }

    .pony-subtitle {
        text-align: center;
        color: #a98acb;
        margin-bottom: 28px;
    }

    .pony-label {
        display: block;
        color: #bb69a9;
        font-weight: bold;
        margin: 17px 0 8px;
    }

    .pony-card input {
        width: 100%;
        padding: 14px;
        border: 2px solid #f3c4e8;
        border-radius: 18px;
        background: #fff9fe;
        outline: none;
        box-sizing: border-box;
        transition: .3s;
    }

    .pony-card input:focus {
        border-color: #c58ce8;
        box-shadow: 0 0 0 4px #f6e3ff;
    }

    .pony-button {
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
    }

    .pony-button:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px #e8b9ed;
    }
</style>

<div class="pony-bg">

    <div class="pony-card">

        <h2 class="pony-title">🦄 Magical Shop ✨</h2>

        <p class="pony-subtitle">
            🎀 Welcome to Pony World 🎀
            <br>
            มาเพิ่มสินค้าแสนน่ารักกันเถอะ !
        </p>
        <form action="{{route('products.store')}}" method="post">
            @csr

            //กรอกชื่อ ราคา ลลอ. ลิงค์ ส่งข้อมูลด้วยpost
            <label for="" class="pony-label">🌷 ชื่อสินค้า</label>
            <input type="text" name="name" placeholder="ใส่ชื่อสินค้า...">

            <br>

            <label for="" class="pony-label">💰 ราคา</label>
            <input type="text" name="price" placeholder="ใส่ราคา...">

            <br>

            <label for="" class="pony-label">🧁 รายละเอียด</label>
            <input type="text" name="desc" placeholder="รายละเอียดสินค้า...">

            <br>

            <label for="" class="pony-label">🖼️ ลิงค์ภาพ</label>
            <input type="text" name="image" placeholder="วางลิงค์รูปภาพ...">

            <br>

            <button type="submit" class="pony-button">
                💖 บันทึกสินค้า ✨
            </button>

        </form>

        <p class="pony-subtitle" style="margin-top:25px;">
            🌈 Friendship is Magic 🌈
        </p>

    </div>
</div>

@endsection
