    <!-- ========== الشريط الجانبي ========== -->
    <aside class="sidebar">
        <div class="logo">بوابة الطالب</div>

        <nav>
            <a href="/student-dashboard" class="{{ request()->is('student-dashboard') ? 'active' : '' }}">الرئيسية</a>
            <a href="/student-schedule" class="{{ request()->is('student-schedule') ? 'active' : '' }}">جدولي الدراسي</a>
            <a href="/student-grades" class="{{ request()->is('student-grades') ? 'active' : '' }}">درجاتي</a>
            <a href="/student-homework" class="{{ request()->is('student-homework') ? 'active' : '' }}">الواجبات</a>
            <a href="/student-attendance" class="{{ request()->is('student-attendance') ? 'active' : '' }}">الحضور والغياب</a>
            <a href="/student-exams" class="{{ request()->is('student-exams') ? 'active' : '' }}">الاختبارات</a>
            <a href="/student-fees" class="{{ request()->is('student-fees') ? 'active' : '' }}">الرسوم</a>
            <a href="/student-profile" class="{{ request()->is('student-profile') ? 'active' : '' }}">ملفي الشخصي</a>
        </nav>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit">تسجيل الخروج</button>
        </form>
    </aside>