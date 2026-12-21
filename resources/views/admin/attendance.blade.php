@extends('layouts.admin')

@section('content')

<main class="main">

    <h1>تسجيل الحضور والغياب</h1>
    <p class="sub">اختر التاريخ وحدد حالة كل طالب ثم احفظ.</p>

    @if (session('success'))
    <div class="success-msg">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
    <div class="error-msg">
        @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <section class="card att-card">
        <h2 class="card-title">كشف الحضور</h2>

        <form action="/admin-attendance" method="POST">
            @csrf

            <div class="att-date">
                <label for="date">تاريخ الحضور:</label>
                <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
            </div>

            <div class="table-wrap">
                <table class="att-table">
                    <thead>
                        <tr>
                            <th>رقم الطالب</th>
                            <th>اسم الطالب</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>
                                <select name="attendance[{{ $student->id }}]" required>

                                    <option value="present"
                                        @selected(old('attendance.' . $student->id, $student->todayAttendance?->status) === 'present')>
                                        حاضر
                                    </option>

                                    <option value="absent"
                                        @selected(old('attendance.' . $student->id, $student->todayAttendance?->status) === 'absent')>
                                        غائب
                                    </option>

                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="att-actions">
                <button type="submit" class="submit-btn">حفظ الحضور</button>
            </div>
        </form>
    </section>
</main>
@endsection