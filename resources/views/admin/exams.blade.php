@extends('layouts.admin')

@section('content')

<main class="main">

    <h1>الاختبارات والدرجات</h1>
    <p class="sub">إضافة اختبار لصف وشعبة معيّنين، ومتابعة درجات الطلاب.</p>

    <!-- القسم الأول: إضافة اختبار -->
    <section class="card">
        <h2 class="card-title">إضافة اختبار</h2>

        @if ($errors->any())
        <div class="error-message">
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        @if (session('success'))
        <div class="success-msg">
            {{ session('success') }}
        </div>
        @endif

        <form class="fields" action="/add-exams" method="POST">

            @csrf

            <label>الصف
                <select name="class" required>
                    <option value="">اختر الصف</option>
                    <option value="الاول">الاول</option>
                    <option value="الثاني">الثاني</option>
                    <option value="الثالث">الثالث</option>
                    <option value="الرابع">الرابع</option>
                    <option value="الخامس">الخامس</option>
                    <option value="السادس">السادس</option>
                    <option value="السابع">السابع</option>
                    <option value="الثامن">الثامن</option>
                    <option value="التاسع">التاسع</option>
                    <option value="العاشر">العاشر</option>
                </select>
            </label>

            <label>الشعبة
                <select name="section" required>
                    <option value="">اختر الشعبة</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                </select>
            </label>

            <label>المادة
                <select name="subject" required>
                    <option value="">اختر المادة</option>
                    <option value="الرياضيات">الرياضيات</option>
                    <option value="العلوم">العلوم</option>
                    <option value="اللغة العربية">اللغة العربية</option>
                    <option value="اللغة الإنجليزية">اللغة الإنجليزية</option>
                </select>
            </label>

            <label>اسم الاختبار
                <input
                    type="text"
                    name="name"
                    placeholder="مثال: اختبار شهري"
                    required
                    maxlength="100">
            </label>

            <label>تاريخ الاختبار
                <input type="date" name="date" required>
            </label>

            <label>الدرجة العظمى
                <input
                    type="number"
                    name="max_grade"
                    value="100"
                    min="1"
                    max="100"
                    required>
            </label>

            <button type="submit" class="submit-btn">
                إضافة الاختبار
            </button>

        </form>
    </section>


    <!-- القسم الثاني: الاختبارات الموجودة -->
    <section class="card">

        <h2 class="card-title">الاختبارات الموجودة</h2>
        @if (session('success-1'))
        <div class="success-msg">
            {{ session('success-1') }}
        </div>
        @endif

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>الصف</th>
                        <th>الشعبة</th>
                        <th>المادة</th>
                        <th>اسم الاختبار</th>
                        <th>التاريخ</th>
                        <th>الدرجة العظمى</th>
                        <th>الحالة</th>
                        <th>نشر</th>
                        <th>حذف</th>
                        <th>تعديل</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($exams as $exam)
                    <tr>
                        <td> {{$exam->class}}</td>
                        <td> {{$exam->section}}</td>
                        <td> {{$exam->subject}}</td>
                        <td> {{$exam->name}}</td>
                        <td> {{$exam->date}}</td>
                        <td> {{$exam->max_grade}}</td>
                        <td>
                            <span class="{{ $exam->is_published ? 'status-published' : 'status-unpublished' }}">
                                {{ $exam->is_published ? 'منشور' : 'غير منشور' }}
                            </span>
                        </td>

                        <td>
                            <form action="/exam/{{ $exam->id }}/publish" method="POST">
                                @csrf
                                <button type="submit" class="publish-btn">
                                    {{ $exam->is_published ? 'إلغاء النشر' : 'نشر الاختبار' }}
                                </button>
                            </form>
                        </td>

                        <td>
                            <form action="/exam/{{ $exam->id }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من حذف هذا الاختبار؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">
                                    حذف
                                </button>
                            </form>
                        </td>
                        <td>
                            <a href="/exam/{{ $exam->id }}/edit" class="edit-btn">
                                تعديل
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10">لا توجد اختبارات حالياً.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>


    <!-- القسم الثالث: درجات الطلاب -->
    <!-- <section class="card">

        <h2 class="card-title">درجات الطلاب</h2>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الصف</th>
                        <th>الشعبة</th>
                        <th>المادة</th>
                        <th>الاختبار</th>
                        <th>الدرجة</th>
                        <th>النتيجة</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>أحمد محمود</td>
                        <td>الصف التاسع</td>
                        <td>1</td>
                        <td>الرياضيات</td>
                        <td>اختبار شهري</td>
                        <td>92 / 100</td>
                        <td><span class="badge ok">ناجح</span></td>
                    </tr>

                    <tr>
                        <td>سارة خالد</td>
                        <td>الصف السادس</td>
                        <td>2</td>
                        <td>العلوم</td>
                        <td>اختبار شهري</td>
                        <td>85 / 100</td>
                        <td><span class="badge ok">ناجح</span></td>
                    </tr>

                    <tr>
                        <td>يوسف علي</td>
                        <td>الصف العاشر</td>
                        <td>1</td>
                        <td>اللغة الإنجليزية</td>
                        <td>اختبار نصفي</td>
                        <td>74 / 100</td>
                        <td><span class="badge ok">ناجح</span></td>
                    </tr>

                    <tr>
                        <td>عمر إبراهيم</td>
                        <td>الصف الثامن</td>
                        <td>3</td>
                        <td>الرياضيات</td>
                        <td>اختبار نصفي</td>
                        <td>43 / 100</td>
                        <td><span class="badge off">راسب</span></td>
                    </tr>

                </tbody>
            </table>

        </div>
    </section> -->

</main>

@endsection