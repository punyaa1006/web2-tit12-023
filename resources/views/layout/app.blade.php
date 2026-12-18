
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    <!-- CSS ตกแต่งปุ่มเมนู -->
    <style>
        body {
            margin: 0;
            font-family: 'Tahoma', sans-serif;
        }

        /* กล่องเมนู */
        .menu-magic {
            display: flex;
            gap: 15px;
            padding: 15px 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ปุ่มเมนู */
        .menu-magic a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 30px;
            background: linear-gradient(135deg, #ff9acb, #c99aff);
            box-shadow: 0 4px 10px rgba(210, 120, 200, 0.3);
            transition: all 0.3s ease;
            display: inline-block;
        }

        /* ปุ่มหน้าแรก */
        .menu-magic a:first-child {
            background: linear-gradient(135deg, #ff8fbd, #e8a9e8);
        }

        /* ปุ่มเพิ่มสินค้า */
        .menu-magic a:last-child {
            background: linear-gradient(135deg, #bd91ff, #f39bd0);
        }

        /* เอฟเฟกต์เมื่อนำเมาส์ไปชี้ */
        .menu-magic a:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 15px rgba(190, 100, 200, 0.4);
            filter: brightness(1.08);
        }

        /* มือถือ */
        @media (max-width: 600px) {
            .menu-magic {
                gap: 8px;
                padding: 10px;
            }

            .menu-magic a {
                font-size: 14px;
                padding: 10px 18px;
            }
        }
    </style>
</head>
<body>
    <div class="menu-magic">
        <a href="{{route('products.index') }}">หน้าแรก</a>
        <a href="{{route('products.create')}}">เพิ่มสินค้า</a>
    </div>

    @yield('content')
</body>
</html>
