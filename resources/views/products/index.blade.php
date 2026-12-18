@extends('layout.app')

@section('title','รายการสินค้า')

@section('content')

<style>
    .pony-list-bg {
        padding: 35px 20px;
        border-radius: 30px;
        background: linear-gradient(135deg, #ffe1f2, #e9ddff, #d9f4ff);
        overflow-x: auto;
    }

    .pony-list-title {
        text-align: center;
        color: #d46ab5;
        font-size: 32px;
        font-weight: bold;
        text-shadow: 2px 3px #ffe0f2;
        margin-bottom: 10px;
    }

    .pony-list-subtitle {
        text-align: center;
        color: #a98acb;
        margin-bottom: 30px;
    }

    .pony-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(183,119,201,.2);
        text-align: center;
    }

    .pony-table th {
        background: linear-gradient(90deg, #f8a9d5, #c9a5f2, #9bdcf5);
        color: white;
        padding: 17px 12px;
        font-size: 15px;
        border: none;
    }

    .pony-table td {
        padding: 15px 10px;
        color: #9c6ca5;
        border-bottom: 2px solid #fce5f5;
        background: #fffaff;
    }

    .pony-table tr:nth-child(even) td {
        background: #fff2fa;
    }

    .pony-table tr:hover td {
        background: #f4eaff;
    }

    .pony-table img {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 20px;
        border: 4px solid #f5d5ef;
        box-shadow: 0 4px 10px #efd5ef;
    }

    .pony-edit-btn {
        display: inline-block;
        text-decoration: none;
        background: #c9a5f2;
        color: white;
        padding: 9px 17px;
        border-radius: 20px;
        margin: 4px;
        font-weight: bold;
        transition: .3s;
    }

    .pony-delete-btn {
        display: inline-block;
        text-decoration: none;
        background: #ff9fbd;
        color: white;
        padding: 9px 17px;
        border-radius: 20px;
        margin: 4px;
        font-weight: bold;
        transition: .3s;
    }

    .pony-edit-btn:hover,
    .pony-delete-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 12px #eac3e9;
        color: white;
    }

    .pony-list-footer {
        text-align: center;
        color: #bf8acb;
        margin-top: 25px;
        font-size: 15px;
    }

    @media(max-width: 700px) {
        .pony-table {
            min-width: 750px;
        }
    }
</style>

<div class="pony-list-bg">

    <h2 class="pony-list-title">
        🦄 Magical Product Shop 🌈
    </h2>

    <p class="pony-list-subtitle">
        🎀 รายการสินค้าแสนน่ารักใน Pony World 🎀
        <br>
        ✨ เลือกชมสินค้าได้เลย ✨
    </p>

    <table class="pony-table">
        <tr>
            //แสดงผลข้อมูล
            <th>💗 รหัส</th>
            <th>🌷 ชื่อสินค้า</th>
            <th>💰 ราคา</th>
            <th>🧁 รายละเอียด</th>
            <th>🖼️ ภาพสินค้า</th>
            <th>🎀 จัดการ</th>
        </tr>

        @foreach ($products as $p)
        <tr>
            <td>{{$p->id}}</td>
            <td>{{$p->name}}</td>
            <td>{{$p->price}}</td>
            <td>{{$p->desc}}</td>
            <td>
                <img src="{{$p->image}}" alt="" width="200">
            </td>
            <td>
                <a class="pony-edit-btn" href="{{route('products.edit', $p)}}">✏️ แก้ไข</a>

                //                                          ปุ่มลบสินค้า
                <a class="pony-delete-btn" href="{{route('products.delete', $p)}}">🗑️ ลบ</a>
            </td>
        </tr>
        @endforeach
    </table>

    <div class="pony-list-footer">
        💕 Friendship is Magic 💕
        <br>
        🌈 Every Product is Special 🌈
    </div>

</div>

@endsection
