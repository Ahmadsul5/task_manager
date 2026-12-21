@extends('layouts.admin')

@section('content')

<!-- ========== المحتوى ========== -->
<div class="content">


    <main class="main">

        <!-- عنوان الصفحة -->
        <div class="page-head">
            <div>
                <h1>إدارة الطلاب</h1>
                <p class="sub">عرض جميع الطلاب المسجلين في النظام.</p>
            </div>
            <a href="/student/create" class="btn">إضافة طالب</a>
        </div>

        <!-- عدد الطلاب -->
        <section class="stats">
            <div class="stat">
                <span class="stat-label">عدد الطلاب</span>
                <strong class="stat-value">{{ $students->count() }}</strong>
                <span class="stat-note">إجمالي المسجلين</span>
            </div>
        </section>


        @if (session('success'))
        <div class="success-msg">
            {{ session('success') }}
        </div>
        @endif


        
        <!-- جدول الطلاب -->
        <section class="card">
            <div class="card-head">
                <h2 class="card-title">قائمة الطلاب</h2>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>رقم الطالب</th>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>تاريخ التسجيل</th>
                            <th>حذف</th>
                            <th>تعديل</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>
                                <div class="name-cell">
                                    <!-- <span class="mini-avatar">{{ mb_substr($student->name, 0, 1) }}</span> -->
                                    {{ $student->name }}
                                </div>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->created_at->format('Y-m-d') }}</td>
                            <td>
                                <form action="/student-list/{{ $student->id }}" method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذا الطالب؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">
                                        حذف
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="/student/{{ $student->id }}/edit" class="edit-btn">
                                    تعديل
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty">لا يوجد طلاب مسجلون حالياً</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <a href="/dashboard" class="back-link">العودة للوحة المدير</a>


    </main>
</div>


@endsection