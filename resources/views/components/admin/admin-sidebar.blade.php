    <!-- ========== الشريط الجانبي ========== -->
    <aside class="sidebar">
        <div class="logo">لوحة المدير</div>

        <nav>
            <a href="/dashboard"     class="{{ request()->is('dashboard') ? 'active' : '' }}"> الرئيسية</a>
            <a href="/add-student"   class="{{ request()->is('add-student') ? 'active' : '' }}">إضافة الطلاب</a>
            <a href="/student-list"  class="{{ request()->is('student-list') ? 'active' : '' }}">إدارة الطلاب</a>
            <a href="/classes"       class="{{ request()->is('classes') ? 'active' : '' }}">الصفوف والشعب</a>
            <a href="/admin-attendance"    class="{{ request()->is('admin-attendance') ? 'active' : '' }}">الحضور والغياب</a>
            <a href="/add-exams"         class="{{ request()->is('add-exams') ? 'active' : '' }}">الاختبارات والدرجات</a>
            <a href="/fees"          class="{{ request()->is('fees') ? 'active' : '' }}">الرسوم المالية</a>
            <a href="/reports"       class="{{ request()->is('reports') ? 'active' : '' }}">التقارير</a>
            <a href="/settings"      class="{{ request()->is('settings') ? 'active' : '' }}">الإعدادات</a>
        </nav>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit">تسجيل الخروج</button>
        </form>
    </aside>