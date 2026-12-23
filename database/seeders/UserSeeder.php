<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Project;
use App\Models\Category;




class UserSeeder extends Seeder
{
    public function run()
    {
        // بيانات الأدمن الأول من .env وليست في الكود
        $password = env('ADMIN_PASSWORD') ?: throw new \RuntimeException('اكتب ADMIN_PASSWORD في ملف .env قبل تشغيل الـ seeder.');

        // إنشاء المستخدم الأول مع الصلاحيات
        $user = User::create([
            'name' => 'Aboyassin',
            'email' => env('ADMIN_EMAIL', 'admin@example.com'),
            'password' => Hash::make($password),
            'status' => 'active',
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // إنشاء الصلاحيات
        $permissions = ['منظومة', 'عرض التكلفة', 'تعديل', 'حذف'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // منح المستخدم الأول جميع الصلاحيات
        $allPermissions = Permission::pluck('id');
        $user->permissions()->sync($allPermissions);

       


        $categories = [
            'الملفات الإدارية',
            'الموارد البشرية',
            'العقود والاتفاقيات',
            'التقارير السنوية',
            'المراسلات الرسمية',
            'الدراسات والتقارير',
            'المشاريع المنجزة',
            'الوثائق القانونية',
            'محاضر الاجتماعات',
            'الخطط الاستراتيجية',
        ];
        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'parent_id' => null,
            ]);
        }

      
    }
}