@extends('layouts.admin')

@section('content')

<!-- ========== المحتوى ========== -->
<div class="content">

    <main class="main">

        <h1>تعديل بيانات الطلاب</h1>
        <p class="sub">قم بتعديل بيانات الطالب وحفظ التغييرات.</p>

        <section class="card form-card">
            <h2 class="card-title">بيانات الطالب</h2>

            @if (session('success'))
            <div class="success-msg">{{ session('success') }}</div>
            @endif

            <form action="/student/{{ $student->id }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="field">
                    <label for="name">الاسم</label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $student->name) }}"
                        placeholder="اسم الطالب" required>
                    @error('name')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="student_number">رقم الطالب</label>
                    <input type="text" id="student_number" name="student_number"
                        value="{{ old('student_number', $student->student_number) }}"
                        placeholder="رقم الطالب" required>
                    @error('student_number')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $student->email) }}"
                        placeholder="name@example.com" required>
                    @error('email')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">كلمة المرور الجديدة</label>
                    <input type="password" id="password" name="password"
                        placeholder="اتركه فارغاً إذا لم ترد تغيير كلمة المرور">
                    @error('password')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="profile_picture">صورة الملف الشخصي</label>

                    @if ($student->profile_picture)
                    <img src="{{ asset('storage/' . $student->profile_picture) }}"
                        alt="صورة الطالب"
                        width="100">
                    @endif

                    <input type="file" id="profile_picture"
                        name="profile_picture" accept="image/*">

                    @error('profile_picture')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="phone">رقم الهاتف</label>
                    <input type="text" id="phone" name="phone"
                        value="{{ old('phone', $student->phone) }}"
                        placeholder="رقم الهاتف">
                    @error('phone')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="address">العنوان</label>
                    <input type="text" id="address" name="address"
                        value="{{ old('address', $student->address) }}"
                        placeholder="العنوان">
                    @error('address')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="gender">الجنس</label>
                    <select id="gender" name="gender">
                        <option value="">اختر الجنس</option>

                        <option value="male"
                            {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>
                            ذكر
                        </option>

                        <option value="female"
                            {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>
                            أنثى
                        </option>
                    </select>

                    @error('gender')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="date_of_birth">تاريخ الميلاد</label>
                    <input type="date" id="date_of_birth"
                        name="date_of_birth"
                        value="{{ old('date_of_birth', $student->date_of_birth) }}">

                    @error('date_of_birth')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>


<div class="field">
    <label for="class">الصف</label>

    <select name="class" id="class">
        <option value="">اختر الصف</option>

        <option value="الأول" {{ old('class', $student->class) == 'الأول' ? 'selected' : '' }}>الأول</option>
        <option value="الثاني" {{ old('class', $student->class) == 'الثاني' ? 'selected' : '' }}>الثاني</option>
        <option value="الثالث" {{ old('class', $student->class) == 'الثالث' ? 'selected' : '' }}>الثالث</option>
        <option value="الرابع" {{ old('class', $student->class) == 'الرابع' ? 'selected' : '' }}>الرابع</option>
        <option value="الخامس" {{ old('class', $student->class) == 'الخامس' ? 'selected' : '' }}>الخامس</option>
        <option value="السادس" {{ old('class', $student->class) == 'السادس' ? 'selected' : '' }}>السادس</option>
        <option value="السابع" {{ old('class', $student->class) == 'السابع' ? 'selected' : '' }}>السابع</option>
        <option value="الثامن" {{ old('class', $student->class) == 'الثامن' ? 'selected' : '' }}>الثامن</option>
        <option value="التاسع" {{ old('class', $student->class) == 'التاسع' ? 'selected' : '' }}>التاسع</option>
        <option value="العاشر" {{ old('class', $student->class) == 'العاشر' ? 'selected' : '' }}>العاشر</option>
        <option value="الحادي عشر" {{ old('class', $student->class) == 'الحادي عشر' ? 'selected' : '' }}>الحادي عشر</option>
        <option value="الثاني عشر" {{ old('class', $student->class) == 'الثاني عشر' ? 'selected' : '' }}>الثاني عشر</option>
    </select>

    @error('class')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="section">الشعبة</label>

    <select name="section" id="section">
        <option value="">اختر الشعبة</option>

        <option value="1" {{ old('section', $student->section) == '1' ? 'selected' : '' }}>1</option>
        <option value="2" {{ old('section', $student->section) == '2' ? 'selected' : '' }}>2</option>
        <option value="3" {{ old('section', $student->section) == '3' ? 'selected' : '' }}>3</option>
        <option value="4" {{ old('section', $student->section) == '4' ? 'selected' : '' }}>4</option>
    </select>

    @error('section')
        <p class="error">{{ $message }}</p>
    @enderror
</div>


                <button type="submit" class="submit-btn">
                    حفظ التعديلات
                </button>

            </form>
        </section>

    </main>
</div>

@endsection