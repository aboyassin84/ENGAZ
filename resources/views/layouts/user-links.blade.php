@if(auth()->user()->isAdmin())
<a href="{{ route('admin.projects.index') }}" class="menu-item">@include('layouts.icon', ['name' => 'projects']) إدارة المشاريع</a>
<a href="{{ route('admin.expense-types.index') }}" class="menu-item">@include('layouts.icon', ['name' => 'tag']) التصنيفات</a>
<a href="{{ route('users.index') }}" class="menu-item">@include('layouts.icon', ['name' => 'users']) المستخدمون</a>
<a href="{{ route('register') }}" class="menu-item">@include('layouts.icon', ['name' => 'user-add']) إضافة مستخدم</a>
<a href="{{ route('permissions.index') }}" class="menu-item">@include('layouts.icon', ['name' => 'key']) الصلاحيات</a>
@endif
<a href="{{ route('profile.edit') }}" class="menu-item">@include('layouts.icon', ['name' => 'user']) الملف الشخصي</a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="menu-item out">@include('layouts.icon', ['name' => 'logout']) تسجيل الخروج</button>
</form>
