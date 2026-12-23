@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')

<div class="container">
    <div class="col-lg-12 col-md-10 mx-auto">
        <div class="card shadow-sm">
            <div class="alert text-white text-center fw-bold bg-dark">
                <h4 class="mb-0">👤 إدارة المستخدمين</h4>
            </div>
            <div class="card-body">

                {{-- رسائل النجاح والخطأ --}}


                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>⚠ {{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- جدول المستخدمين -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center DataTable">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>الحالة</th>
                                <th>إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                            @if ($user->id != 1)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <form action="{{ route('users.updateStatus', $user->id) }}" method="POST">
                                            @csrf
                                            <select name="status" class="form-select">
                                                <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>نشط</option>
                                                <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                                            </select>
                                    </td>
                                    <td>
                                            <button type="submit" class="btn btn-sm btn-primary">تحديث</button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
