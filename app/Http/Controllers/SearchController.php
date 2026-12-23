<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Project;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }
        
        $amountQuery = str_replace([',', ' ', '٬'], '', trim($query));
        $amountQuery = str_replace('٫', '.', $amountQuery);
        $isExactAmount = preg_match('/^\d+(\.\d{1,2})?$/', $amountQuery) === 1;

        $isAdminSearch = auth()->user()->isAdmin();

        $transactionsQuery = Transaction::with(['project', 'note', 'user', 'expenseType']);

        if (!$isAdminSearch) {
            $transactionsQuery->forUser();
        }

        $transactions = $transactionsQuery
            ->where(function($q) use ($query, $amountQuery, $isExactAmount, $isAdminSearch) {
                $q->where('description', 'like', "%{$query}%")
                  ->orWhere('account_owner', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('project', function($p) use ($query) {
                      $p->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('expenseType', function($e) use ($query) {
                      $e->where('name', 'like', "%{$query}%");
                  });

                if ($isAdminSearch) {
                    $q->orWhereHas('user', function($u) use ($query) {
                        $u->where('name', 'like', "%{$query}%")
                          ->orWhere('name_ar', 'like', "%{$query}%");
                    });
                }

                if ($isExactAmount) {
                    $q->orWhere('amount', $amountQuery);
                } else {
                    $q->orWhere('amount', 'like', "%{$query}%");
                }
            })
            ->orderBy('date', 'desc')
            ->get();
            
        $totalAmount = $transactions->sum('amount');
         
        $results = $transactions->map(function($t) use ($isAdminSearch) {
            return [
                'id' => $t->id,
                'description' => $t->description,
                'account_owner' => $t->account_owner,
                'amount' => number_format($t->amount, 2),
                'project' => $t->project ? $t->project->name : null,
                'date' => $t->date->format('Y-m-d'),
                'note_title' => $t->note ? $t->note->title : 'بدون عنوان',
                'note_id' => $t->note_id,
                'expense_type' => $t->expenseType ? $t->expenseType->name : ($t->expense_type ?: null),
                'notes' => $t->notes,
                'user_name' => $isAdminSearch
                    ? ($t->user ? ($t->user->name_ar ?: $t->user->name) : null)
                    : null,
            ];
        });
        
        return response()->json([
            'count' => $transactions->count(),
            'total' => number_format($totalAmount, 2),
            'scope' => $isAdminSearch ? 'all' : 'own',
            'results' => $results,
        ]);
    }
    
    public function projectSummary(Project $project)
    {
        // ✅ التحقق من وجود معاملات للمستخدم الحالي في هذا المشروع
        $hasAccess = Transaction::forUser()
            ->where('project_id', $project->id)
            ->exists();
        
        if (!$hasAccess) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذا المشروع ليس مملوكاً لك أو لا توجد معاملات لك فيه.'
            ], 403);
        }
        
        $transactions = $project->transactions()
            ->with('note')
            ->forUser()
            ->orderBy('date', 'desc')
            ->get();
            
        $total = $transactions->sum('amount');
        
        return response()->json([
            'success' => true,
            'total' => number_format($total, 2),
            'count' => $transactions->count(),
            'transactions' => $transactions->map(function($t) {
                return [
                    'description' => $t->description,
                    'amount' => number_format($t->amount, 2),
                    'date' => $t->date->format('Y-m-d'),
                    'note' => $t->note ? $t->note->title : 'بدون عنوان',
                ];
            }),
        ]);
    }
}