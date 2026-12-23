@extends('layouts.app')

@section('title', 'علاقات المستخدمين')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="alert text-white text-center fw-bold bg-dark mb-0">
            <h4 class="mb-0">علاقات المستخدمين</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>الاسم</th>
                            <th>البريد</th>
                            <th>الدور</th>
                            <th>عدد الصفحات</th>
                            <th>عدد البنود</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name_ar ?: $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role }}</td>
                                <td>{{ $user->notes_count }}</td>
                                <td>{{ $user->transactions_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">لا يوجد مستخدمون بعد</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
