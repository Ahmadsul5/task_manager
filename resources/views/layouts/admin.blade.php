
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title> </title>

    <link rel="stylesheet" href="{{ asset('css/admin-dashboard-style.css') }}">
</head>

<body>

    {{-- القائمة الجانبية --}}
    @include('components.admin.admin-sidebar')

    {{-- المحتوى الرئيسي --}}
    <div class="content">

        {{-- الشريط العلوي --}}
        @include('components.admin.admin-topbar')

        <main class="main">

            {{-- محتوى كل صفحة --}}
            @yield('content')

            {{-- التذييل --}}
            @include('components.admin.admin-footer')

        </main>

    </div>

</body>
</html>
