<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use App\Models\Transaction;
use App\Imports\TransactionsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportController extends Controller
{
    /**
     * عرض صفحة استيراد البيانات
     */
    public function showImportForm()
    {
        // ✅ حماية: التأكد من أن المستخدم هو المالك (ID = 1)
        if (auth()->id() !== 1) {
            abort(403, '⚠️ هذه الصفحة مخصصة للمالك فقط.');
        }

        // ✅ تحسين الذاكرة: جلب المستخدمين بالأعمدة المطلوبة فقط لتجنب تحميل بيانات ضخمة
        $users = User::where('id', '!=', 1)->select('id', 'name')->get();
        $notes = [];
        
        return view('import.transactions', compact('users', 'notes'));
    }

    /**
     * جلب الصفحات (Notes) الخاصة بمستخدم معين عبر AJAX
     */
    public function getNotesByUser(Request $request)
    {
        if (auth()->id() !== 1) {
            return response()->json(['error' => 'غير مصرح'], 403);
        }

        $userId = $request->get('user_id');
        
        if (!$userId) {
            return response()->json(['notes' => []]);
        }
        
        // ✅ تحسين: جلب الأعمدة الضرورية فقط لترتيب أسرع واستهلاك أقل للذاكرة
        $notes = Note::where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->get(['id', 'title', 'serial_number', 'remaining_amount', 'total_amount']);
        
        return response()->json(['notes' => $notes]);
    }

    /**
     * معالجة ملف الإكسيل واستيراد البيانات
     */
    public function importTransactions(Request $request)
    {
        // ✅ زيادة حدود الذاكرة ووقت التنفيذ بشكل آمن وكافٍ للملفات المتوسطة
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', '600'); // 10 دقائق

        // ✅ التحقق من صحة البيانات المرسلة
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // الحد الأقصى 10 ميجابايت
            'note_id' => 'required|exists:notes,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $note = Note::findOrFail($request->note_id);
        $targetUser = User::findOrFail($request->user_id);

        // ✅ التحقق الأمني: التأكد من أن الصفحة مملوكة للمستخدم المختار
        if ($note->user_id !== $targetUser->id) {
            return redirect()->route('import.show')
                ->with('error', '⚠️ الصفحة المختارة ليست مملوكة للمستخدم المختار.');
        }

        try {
            // ✅ بدء معاملة قاعدة بيانات لضمان سلامة البيانات (All or Nothing)
            DB::beginTransaction();

            // 1. عدد المعاملات قبل الاستيراد
            $countBefore = Transaction::where('note_id', $note->id)
                ->where('user_id', $targetUser->id)
                ->count();

            // 2. تنفيذ عملية الاستيراد
            $import = new TransactionsImport($note->id, $targetUser->id);
            Excel::import($import, $request->file('file'));

            // 3. عدد المعاملات بعد الاستيراد
            $countAfter = Transaction::where('note_id', $note->id)
                ->where('user_id', $targetUser->id)
                ->count();

            $totalImportedRows = $countAfter - $countBefore;

            // 4. جلب الملخص والأخطاء من كلاس الاستيراد (المُحسّن لتوفير الذاكرة)
            $summary = $import->getSummary();
            $errors = $import->getErrors();

            // 5. تحديث رصيد الصفحة المتبقي بناءً على إجمالي المبالغ
            $totalImported = Transaction::where('note_id', $note->id)
                ->where('user_id', $targetUser->id)
                ->sum('amount');

            $note->remaining_amount = max(0, round($note->total_amount - $note->transferred_amount - $totalImported, 2));
            
            // إذا أصبح الرصيد صفراً والصفحة مفتوحة، نغلقها تلقائياً
            if ($note->remaining_amount == 0 && $note->status == 'open') {
                $note->status = 'closed';
            }
            $note->save();

            // ✅ تأكيد المعاملة وحفظ البيانات في قاعدة البيانات
            DB::commit();

            // ✅ بناء رسالة النجاح للمستخدم
            $message = "✅ تم استيراد {$totalImportedRows} بند بنجاح للمستخدم: {$targetUser->name}.";

            if ($summary['skipped'] > 0) {
                $message .= " (تم تجاهل {$summary['skipped']} صف فارغ تلقائياً).";
            }

            if (count($errors) > 0) {
                $message .= " ⚠️ يوجد " . count($errors) . " أخطاء في البيانات (تم عرض أول 20 خطأ فقط).";
                
                // ✅ تخزين الأخطاء في الجلسة (محدودة بـ 20 خطأ فقط لحماية ذاكرة الخادم والـ Session)
                session()->flash('import_errors', $errors);
            }

            return redirect()->route('import.show')->with('success', $message);

        } catch (\Exception $e) {
            // ✅ التراجع عن جميع التغييرات في حال حدوث أي خطأ
            DB::rollBack();

            // ✅ تسجيل الخطأ في ملف الـ Log للمراجعة التقنية لاحقاً
            Log::error('Import Transactions Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'note_id' => $note->id,
                'user_id' => $targetUser->id
            ]);

            return redirect()->route('import.show')
                ->with('error', '❌ حدث خطأ أثناء الاستيراد: ' . $e->getMessage());
        }
    }
}