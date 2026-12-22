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
                    <option value="الصف الاول">الصف الأول</option>
                    <option value="الصف الثاني">الصف الثاني</option>
                    <option value="الصف الثالث">الصف الثالث</option>
                    <option value="الصف الرابع">الصف الرابع</option>
                    <option value="الصف الخامس">الصف الخامس</option>
                    <option value="الصف السادس">الصف السادس</option>
                    <option value="الصف السابع">الصف السابع</option>
                    <option value="الصف الثامن">الصف الثامن</option>
                    <option value="الصف التاسع">الصف التاسع</option>
                    <option value="الصف العاشر">الصف العاشر</option>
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
                    name="max-grade"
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

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>الاختبار</th>
                        <th>المادة</th>
                        <th>الصف</th>
                        <th>الشعبة</th>
                        <th>التاريخ</th>
                        <th>الدرجة العظمى</th>
                        <th>إجراء</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>اختبار قصير</td>
                        <td>الرياضيات</td>
                        <td>الصف التاسع</td>
                        <td>1</td>
                        <td>2026-12-24</td>
                        <td>100</td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="edit-btn">تعديل</button>
                                <button type="button" class="delete-btn">حذف</button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>اختبار شهري</td>
                        <td>العلوم</td>
                        <td>الصف السادس</td>
                        <td>2</td>
                        <td>2026-12-28</td>
                        <td>100</td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="edit-btn">تعديل</button>
                                <button type="button" class="delete-btn">حذف</button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>اختبار قصير</td>
                        <td>اللغة العربية</td>
                        <td>الصف الثالث</td>
                        <td>1</td>
                        <td>2027-01-04</td>
                        <td>100</td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="edit-btn">تعديل</button>
                                <button type="button" class="delete-btn">حذف</button>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>
    </section>


    <!-- القسم الثالث: درجات الطلاب -->
    <section class="card">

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
    </section>

</main>

@endsection