@extends('layouts.app')


@section('title', 'الصلاحيات')

@section('content')
    <!-- رأس الصفحة -->
    @include('layouts.page-head', ['icon' => 'key', 'title' => 'إدارة الصلاحيات', 'text' => 'الصلاحيات الموجودة وربطها بالمستخدمين'])

    
    <div class="card-body">
        {{-- <!-- عرض رسائل النجاح -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif --}}

        <!-- إضافة صلاحية جديدة -->
        <div class="mb-5">
            <h5 class="text-primary border-bottom pb-2">{{ __('إضافة صلاحية جديدة') }}</h5>
            <form action="{{ route('permissions.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-9">
                    <input type="text" name="name" class="form-control" placeholder="{{ __('اسم الصلاحية') }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">{{ __('إضافة') }}</button>
                </div>
            </form>
        </div>

        <!-- عرض الصلاحيات الموجودة -->
        <div class="mb-5">
            <h5 class="text-primary border-bottom pb-2">{{ __('الصلاحيات الموجودة') }}</h5>
            <table class="table table-bordered table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>{{ __('رقم') }}</th>
                        <th>{{ __('اسم الصلاحية') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $index => $permission)
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $permission->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">{{ __('لا توجد صلاحيات مضافة حتى الآن.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- إدارة صلاحيات المستخدمين -->
        <div class="mb-5">
            <h5 class="text-primary border-bottom pb-2">{{ __('إدارة صلاحيات المستخدمين') }}</h5>
            <table class="table table-bordered table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>{{ __('اسم المستخدم') }}</th>
                        <th>{{ __('الصلاحيات') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($users as $user)
                        <tr >
                            <!-- اسم المستخدم -->
                            <td class="align-middle">{{ $user->name }}</td>
                            <!-- قائمة الصلاحيات -->
                            <td >
                                <form action="{{ route('permissions.update-user', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($permissions as $permission)
                                            <div class="form-check">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                    class="form-check-input"
                                                    id="permission_{{ $user->id }}_{{ $permission->id }}"
                                                    {{ $user->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                    for="permission_{{ $user->id }}_{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                            </td>
                            <!-- زر حفظ التعديلات -->
                            <td class="align-middle">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-save"></i> {{ __('حفظ التعديلات') }}
                                </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
