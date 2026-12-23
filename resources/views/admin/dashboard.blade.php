@extends('layouts.admin')


@section('content')
        <main class="main">

            <h1>أهلاً بك {{ $admin->name }}</h1>
            <p class="sub">هذه لوحة التحكم الخاصة بالمدير.</p>

            <!-- بطاقات الإحصائيات -->
            <section class="stats">
                <div class="stat">
                    <span class="stat-label">عدد الطلاب</span>
                    <strong class="stat-value">{{ $students->count() }}</strong>
                    <span class="stat-note up">تم تسجيلهم اليوم {{$todayStudents}} </span>
                </div>

                <div class="stat">
                    <span class="stat-label">نسبة الحضور اليوم</span>
                    <strong class="stat-value">{{$attendancePercentage}}%</strong>
                </div>
                <div class="stat">
                    <span class="stat-label">عدد الاختبارات</span>
                    <strong class="stat-value">{{ $examescount }}</strong>
                    <span class="stat-note down">غير منشورة: {{ $examsUnPublishedCount }}</span>
                </div>
            </section>

            <!-- الوصول السريع -->
            <section class="card">
                <h2 class="card-title">الوصول السريع</h2>
                <div class="actions">
                    <a class="action" href="/student-list">
                        <h3>إدارة الطلاب</h3>
                        <p>عرض الطلاب وتعديل بياناتهم.</p>
                    </a>
                    <a class="action" href="/add-student">
                        <h3>إضافة طالب</h3>
                        <p>تسجيل طالب جديد في النظام.</p>
                    </a>
                    <a class="action" href="/admin-attendance">
                        <h3>تسجيل الحضور</h3>
                        <p>رصد حضور وغياب اليوم.</p>
                    </a>
                    <a class="action" href="/reports">
                        <h3>إصدار تقرير</h3>
                        <p>تقارير الدرجات والحضور.</p>
                    </a>
                </div>
            </section>

            <!-- الرسوم البيانية -->
            <section class="grid-2">

                <div class="card">
                    <h2 class="card-title">الحضور خلال الأشهر الأخيرة</h2>
                    <div class="bars">
                        <div class="bar" style="--h: 82%"><span>82%</span><i></i><b>سبتمبر</b></div>
                        <div class="bar" style="--h: 88%"><span>88%</span><i></i><b>أكتوبر</b></div>
                        <div class="bar" style="--h: 91%"><span>91%</span><i></i><b>نوفمبر</b></div>
                        <div class="bar" style="--h: 85%"><span>85%</span><i></i><b>ديسمبر</b></div>
                        <div class="bar" style="--h: 94%"><span>94%</span><i></i><b>يناير</b></div>
                        <div class="bar" style="--h: 90%"><span>90%</span><i></i><b>فبراير</b></div>
                    </div>
                </div>

                <div class="card">
                    <h2 class="card-title">توزيع الطلاب حسب المرحلة</h2>
                    <div class="donut-wrap">
                        <div class="donut"><span>1,248<small>طالب</small></span></div>
                        <ul class="legend">
                            <li><i class="c1"></i>الابتدائية <b>45%</b></li>
                            <li><i class="c2"></i>المتوسطة <b>30%</b></li>
                            <li><i class="c3"></i>الثانوية <b>25%</b></li>
                        </ul>
                    </div>
                </div>

            </section>

            <!-- الجدول والنشاط -->
            <section class="grid-2 wide-left">

                <div class="card">
                    <div class="card-head">
                        <h2 class="card-title">أحدث الطلاب المسجلين</h2>
                        <a href="/student" class="link">عرض الكل</a>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>الصف</th>
                                    <th>تاريخ التسجيل</th>
                                    <th>الحالة</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>أحمد محمود</td>
                                    <td>الصف التاسع</td>
                                    <td>2026-11-24</td>
                                    <td><span class="badge ok">فعّال</span></td>
                                    <td><a href="/student/1" class="link">عرض</a></td>
                                </tr>
                                <tr>
                                    <td>سارة خالد</td>
                                    <td>الصف السادس</td>
                                    <td>2026-11-22</td>
                                    <td><span class="badge ok">فعّال</span></td>
                                    <td><a href="/student/2" class="link">عرض</a></td>
                                </tr>
                                <tr>
                                    <td>يوسف علي</td>
                                    <td>الصف الأول الثانوي</td>
                                    <td>2026-11-20</td>
                                    <td><span class="badge wait">قيد المراجعة</span></td>
                                    <td><a href="/student/3" class="link">عرض</a></td>
                                </tr>
                                <tr>
                                    <td>ليان حسن</td>
                                    <td>الصف الثالث</td>
                                    <td>2026-11-18</td>
                                    <td><span class="badge ok">فعّال</span></td>
                                    <td><a href="/student/4" class="link">عرض</a></td>
                                </tr>
                                <tr>
                                    <td>عمر إبراهيم</td>
                                    <td>الصف الثامن</td>
                                    <td>2026-11-15</td>
                                    <td><span class="badge off">موقوف</span></td>
                                    <td><a href="/student/5" class="link">عرض</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <h2 class="card-title">آخر النشاطات</h2>
                    <ul class="timeline">
                        <li><strong>تمت إضافة طالب جديد</strong><small>أحمد محمود · قبل 10 دقائق</small></li>
                        <li><strong>تم تعديل جدول الصف التاسع</strong><small>قبل ساعة</small></li>
                        <li><strong>تم تسجيل دفعة رسوم</strong><small>سارة خالد · قبل 3 ساعات</small></li>
                        <li><strong>تم رفع نتائج اختبار الرياضيات</strong><small>الأستاذ نبيل · أمس</small></li>
                        <li><strong>تم إيقاف حساب طالب</strong><small>عمر إبراهيم · أمس</small></li>
                    </ul>
                </div>

            </section>

            <!-- التنبيهات والأحداث -->
            <section class="grid-2">

                <div class="card">
                    <h2 class="card-title">تنبيهات تحتاج إلى متابعة</h2>
                    <ul class="alerts">
                        <li class="alert warn">27 طالباً لديهم رسوم متأخرة.</li>
                        <li class="alert info">5 طلبات تسجيل بانتظار الموافقة.</li>
                        <li class="alert danger">3 معلمين لم يسجلوا الحضور اليوم.</li>
                    </ul>
                </div>

                <div class="card">
                    <h2 class="card-title">الأحداث القادمة</h2>
                    <ul class="events">
                        <li><div class="date"><b>02</b><small>ديسمبر</small></div><span>اجتماع أولياء الأمور</span></li>
                        <li><div class="date"><b>08</b><small>ديسمبر</small></div><span>بدء الاختبارات النصفية</span></li>
                        <li><div class="date"><b>20</b><small>ديسمبر</small></div><span>إعلان النتائج</span></li>
                    </ul>
                </div>

            </section>


        </main>

@endsection
