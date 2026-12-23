<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PermissionController extends Controller
{
    // عرض صفحة إضافة الصلاحيات وربطها
    public function index()
    {
        $permissions = Permission::all();
        $users = User::all();
        return view('permissions', compact('permissions', 'users'));
    }

    // إضافة صلاحية جديدة
    public function store(Request $request)
    {
        // تخصيص رسائل التحقق
        $messages = [
                'name.required' => 'الاسم مطلوب.',
                'name.unique' => 'هذا الاسم مستخدم بالفعل.',
            ];

        $request->validate([
            'name' => 'required|unique:permissions,name',
        ], $messages);

        // إنشاء الصلاحية
        Permission::create(['name' => $request->name]);

        // إضافة رسالة النجاح إلى الجلسة
        return redirect()->route('permissions.index')
        ->with('success', 'تمت إضافة الصلاحية بنجاح.');
    }


    // ربط المستخدمين بالصلاحيات
    public function assign(Request $request)
    {
        $messages = [
            'user_id.required' => 'معرّف المستخدم مطلوب.',
            'user_id.exists' => 'المستخدم غير موجود.',
            'permissions.required' => 'يجب اختيار صلاحيات.',
            'permissions.array' => 'صيغة الصلاحيات غير صحيحة.',
        ];

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permissions' => 'required|array',
        ], $messages);

        $user = User::findOrFail($request->user_id);
        $user->permissions()->sync($request->permissions);

        // إضافة رسالة النجاح إلى الجلسة
        return redirect()->route('permissions.index')
        ->with('success', 'تمت إضافة الصلاحيات للمستخدم بنجاح.');
    }


    // تحديث صلاحيات المستخدم
    public function updateUserPermissions(Request $request, User $user)
    {
        $messages = [
            'permissions.array' => 'صيغة الصلاحيات غير صحيحة.',
            'permissions.*.exists' => 'إحدى الصلاحيات غير موجودة.',
        ];

        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ], $messages);

        $user->permissions()->sync($request->permissions);

        // إضافة رسالة النجاح إلى الجلسة
        return redirect()->route('permissions.index')
            ->with('success', 'تم تحديث صلاحيات المستخدم بنجاح.');
    }

}