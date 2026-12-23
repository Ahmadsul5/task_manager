@extends('layouts.student')

@section('content')

<div class="exams-card">
    <h2>الاختبارات</h2>

    <table class="exams-table">
        <thead>
            <tr>
                <th>المادة</th>
                <th>الوصف</th>
                <th>تاريخ الاختبار</th>
                <th>الدرجة العظمى</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($exams as $exam)
                <tr>
                    <td>{{ $exam->subject }}</td>
                    <td>{{ $exam->name }}</td>
                    <td>{{ $exam->date }}</td>
                    <td>{{ $exam->max_grade }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">لا توجد اختبارات حالياً</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection