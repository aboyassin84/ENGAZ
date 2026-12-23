<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * projects كان VIEW على قاعدة أخرى (tzqjcipe_hpeakscoacc.branches).
 * هنا يصبح جدولاً حقيقياً داخل نفس القاعدة بنفس الأرقام، فلا تتأثر البنود المسجلة.
 */
return new class extends Migration {
    public function up(): void
    {
        $names = [];

        if (collect(Schema::getViews())->contains(fn ($view) => $view['name'] === 'projects' && $this->isCurrentSchema($view))) {
            try {
                $names = DB::table('projects')->pluck('name', 'id')->all();
            } catch (\Throwable $e) {
                // القاعدة الأصلية غير موجودة على هذا السيرفر: تُستخدم أسماء مؤقتة بالأسفل
            }
            DB::statement('DROP VIEW projects');
        }

        if (! Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        // كل رقم مشروع مستخدم في البنود يجب أن يكون له سجل
        foreach (DB::table('transactions')->whereNotNull('project_id')->distinct()->pluck('project_id') as $id) {
            $names[$id] ??= "مشروع رقم $id";
        }

        ksort($names);
        foreach ($names as $id => $name) {
            DB::table('projects')->insertOrIgnore([
                'id' => $id, 'name' => $name, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // لا رجوع: الـ VIEW القديم يعتمد على قاعدة أخرى
    }

    private function isCurrentSchema(array $view): bool
    {
        return DB::getDriverName() === 'sqlite'
            || strcasecmp((string) ($view['schema'] ?? ''), DB::getDatabaseName()) === 0;
    }
};
