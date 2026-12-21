@extends('layouts.admin')

@section('content')

<div class="container">

    <h1>الصفوف والشعب</h1>
    <div class="classes-container">
        @foreach ($groups as $group)
            <div class="class-card">
                <div class="class-header">
                    <h2>
                        الصف {{ $group->first()->class }}
                        - الشعبة {{ $group->first()->section }}
                    </h2>
                    <span>
                        عدد الطلاب: {{ $group->count() }}
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="students-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم الطالب</th>
                                <th>البريد الإلكتروني</th>
                                <th>الصف</th>
                                <th>الشعبة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($group as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->class }}</td>
                                    <td>{{ $student->section }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

</div>

@endsection