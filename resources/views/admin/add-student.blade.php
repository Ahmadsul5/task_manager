@extends('layouts.admin')


@section('content')

<!-- ========== المحتوى ========== -->
<div class="content">

    <main class="main">

        <h1>تسجيل بيانات الطلاب</h1>
        <p class="sub">أدخل بيانات الطالب الجديد لإضافته إلى النظام.</p>

        <section class="card form-card">
            <h2 class="card-title">بيانات الطالب</h2>

            @if (session('success'))
            <div class="success-msg">{{ session('success') }}</div>
            @endif

            <form action="/add-student" method="post"
            enctype="multipart/form-data">
                @csrf

                <div class="field">
                    <label for="name">الاسم</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        placeholder="اسم الطالب" required>
                    @error('name')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="student_number">رقم الطالب</label>
                    <input type="text" id="student_number" name="student_number" value="{{ old('student_number') }}"
                        placeholder="رقم الطالب" required>
                    @error('student_number')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="name@example.com" required>
                    @error('email')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password"
                        placeholder="••••••••" required>
                    @error('password')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="field">
                    <label for="profile_picture">صورة الملف الشخصي</label>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                    @error('profile_picture')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="phone">رقم الهاتف</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        placeholder="رقم الهاتف">
                    @error('phone')
                    <p class="error">{{ $message }}</p>
                    @enderror

                </div>
                <div class="field">
                    <label for="address">العنوان</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                        placeholder="العنوان">
                    @error('address')
                    <p class="error">{{ $message }}</p>
                    @enderror

                </div>
                <div class="field">
                    <label for="gender">الجنس</label>
                    <select id="gender" name="gender">
                        <option value="">اختر الجنس</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                    </select>
                    @error('gender')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="date_of_birth">تاريخ الميلاد</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }} ">
                    @error('date_of_birth')
                    <p class="error">{{ $message }}</p>
                    @enderror


<div class="field">
    <label for="class">الصف</label>

    <select name="class" id="class">
        <option value="">اختر الصف</option>
        <option value="الأول" {{ old('class') == 'الأول' ? 'selected' : '' }}>الأول</option>
        <option value="الثاني" {{ old('class') == 'الثاني' ? 'selected' : '' }}>الثاني</option>
        <option value="الثالث" {{ old('class') == 'الثالث' ? 'selected' : '' }}>الثالث</option>
        <option value="الرابع" {{ old('class') == 'الرابع' ? 'selected' : '' }}>الرابع</option>
        <option value="الخامس" {{ old('class') == 'الخامس' ? 'selected' : '' }}>الخامس</option>
        <option value="السادس" {{ old('class') == 'السادس' ? 'selected' : '' }}>السادس</option>
        <option value="السابع" {{ old('class') == 'السابع' ? 'selected' : '' }}>السابع</option>
        <option value="الثامن" {{ old('class') == 'الثامن' ? 'selected' : '' }}>الثامن</option>
        <option value="التاسع" {{ old('class') == 'التاسع' ? 'selected' : '' }}>التاسع</option>
        <option value="العاشر" {{ old('class') == 'العاشر' ? 'selected' : '' }}>العاشر</option>
        <option value="الحادي عشر" {{ old('class') == 'الحادي عشر' ? 'selected' : '' }}>الحادي عشر</option>
        <option value="الثاني عشر" {{ old('class') == 'الثاني عشر' ? 'selected' : '' }}>الثاني عشر</option>
    </select>

    @error('class')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="section">الشعبة</label>

    <select name="section" id="section">
        <option value="">اختر الشعبة</option>
        <option value="1" {{ old('section') == '1' ? 'selected' : '' }}>1</option>
        <option value="2" {{ old('section') == '2' ? 'selected' : '' }}>2</option>
        <option value="3" {{ old('section') == '3' ? 'selected' : '' }}>3</option>
        <option value="4" {{ old('section') == '4' ? 'selected' : '' }}>4</option>
    </select>

    @error('section')
        <p class="error">{{ $message }}</p>
    @enderror
</div>



                <button type="submit" class="submit-btn">تسجيل الطالب</button>
            </form>
        </section>


    </main>
</div>
@endsection