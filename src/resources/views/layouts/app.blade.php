<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PocketLog - บัญชีรายรับรายจ่าย')</title>

    <!-- 1. โหลด Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- 2. โหลดฟอนต์ภาษาไทย Prompt -->
    <link href="https://googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- 3. โหลดไฟล์ CSS ส่วนตัวที่เราแยกไว้ -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

</head>
<body class="@yield('body-class', 'bg-light')">

    <!-- พื้นที่สำหรับเนื้อหาหลักของแต่ละหน้า -->
    @yield('content')

    <!-- พื้นที่สำหรับแทรก JavaScript เฉพาะหน้านั้นๆ -->
    @stack('scripts')
</body>
</html>
