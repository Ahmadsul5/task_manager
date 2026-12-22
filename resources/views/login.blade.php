<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <main class="login">
        <aside class="panel" aria-hidden="true">
            <p>أهلاً بعودتك</p>
            <span>حسابك بانتظارك، سجّل دخولك وأكمل من حيث توقفت.</span>
        </aside>

        <section class="content">
            <h1>تسجيل الدخول</h1>
            <p class="subtitle">أدخل بياناتك للمتابعة إلى حسابك</p>

            @if (session('error'))
            <div class="error-msg" role="alert">{{ session('error') }}</div>
            @endif

            <form action="/login" method="POST">
                @csrf
                <div class="field">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="name@example.com" autocomplete="email" dir="ltr" required>
                </div>

                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password"
                        placeholder="••••••••" autocomplete="current-password" dir="ltr" required>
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
        </section>
    </main>
</body>

</html>