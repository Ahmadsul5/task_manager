@extends('layouts.student')

@section('content')

<div class="attendance-page">


    <div class="page-header">
        <div>
            <h1>الحضور والغياب</h1>
            <p>تابع سجل حضورك وغيابك</p>
        </div>
    </div>

    <!-- ملخص الحضور -->
    <div class="attendance-stats">

        <div class="stat-card">
            <div class="stat-info">
                <p>أيام الحضور</p>
                <h2>{{ $presentCount }}</h2>
            </div>
            <div class="stat-icon present-icon">✓</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>أيام الغياب</p>
                <h2>{{ $absentCount }}</h2>
            </div>
            <div class="stat-icon absent-icon">✕</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>نسبة الحضور</p>
                <h2>{{ $attendanceRate }}%</h2>
            </div>
            <div class="stat-icon rate-icon">%</div>
        </div>

    </div>

    <!-- جدول الحضور -->
    <div class="attendance-table-card">

        <div class="table-header">
            <h2>سجل الحضور والغياب</h2>
            <span>جميع سجلاتك</span>
        </div>

        <div class="table-responsive">

            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($attendances as $attendance)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($attendance->date)->format('Y-m-d') }}
                        </td>

                        <td>
                            @if($attendance->status === 'present')
                            <span class="status-badge present">
                                حاضر
                            </span>
                            @else
                            <span class="status-badge absent">
                                غائب
                            </span>
                            @endif
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="3" class="empty-message">
                            لا توجد سجلات حضور أو غياب حتى الآن
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection