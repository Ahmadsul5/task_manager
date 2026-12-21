@extends('layouts.student')

@section('content')
<!-- ========== المحتوى ========== -->
<div class="content">

    <main class="main">
        <h1> {{ session('user_name')}}</h1>

        <h1>ملفي الشخصي</h1>
        <p class="sub">عرض بيانات الطالب.</p>

        <section class="card form-card">
            <h2 class="card-title">بيانات الطالب</h2>


            <form action="/student-profile" method="post">
                @csrf

                <div class="field">
                    <label for="name">الاسم</label>
                    <p class="profile-value">{{ $student_info->name }}</p>

                </div>

                <div class="field">
                    <label for="email">البريد الإلكتروني</label>
                    <p class="profile-value">{{ $student_info->email }}</p>
                </div>


                <div class="field">
                    <label for="name">رقم الطالب</label>
                    <p class="profile-value">{{ $student_info->student_number }}</p>
                </div>

                <div class="field">
                    <label for="name">رقم الهاتف</label>
                    <p class="profile-value">{{ $student_info->phone }}</p>
                </div>

                <div class="field">
                    <label for="name">العنوان</label>
                    <p class="profile-value">{{ $student_info->address }}</p>
                </div>


                <div class="field">
                    <label for="name">الجنس</label>
                    <p class="profile-value">{{ $student_info->gender }}</p>
                </div>


                <div class="field">
                    <label for="name">تاريخ الميلاد</label>
                    <p class="profile-value">{{ $student_info->date_of_birth }}</p>
                </div>



                <div class="field">
                    <label for="name">الصف</label>
                    <p class="profile-value">{{ $student_info->class }}</p>
                </div>


                <div class="field">
                    <label for="name">القسم</label>
                    <p class="profile-value">{{ $student_info->section }}</p>
                </div>



            </form>
        </section>

    </main>
</div>
@endsection