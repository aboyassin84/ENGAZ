<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\ExpenseType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UncategorizedController extends Controller
{
    // ❌ لا يوجد __construct هنا — السبب: auth() لم تُحمَّل بعد

    /**
     * عرض الصفحة الرئيسية
     */
    public function index()
    {
        $this->ensureDeveloper();

        $users = User::where('id', '!=', 1)->orderBy('name_ar')->get();
        $projects = Project::orderBy('name')->get();
        $expenseTypes = ExpenseType::where('is_active', true)->orderBy('name')->get();

        return view('uncategorized', compact('users', 'projects', 'expenseTypes'));
    }

    /**
     * عدد غير المصنف لكل مستخدم
     */
    public function getCounts()
    {
        $this->ensureDeveloper();
        $userCounts = Transaction::whereNull('project_id')
            ->whereNull('expense_type_id')
            ->select('user_id', DB::raw('COUNT(*) as count'))
            ->groupBy('user_id')
            ->pluck('count', 'user_id');

        return response()->json([
            'user_counts' => $userCounts,
        ]);
    }

    /**
     * جلب صفحات مستخدم معين مع عدد غير المصنف لكل صفحة
     */
    public function getNotes(Request $request)
    {
        $this->ensureDeveloper();
        $userId = $request->get('user_id');

        if (!$userId) {
            return response()->json(['notes' => []]);
        }

        $notes = Note::where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->get(['id', 'title', 'serial_number']);

        $noteCounts = Transaction::whereNull('project_id')
            ->whereNull('expense_type_id')
            ->where('user_id', $userId)
            ->select('note_id', DB::raw('COUNT(*) as count'))
            ->groupBy('note_id')
            ->pluck('count', 'note_id');

        $notes = $notes->map(function ($note) use ($noteCounts) {
            return [
                'id' => $note->id,
                'title' => $note->title,
                'serial_number' => $note->serial_number,
                'uncat_count' => $noteCounts[$note->id] ?? 0,
            ];
        });

        return response()->json(['notes' => $notes]);
    }

    /**
     * جلب القيود غير المصنفة مع الفلاتر
     */
    public function getData(Request $request)
    {
        $this->ensureDeveloper();
        $userId = $request->get('user_id');
        $noteId = $request->get('note_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $search = $request->get('q');

        $query = Transaction::with(['user', 'note', 'images'])
            ->whereNull('project_id')
            ->whereNull('expense_type_id');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($noteId) {
            $query->where('note_id', $noteId);
        }

        if ($dateFrom) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('date', '<=', $dateTo);
        }

        if ($search && strlen($search) >= 2) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('account_owner', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhere('amount', 'like', "%{$search}%")
                  ->orWhereHas('note', function ($note) use ($search) {
                      $note->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->orderBy('date', 'desc')
                              ->orderBy('id', 'desc')
                              ->get();

        $totalAmount = $transactions->sum('amount');
        $count = $transactions->count();

        return response()->json([
            'transactions' => $transactions->map(function ($t) {
                return [
                    'id' => $t->id,
                    'amount' => number_format($t->amount, 2),
                    'amount_raw' => $t->amount,
                    'description' => $t->description,
                    'date' => $t->date->format('Y-m-d'),
                    'notes' => $t->notes,
                    'account_owner' => $t->account_owner,
                    'user_id' => $t->user_id,
                    'user_name' => $t->user->name_ar ?? 'غير معروف',
                    'note_id' => $t->note_id,
                    'note_title' => $t->note->title ?? 'بدون عنوان',
                    'first_image_url' => $t->images->first()?->image_url,
                ];
            }),
            'total_amount' => number_format($totalAmount, 2),
            'count' => $count,
        ]);
    }

    /**
     * تعيين مشروع لقيد
     */
    public function assignProject(Request $request, Transaction $transaction)
    {
        $this->ensureDeveloper();
        $request->validate([
            'project_id' => 'required|exists:projects,id',
        ]);

        try {
            $transaction->update([
                'project_id' => $request->project_id,
                'expense_type_id' => null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تعيين المشروع بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * تعيين نوع مصروف لقيد
     */
    public function assignExpenseType(Request $request, Transaction $transaction)
    {
        $this->ensureDeveloper();
        $request->validate([
            'expense_type_id' => 'required|exists:expense_types,id',
        ]);

        try {
            $transaction->update([
                'expense_type_id' => $request->expense_type_id,
                'project_id' => null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تعيين نوع المصروف بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * تحديث ملاحظات القيد
     */
    public function updateNotes(Request $request, Transaction $transaction)
    {
        $this->ensureDeveloper();
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $oldNotes = $transaction->notes;
            $transaction->update([
                'notes' => $request->notes,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الملاحظات بنجاح',
                'old_notes' => $oldNotes,
                'new_notes' => $request->notes,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * إزالة التصنيف
     */
    public function removeClassification(Transaction $transaction)
    {
        $this->ensureDeveloper();
        try {
            $transaction->update([
                'project_id' => null,
                'expense_type_id' => null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء التصنيف بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function ensureDeveloper(): void
    {
        if (!auth()->check() || auth()->id() !== 1) {
            abort(403, 'غير مصرح لك بدخول هذه الصفحة');
        }
    }
}