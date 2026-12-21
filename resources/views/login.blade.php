<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>
    <main class="login">
        <h1>تسجيل الدخول</h1>
        <p class="subtitle">أدخل بياناتك للمتابعة إلى حسابك</p>
        
        
        @if (session('error'))
        <div class="error-msg">{{ session('error') }}</div>
        @endif


        <form action="/login" method="POST">
            @csrf
            <div class="field">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" placeholder="name@example.com" required>
            </div>

            <div class="field">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="row">
                <label class="remember">
                    <input type="checkbox" name="remember"> تذكرني
                </label>
                <a href="#">نسيت كلمة المرور؟</a>
            </div>

            <button type="submit">تسجيل الدخول</button>
        </form>

        <p class="signup">ليس لديك حساب؟ <a href="#">إنشاء حساب جديد</a></p>
    </main>
    <h1>this is a test </h1>
</body>


</html>