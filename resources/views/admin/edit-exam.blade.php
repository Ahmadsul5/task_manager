@extends('layouts.admin')

@section('content')

        <section class="exams-card">
        <h2 class="card-title">إضافة اختبار</h2>

        @if ($errors->any())
        <div class="error-message">
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        @if (session('success-1'))
        <div class="success-msg">
            {{ session('success-1') }}
        </div>
        @endif

        <form class="fields" action="/exam/{{ $exam->id }}" method="POST">

            @csrf
            @method('PUT')

            <label>الصف
                <select name="class"required>
                    <option value="">اختر الصف</option>
                    <option value="الاول"   {{ $exam->class == 'الاول' ? 'selected' : '' }}>الأول</option>
                    <option value="الثاني" {{ $exam->class == 'الثاني' ? 'selected' : '' }}>الثاني</option>
                    <option value="الثالث" {{ $exam->class == 'الثالث' ? 'selected' : '' }}>الثالث</option>
                    <option value="الرابع" {{ $exam->class == 'الرابع' ? 'selected' : '' }}>الرابع</option>
                    <option value="الخامس" {{ $exam->class == 'الخامس' ? 'selected' : '' }}>الخامس</option>
                    <option value="السادس" {{ $exam->class == 'السادس' ? 'selected' : '' }}>السادس</option>
                    <option value="السابع" {{ $exam->class == 'السابع' ? 'selected' : '' }}>السابع</option>
                    <option value="الثامن" {{ $exam->class == 'الثامن' ? 'selected' : '' }}>الثامن</option>
                    <option value="التاسع" {{ $exam->class == 'التاسع' ? 'selected' : '' }}>التاسع</option>
                    <option value="العاشر" {{ $exam->class == 'العاشر' ? 'selected' : '' }}>العاشر</option>
                </select>
            </label>

            <label>الشعبة
                <select name="section" required>
                    <option value="">اختر الشعبة</option>
                    <option value="1" {{ $exam->section == '1' ? 'selected' : '' }}>1</option>
                    <option value="2" {{ $exam->section == '2' ? 'selected' : '' }}>2</option>
                    <option value="3" {{ $exam->section == '3' ? 'selected' : '' }}>3</option>
                    <option value="4" {{ $exam->section == '4' ? 'selected' : '' }}>4</option>
                </select>
            </label>

            <label>المادة
                <select name="subject" required>
                    <option value="">اختر المادة</option>
                    <option value="الرياضيات" {{ $exam->subject == 'الرياضيات' ? 'selected' : '' }}>الرياضيات</option>
                    <option value="العلوم" {{ $exam->subject == 'العلوم' ? 'selected' : '' }}>العلوم</option>
                    <option value="اللغة العربية" {{ $exam->subject == 'اللغة العربية' ? 'selected' : '' }}>اللغة العربية</option>
                    <option value="اللغة الإنجليزية" {{ $exam->subject == 'اللغة الإنجليزية' ? 'selected' : '' }}>اللغة الإنجليزية</option>
                </select>
            </label>

            <label>اسم الاختبار
                <input
                    type="text"
                    name="name"
                    placeholder="مثال: اختبار شهري"
                    required
                    maxlength="100"
                    value="{{ $exam->name }}"
                >
            </label>

            <label>تاريخ الاختبار
                <input type="date" name="date" value="{{$exam->date}}" required>
            </label>

            <label>الدرجة العظمى
                <input
                    type="number"
                    name="max_grade"
                    min="1"
                    max="100"
                    value="{{ $exam->max_grade }}"
                    required>
            </label>

            <button type="submit" class="submit-btn">
                تحديث الاختبار
            </button>
            <a href="/add-exams" class="submit-btn">رجوع</a>

        </form>
    </section>
@endsection