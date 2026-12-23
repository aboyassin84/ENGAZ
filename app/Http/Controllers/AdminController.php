<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Note;
use App\Models\Project;
use App\Models\ExpenseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function usersReport(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'غير مصرح لك بدخول هذه الصفحة');
        }
    
        $users = User::where('id', '!=', 1)->get();
        $projects = Project::all();
        $expenseTypes = ExpenseType::all();

        return view('users-report', compact('users', 'projects', 'expenseTypes'));
    }
    
    public function getUsersData(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'غير مصرح لك بدخول هذه الصفحة');
        }

        $userIds = $request->get('user_ids', []);
        $query = $request->get('q', '');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $projectIds = $request->get('project_ids', []);
        $expenseTypeIds = $request->get('expense_type_ids', []);
        
        if (empty($userIds)) {
            return response()->json([
                'transactions' => [],
                'total_amount' => 0,
                'total_amount_all' => 0,
                'transaction_count' => 0,
                'users_count' => 0,
                'notes_count' => 0,
                'total_original' => 0,
                'user_remaining' => 0,
                'total_by_project' => [],
                'total_by_expense_type' => [],
            ]);
        }
        
        // ===== 1. حساب الإجمالي العام =====
        $baseQuery = Transaction::with(['user', 'note', 'project', 'expenseType', 'images'])
            ->whereIn('user_id', $userIds);
        
        if ($dateFrom && $dateTo) {
            $baseQuery->whereDate('date', '>=', $dateFrom)
                      ->whereDate('date', '<=', $dateTo);
        }
        
        $totalAmountAll = $baseQuery->sum('amount');
        $transactionCountAll = $baseQuery->count();
        
        // ===== 2. إحصائيات المشاريع من البيانات الكاملة =====
        $allTransactions = $baseQuery->get();
        $totalByProjectFull = $allTransactions
            ->whereNotNull('project_id')
            ->groupBy('project_id')
            ->map(function($items) {
                return [
                    'project_name' => $items->first()->project->name ?? 'بدون مشروع',
                    'total' => $items->sum('amount'),
                    'count' => $items->count()
                ];
            })
            ->sortByDesc('total')
            ->values();
        
        // ===== 3. إحصائيات المصروفات من البيانات الكاملة =====
        $totalByExpenseTypeFull = $allTransactions
            ->whereNotNull('expense_type_id')
            ->groupBy('expense_type_id')
            ->map(function($items) {
                $expenseType = $items->first()->expenseType;
                return [
                    'expense_type' => $expenseType->name ?? 'غير معروف',
                    'expense_type_id' => $items->first()->expense_type_id,
                    'icon' => $expenseType->icon ?? '🏷️',
                    'color' => $expenseType->color ?? '#6366f1',
                    'total' => $items->sum('amount'),
                    'count' => $items->count()
                ];
            })
            ->sortByDesc('total')
            ->values();
        
        // ===== 4. حساب الإجمالي المفلتر =====
        $transactionsQuery = Transaction::with(['user', 'note', 'project', 'expenseType', 'images'])
            ->whereIn('user_id', $userIds);
        
        if ($dateFrom && $dateTo) {
            $transactionsQuery->whereDate('date', '>=', $dateFrom)
                              ->whereDate('date', '<=', $dateTo);
        }
        
        if (!empty($projectIds)) {
            $transactionsQuery->whereIn('project_id', $projectIds);
        }
        
        if (!empty($expenseTypeIds)) {
            $transactionsQuery->whereIn('expense_type_id', $expenseTypeIds);
        }
        
        if (!empty($query) && strlen($query) >= 2) {
            $amountQuery = str_replace([',', ' ', '٬'], '', trim($query));
            $amountQuery = str_replace('٫', '.', $amountQuery);
            $isExactAmount = preg_match('/^\d+(\.\d{1,2})?$/', $amountQuery) === 1;

            $transactionsQuery->where(function($q) use ($query, $amountQuery, $isExactAmount) {
                $q->where('description', 'like', "%{$query}%")
                  ->orWhere('account_owner', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('project', function($p) use ($query) {
                      $p->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('expenseType', function($e) use ($query) {
                      $e->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('user', function($u) use ($query) {
                      $u->where('name', 'like', "%{$query}%");
                  });

                if ($isExactAmount) {
                    $q->orWhere('amount', $amountQuery);
                } else {
                    $q->orWhere('amount', 'like', "%{$query}%");
                }
            });
        }
        
        $transactions = $transactionsQuery->orderBy('date', 'desc')
                                          ->orderBy('id', 'desc')
                                          ->get();
        
        $totalAmount = $transactions->sum('amount');
        $transactionCount = $transactions->count();
        
        // ===== 5. إحصائيات إضافية =====
        $userIdsInTransactions = $transactions->pluck('user_id')->unique();
        $usersCount = $userIdsInTransactions->count();
        $notesCount = Note::whereIn('user_id', $userIds)->count();
        
        // ===== 6. حساب المبلغ الأصلي والمتبقي =====
        $notesTotal = Note::whereIn('user_id', $userIds)->sum('total_amount');
        $notesTransferred = Note::whereIn('user_id', $userIds)->sum('transferred_amount');
        $totalOriginal = $notesTotal - $notesTransferred;
        $userRemaining = $totalOriginal - $totalAmountAll;
        
        // ===== 7. إحصائيات حسب المشروع والمصروف من البيانات المفلترة =====
        $totalByProject = $transactions->whereNotNull('project_id')
            ->groupBy('project_id')
            ->map(function($items) {
                return [
                    'project_name' => $items->first()->project->name ?? 'بدون مشروع',
                    'total' => $items->sum('amount'),
                    'count' => $items->count()
                ];
            })
            ->sortByDesc('total')
            ->values();
        
        $totalByExpenseType = $transactions->whereNotNull('expense_type_id')
            ->groupBy('expense_type_id')
            ->map(function($items) {
                $expenseType = $items->first()->expenseType;
                return [
                    'expense_type' => $expenseType->name ?? 'غير معروف',
                    'expense_type_id' => $items->first()->expense_type_id,
                    'icon' => $expenseType->icon ?? '🏷️',
                    'color' => $expenseType->color ?? '#6366f1',
                    'total' => $items->sum('amount'),
                    'count' => $items->count()
                ];
            })
            ->sortByDesc('total')
            ->values();
        
        return response()->json([
            'transactions' => $transactions->map(function($t) {
                return [
                    'id' => $t->id,
                    'amount' => number_format($t->amount, 2),
                    'description' => $t->description,
                    'date' => $t->date->format('Y-m-d'),
                    'notes' => $t->notes,
                    'account_owner' => $t->account_owner,
                    'project_name' => $t->project ? $t->project->name : null,
                    'project_id' => $t->project_id,
                    'expense_type' => $t->expenseType ? $t->expenseType->name : null,
                    'expense_type_id' => $t->expense_type_id,
                    'expense_icon' => $t->expenseType ? $t->expenseType->icon : null,
                    'expense_color' => $t->expenseType ? $t->expenseType->color : null,
                    'note_title' => $t->note ? $t->note->title : 'بدون عنوان',
                    'note_id' => $t->note_id,
                    'user_name' => $t->user ? $t->user->name_ar : 'مستخدم غير معروف',
                    'user_id' => $t->user_id,
                    'first_image_url' => $t->images->first()?->image_url,
                ];
            }),
            'total_amount' => number_format($totalAmount, 2),
            'total_amount_all' => number_format($totalAmountAll, 2),
            'transaction_count' => $transactionCount,
            'transaction_count_all' => $transactionCountAll,
            'users_count' => $usersCount,
            'notes_count' => $notesCount,
            'total_original' => number_format($totalOriginal, 2),
            'user_remaining' => number_format($userRemaining, 2),
            'total_by_project' => $totalByProject,
            'total_by_expense_type' => $totalByExpenseType,
            'total_by_project_full' => $totalByProjectFull,
            'total_by_expense_type_full' => $totalByExpenseTypeFull,
        ]);
    }
}