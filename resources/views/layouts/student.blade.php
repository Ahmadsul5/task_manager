<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>صفحة الطالب</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard-style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student-dashbord-style.css') }}">
</head>

<body>

    {{-- القائمة الجانبية --}}
    @include('components.student.student-sidebar')

    {{-- المحتوى الرئيسي --}}
    <div class="content">

        {{-- الشريط العلوي --}}
        @include('components.student.student-topbar')

        <main class="main">

            {{-- محتوى كل صفحة --}}
            @yield('content')

            {{-- التذييل --}}
            @include('components.student.student-footer')

        </main>

    </div>
</body>
    </html>