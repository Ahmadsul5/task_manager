@extends('layouts.student')
@section('content')
<!-- ========== المحتوى ========== -->
<div class="content">


    <main class="main">

        <h1>أهلاً بك من جديد</h1>
        <p class="sub">هذه الصفحة الخاصة بالطالب.</p>

        <!-- بطاقة الملف الشخصي -->
        <section class="card profile">
            <div class="student-profile-image"> 
                
            
            @if($student_info->profile_picture)
                <img
                    src="{{ asset('storage/' . $student_info->profile_picture) }}"
                    alt="صورة الطالب"
                    width="150">
                @else
                {{-- <img
                    src="{{ asset('images/default-avatar.png') }}"
                    alt="الصورة الافتراضية"
                    width="150"> --}}
                @endif


            </div>
            <div class="profile-info">
                <h2> {{$student_info->name }}</h2>
                <ul>
                    <li><span>رقم الطالب</span><b>{{ $student_info->student_number }}</b></li>
                    <li><span>الصف</span><b>{{ $student_info->class }}</b></li>
                    <li><span>القسم</span><b>{{ $student_info->section }}</b></li>
                    <li><span>الحالة</span><b><span class="badge ok">فعّال</span></b></li>
                </ul>
            </div>

        </section>

        <!-- بطاقات الإحصائيات -->
        <section class="stats">
            <div class="stat">
                <span class="stat-label">المعدل العام</span>
                <strong class="stat-value">88%</strong>
                <span class="stat-note up">+3% عن الفصل السابق</span>
            </div>
            <div class="stat">
                <span class="stat-label">نسبة الحضور</span>
                <strong class="stat-value">{{ $attendanceRate }}%</strong>
                <span class="stat-note">{{ $absentCount }} أيام غياب</span>
            </div>
            <div class="stat">
                <span class="stat-label">واجبات معلقة</span>
                <strong class="stat-value">3</strong>
                <span class="stat-note down">أقربها غداً</span>
            </div>
            <div class="stat">
                <span class="stat-label">ترتيبي في الصف</span>
                <strong class="stat-value">5</strong>
                <span class="stat-note">من أصل 32 طالباً</span>
            </div>
        </section>

        <!-- الوصول السريع -->
        <section class="card">
            <h2 class="card-title">الوصول السريع</h2>
            <div class="actions">
                <a class="action" href="/student-schedule">
                    <h3>جدولي الدراسي</h3>
                    <p>حصص الأسبوع كاملة.</p>
                </a>
                <a class="action" href="/student-grades">
                    <h3>درجاتي</h3>
                    <p>نتائج المواد والاختبارات.</p>
                </a>
                <a class="action" href="/student-homework">
                    <h3>الواجبات</h3>
                    <p>الواجبات المطلوبة وتسليمها.</p>
                </a>
                <a class="action" href="/student-attendance">
                    <h3>الحضور والغياب</h3>
                    <p>سجل الحضور الشهري.</p>
                </a>
            </div>
        </section>

        <!-- جدول اليوم + الحضور -->
        <section class="card">

            <div class="card">
                <div class="card-head">
                    <h2 class="card-title">جدول حصص اليوم</h2>
                    <a href="/my-schedule" class="link">الجدول الكامل</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>الحصة</th>
                                <th>المادة</th>
                                <th>المعلم</th>
                                <th>الوقت</th>
                                <th>القاعة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>الأولى</td>
                                <td>الرياضيات</td>
                                <td>الأستاذ نبيل</td>
                                <td>08:00 - 08:45</td>
                                <td>12</td>
                            </tr>
                            <tr>
                                <td>الثانية</td>
                                <td>اللغة العربية</td>
                                <td>الأستاذة هدى</td>
                                <td>08:50 - 09:35</td>
                                <td>12</td>
                            </tr>
                            <tr>
                                <td>الثالثة</td>
                                <td>العلوم</td>
                                <td>الأستاذ سامر</td>
                                <td>09:40 - 10:25</td>
                                <td>مختبر 2</td>
                            </tr>
                            <tr>
                                <td>الرابعة</td>
                                <td>اللغة الإنجليزية</td>
                                <td>الأستاذة ريم</td>
                                <td>10:45 - 11:30</td>
                                <td>12</td>
                            </tr>
                            <tr>
                                <td>الخامسة</td>
                                <td>التربية الإسلامية</td>
                                <td>الأستاذ خالد</td>
                                <td>11:35 - 12:20</td>
                                <td>12</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- <div class="card">
                    <h2 class="card-title">حضوري هذا الفصل</h2>
                    <div class="donut-wrap">
                        <div class="donut donut-att"><span>{{ $attendanceRate }}%<small>حضور</small></span></div>
                        <ul class="legend">
                            <li><i class="c1"></i>حاضر <b>{{ $presentCount }} يوماً</b></li>
                            <li><i class="c4"></i>غائب <b>{{ $absentCount }} أيام</b></li>
                        </ul>
                    </div>
                </div> -->

        </section>

        <!-- الدرجات + الواجبات -->
        <section class="grid-2">

            <div class="card">
                <div class="card-head">
                    <h2 class="card-title">درجاتي في المواد</h2>
                    <a href="/my-grades" class="link">التفاصيل</a>
                </div>
                <ul class="subjects">
                    <li>
                        <div class="subject-head"><span>الرياضيات</span><b>94%</b></div>
                        <div class="progress" style="--p: 94%"><i></i></div>
                    </li>
                    <li>
                        <div class="subject-head"><span>العلوم</span><b>90%</b></div>
                        <div class="progress" style="--p: 90%"><i></i></div>
                    </li>
                    <li>
                        <div class="subject-head"><span>اللغة العربية</span><b>86%</b></div>
                        <div class="progress" style="--p: 86%"><i></i></div>
                    </li>
                    <li>
                        <div class="subject-head"><span>اللغة الإنجليزية</span><b>82%</b></div>
                        <div class="progress" style="--p: 82%"><i></i></div>
                    </li>
                    <li>
                        <div class="subject-head"><span>التربية الإسلامية</span><b>97%</b></div>
                        <div class="progress" style="--p: 97%"><i></i></div>
                    </li>
                </ul>
            </div>

            <div class="card">
                <div class="card-head">
                    <h2 class="card-title">الواجبات المطلوبة</h2>
                    <a href="/my-homework" class="link">عرض الكل</a>
                </div>
                <ul class="homework">
                    <li>
                        <div>
                            <strong>حل تمارين الوحدة الرابعة</strong>
                            <small>الرياضيات · التسليم غداً</small>
                        </div>
                        <span class="badge wait">معلّق</span>
                    </li>
                    <li>
                        <div>
                            <strong>تقرير عن دورة الماء</strong>
                            <small>العلوم · التسليم 30 نوفمبر</small>
                        </div>
                        <span class="badge wait">معلّق</span>
                    </li>
                    <li>
                        <div>
                            <strong>كتابة موضوع تعبير</strong>
                            <small>اللغة العربية · التسليم 2 ديسمبر</small>
                        </div>
                        <span class="badge wait">معلّق</span>
                    </li>
                    <li>
                        <div>
                            <strong>حفظ سورة الملك</strong>
                            <small>التربية الإسلامية · تم التسليم</small>
                        </div>
                        <span class="badge ok">مكتمل</span>
                    </li>
                </ul>
            </div>

        </section>

        <!-- الإعلانات + الاختبارات -->
        <section class="grid-2">

            <div class="card">
                <h2 class="card-title">إعلانات المدرسة</h2>
                <ul class="alerts">
                    <li class="alert info">اجتماع أولياء الأمور يوم 2 ديسمبر الساعة 5 مساءً.</li>
                    <li class="alert warn">آخر موعد لسداد القسط الثاني هو 5 ديسمبر.</li>
                    <li class="alert danger">يرجى تسليم الواجبات المتأخرة قبل بدء الاختبارات.</li>
                </ul>
            </div>

            <div class="card">
                <h2 class="card-title">الاختبارات القادمة</h2>
                <ul class="events">
                    <li>
                        <div class="date"><b>08</b><small>ديسمبر</small></div><span>اختبار الرياضيات</span>
                    </li>
                    <li>
                        <div class="date"><b>10</b><small>ديسمبر</small></div><span>اختبار العلوم</span>
                    </li>
                    <li>
                        <div class="date"><b>13</b><small>ديسمبر</small></div><span>اختبار اللغة العربية</span>
                    </li>
                </ul>
            </div>

        </section>

        <!-- آخر النشاطات -->
        <section class="card">
            <h2 class="card-title">آخر النشاطات</h2>
            <ul class="timeline">
                <li><strong>تم رصد درجة اختبار الرياضيات القصير</strong><small>الأستاذ نبيل · قبل ساعتين</small></li>
                <li><strong>تم تسليم واجب التربية الإسلامية</strong><small>أمس</small></li>
                <li><strong>تم تسجيل غياب بتاريخ 20 نوفمبر</strong><small>قبل 6 أيام</small></li>
            </ul>
        </section>


    </main>
</div>
@endsection