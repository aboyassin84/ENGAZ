<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\NoteTransfer;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\ExpenseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NoteController extends Controller
{
    public function index()
    {
        $notesQuery = Note::with('transactions.project')
            ->forUser()
            ->orderBy('id', 'desc');

        if (NoteTransfer::tableReady()) {
            $notesQuery->with(['incomingTransfers', 'outgoingTransfers']);
        }

        $notes = $notesQuery->get();
        
        $totalNotesAmount = $notes->sum('total_amount') - $notes->sum('transferred_amount');
        $totalExpenses = Transaction::forUser()->sum('amount');
        $totalRemaining = $totalNotesAmount - $totalExpenses;
        $totalTransferred = $notes->sum('transferred_amount');
        $totalReceived = $notes->sum('received_amount');
        
        return view('notes.index', compact(
            'notes', 
            'totalNotesAmount', 
            'totalExpenses', 
            'totalRemaining',
            'totalTransferred',
            'totalReceived'
        ));
    }
    
    public function create()
    {
        $carryAmount = 0;
        $carryFromNote = null;
        
        if (session()->has('carry_amount')) {
            $carryAmount = session('carry_amount');
            $carryFromNote = session('carry_from_note');
        }
        
        return view('notes.create', compact('carryAmount', 'carryFromNote'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0.01',
            'serial_number' => 'nullable|string|unique:notes',
            'date' => 'nullable|date',
        ]);
        
        $totalAmount = $request->total_amount;
        $carryAmount = session('carry_amount', 0);
        $previousNoteId = session('carry_from_note_id', null);
        
        if ($carryAmount > 0) {
            $totalAmount += $carryAmount;
        }
        
        $serialNumber = $request->serial_number;
        if (!$serialNumber) {
            $lastNote = Note::forUser()->orderBy('id', 'desc')->first();
            $lastNumber = $lastNote ? intval(preg_replace('/[^0-9]/', '', $lastNote->serial_number)) : 0;
            $serialNumber = 'S' . str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        }
        
        $note = Note::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'date' => $request->date ?? now(),
            'total_amount' => $totalAmount,
            'remaining_amount' => $totalAmount,
            'previous_note_id' => $previousNoteId,
            'carried_amount' => $carryAmount,
            'serial_number' => $serialNumber,
        ]);
        
        session()->forget(['carry_amount', 'carry_from_note', 'carry_from_note_id']);
        
        return redirect()->route('notes.show', $note)->with('success', 'تم إنشاء الصفحة بنجاح');
    }
    
    public function show(Note $note)
    {
        if ($note->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, '⚠️ هذه الصفحة ليست مملوكة لك.');
        }
        
        $projects = Project::all();
        // المتاح للاختيار، ومعه المستخدم في بنود هذه الصفحة (يظهر معطلاً حتى لا يضيع عند التعديل)
        $availableTypeIds = ExpenseType::availableTo(auth()->user())->pluck('id');
        $expenseTypes = ExpenseType::whereIn('id', $availableTypeIds)
            ->orWhereIn('id', $note->transactions()->whereNotNull('expense_type_id')->select('expense_type_id'))
            ->get();
        
        $transactionsQuery = $note->transactions()
            ->with(['project', 'expenseType', 'images'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');

        if (!auth()->user()->isAdmin()) {
            $transactionsQuery->forUser();
        }

        $transactions = $transactionsQuery->get();

        if (NoteTransfer::tableReady()) {
            $note->load([
                'incomingTransfers' => function ($query) {
                    $query->with('fromNote:id,title,serial_number')
                        ->orderBy('created_at')
                        ->orderBy('id');
                },
                'outgoingTransfers' => function ($query) {
                    $query->with('toNote:id,title,serial_number')
                        ->orderBy('created_at')
                        ->orderBy('id');
                },
            ]);
        }
        
        return view('notes.show', compact('note', 'projects', 'expenseTypes', 'availableTypeIds', 'transactions'));
    }

    public function edit(Note $note)
    {
        // ✅ التحقق من ملكية الصفحة
        if ($note->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه الصفحة ليست مملوكة لك.'
            ], 403);
        }
        
        if ($note->status !== 'open') {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تعديل صفحة مغلقة'
            ], 403);
        }
        
        return response()->json([
            'success' => true,
            'note' => [
                'id' => $note->id,
                'title' => $note->title,
                'total_amount' => $note->total_amount,
                'spent_amount' => $note->total_amount - $note->remaining_amount,
                'remaining_amount' => $note->remaining_amount,
            ]
        ]);
    }

   public function updateNote(Request $request, Note $note)
{
    // ✅ التحقق من ملكية الصفحة
    if ($note->user_id !== auth()->id()) {
        return response()->json([
            'success' => false,
            'message' => '⚠️ هذه الصفحة ليست مملوكة لك.'
        ], 403);
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'total_amount' => 'required|numeric|min:0.01',
    ]);

    if ($note->status !== 'open') {
        return response()->json([
            'success' => false,
            'message' => 'لا يمكن تعديل صفحة مغلقة'
        ], 403);
    }

    $spentAmount = $note->total_amount - $note->remaining_amount;

    if ($request->total_amount < $spentAmount) {
        return response()->json([
            'success' => false,
            'message' => '⚠️ لا يمكن أن يكون المبلغ الإجمالي أقل من المصروفات (المصروفات الحالية: ' . number_format($spentAmount, 2) . ')'
        ], 422);
    }

    $newRemaining = $request->total_amount - $spentAmount;

    $note->update([
        'title' => $request->title,
        'total_amount' => $request->total_amount,
        'remaining_amount' => $newRemaining,
    ]);

    // ✅ إرجاع JSON بدلاً من redirect
    return response()->json([
        'success' => true,
        'message' => 'تم تحديث الصفحة بنجاح',
        'note' => [
            'id' => $note->id,
            'title' => $note->title,
            'total_amount' => number_format($note->total_amount, 2),
            'remaining_amount' => number_format($note->remaining_amount, 2),
            'spent_amount' => number_format($note->total_amount - $note->remaining_amount, 2),
        ]
    ]);
}
    
    public function getData(Note $note)
    {
        if ($note->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه الصفحة ليست مملوكة لك.'
            ], 403);
        }
        
        $transactionsQuery = $note->transactions()
            ->with(['project', 'expenseType', 'images'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc');

        if (!auth()->user()->isAdmin()) {
            $transactionsQuery->forUser();
        }

        $transactions = $transactionsQuery->get();

        return response()->json([
            'note' => [
                'id' => $note->id,
                'title' => $note->title,
                'date' => $note->date ? $note->date->format('Y-m-d') : null,
                'total_amount' => number_format($note->total_amount, 2),
                'remaining_amount' => number_format($note->remaining_amount, 2),
                'spent_amount' => number_format($note->total_amount - $note->remaining_amount, 2),
                'status' => $note->status,
                'carried_amount' => number_format($note->carried_amount, 2),
            ],
            'transactions' => $transactions->map(function ($t) {
                $isDollar = false;
                $dollarAmount = null;
                $exchangeRate = null;
                $cleanDescription = $t->description;

                if (preg_match('/\(القيمة بالدولار: ([\d,]+\.?\d*) بسعر صرف ([\d,]+\.?\d*)\)/', $t->description, $matches)) {
                    $isDollar = true;
                    $dollarAmount = (float) str_replace(',', '', $matches[1]);
                    $exchangeRate = (float) str_replace(',', '', $matches[2]);

                    // السعر المحفوظ في الوصف قد يكون مقرّباً؛ المبلغ المسجل هو المرجع
                    if ($dollarAmount > 0 && abs(round($dollarAmount * $exchangeRate, 2) - (float) $t->amount) >= 0.01) {
                        $exchangeRate = round((float) $t->amount / $dollarAmount, 7);
                    }
                    $cleanDescription = trim(preg_replace('/\s*\(القيمة بالدولار:.*\)$/', '', $t->description));
                }

                return [
                    'id' => $t->id,
                    'amount' => number_format($t->amount, 2),
                    'description' => $cleanDescription,
                    'project_name' => optional($t->project)->name,
                    'project_id' => $t->project_id,
                    'date' => $t->date->format('Y-m-d'),
                    'notes' => $t->notes,
                    'expense_type' => $t->expenseType ? $t->expenseType->name : null,
                    'expense_type_id' => $t->expense_type_id,
                    'expense_icon' => $t->expenseType ? $t->expenseType->icon : null,
                    'expense_color' => $t->expenseType ? $t->expenseType->color : null,
                    'is_dollar' => $isDollar,
                    'dollar_amount' => $dollarAmount,
                    'account_owner' => $t->account_owner,
                    'exchange_rate' => $exchangeRate,
                    'images' => $t->images->map(function($img) {
                        return [
                            'id' => $img->id,
                            'url' => $img->image_url,
                        ];
                    }),
                    'images_count' => $t->images->count(),
                    'first_image_url' => $t->images->first()?->image_url,
                ];
            }),
        ]);
    }
    
    public function closeAndCarry(Note $note)
    {
        // ✅ التحقق من ملكية الصفحة
        if ($note->user_id !== auth()->id()) {
            return back()->with('error', '⚠️ هذه الصفحة ليست مملوكة لك.');
        }
        
        if ($note->remaining_amount > 0) {
            // الترحيل القديم كان يضيف المبلغ للصفحة الجديدة دون خصمه من هنا (احتساب مزدوج)
            return redirect()->route('notes.show', $note)
                ->with('warning', 'أنشئ الصفحة الجديدة أولاً، ثم استخدم زر «ترحيل المتبقي» من هذه الصفحة.');
        }
        
        return back()->with('error', 'لا يوجد مبلغ متبقي للترحيل');
    }
    
    public function analysis()
    {
        $projects = Project::withCount(['transactions' => function($query) {
            $query->forUser();
        }])->get();
        
        $expenseTypes = auth()->user()->isAdmin()
            ? ExpenseType::all()
            : ExpenseType::visibleToUser(auth()->id())
                ->orWhereIn('id', auth()->user()->transactions()->whereNotNull('expense_type_id')->select('expense_type_id'))
                ->get();
        
        return view('notes.projects', compact('projects', 'expenseTypes')); 
    }

    public function getAllTransactionsData(Request $request)
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        if (!$dateFrom || !$dateTo) {
            $dateFrom = date('Y-m-01');
            $dateTo = date('Y-m-t');
        }
        
        $query = Transaction::with(['project', 'note', 'expenseType', 'images'])
            ->forUser()
            ->whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo);
        
        $transactions = $query->orderBy('date', 'desc')
                              ->orderBy('id', 'desc')
                              ->get();
        
        $totalAmount = $transactions->sum('amount');
        $transactionCount = $transactions->count();
        
        $projectsTransactions = $transactions->filter(function($t) {
            return !is_null($t->project_id);
        });
        
        $personalTransactions = $transactions->filter(function($t) {
            return is_null($t->project_id) 
                && !is_null($t->expense_type_id);
        });
        
        $unclassifiedTransactions = $transactions->filter(function($t) {
            return is_null($t->project_id) 
                && is_null($t->expense_type_id);
        });
        
        $projectsCount = $projectsTransactions->count();
        $personalCount = $personalTransactions->count();
        $unclassifiedCount = $unclassifiedTransactions->count();
        
        $projectsTotal = $projectsTransactions->sum('amount');
        $personalTotal = $personalTransactions->sum('amount');
        $unclassifiedTotal = $unclassifiedTransactions->sum('amount');
        
        $totalByType = Transaction::forUser()
            ->whereNull('project_id')
            ->whereNotNull('expense_type_id')
            ->whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo)
            ->with('expenseType')
            ->get()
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
        
        $totalByProject = Transaction::forUser()
            ->whereNotNull('project_id')
            ->whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo)
            ->with('project')
            ->get()
            ->groupBy('project_id')
            ->map(function($items) {
                return [
                    'project_name' => $items->first()->project->name ?? 'بدون مشروع',
                    'total' => $items->sum('amount'),
                    'count' => $items->count()
                ];
            })
            ->values()
            ->sortByDesc('total')
            ->values();

        return response()->json([
            'transactions' => $transactions->map(function($t) {
                if ($t->project_id) {
                    $itemType = 'project';
                    $typeLabel = optional($t->project)->name;
                    $typeIcon = '🏗️';
                    $badgeClass = 'bg-blue-50 text-blue-600';
                } elseif ($t->expenseType) {
                    $itemType = 'personal';
                    $typeLabel = $t->expenseType->name;
                    $typeIcon = $t->expenseType->icon ?? '👤';
                    $badgeClass = 'bg-purple-50 text-purple-600';
                } else {
                    $itemType = 'unclassified';
                    $typeLabel = 'غير مصنف';
                    $typeIcon = '⚠️';
                    $badgeClass = 'bg-red-100 text-red-700';
                }
                
                return [
                    'id' => $t->id,
                    'amount' => number_format($t->amount, 2),
                    'description' => $t->description,
                    'project_name' => optional($t->project)->name,
                    'date' => $t->date->format('Y-m-d'),
                    'notes' => $t->notes,
                    'note_id' => $t->note_id,
                    'note_title' => $t->note->title ?? '',
                    'expense_type' => $t->expenseType ? $t->expenseType->name : null,
                    'expense_type_id' => $t->expense_type_id,
                    'expense_icon' => $t->expenseType ? $t->expenseType->icon : null,
                    'expense_color' => $t->expenseType ? $t->expenseType->color : null,
                    'account_owner' => $t->account_owner,
                    'first_image_url' => $t->images->first()?->image_url,
                    'item_type' => $itemType,
                    'type_label' => $typeLabel,
                    'type_icon' => $typeIcon,
                    'badge_class' => $badgeClass,
                ];
            }),
            'total_amount' => number_format($totalAmount, 2),
            'transaction_count' => $transactionCount,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'personal_count' => $personalCount,
            'projects_count' => $projectsCount,
            'unclassified_count' => $unclassifiedCount,
            'personal_total' => number_format($personalTotal, 2),
            'projects_total' => number_format($projectsTotal, 2),
            'unclassified_total' => number_format($unclassifiedTotal, 2),
            'total_by_type' => $totalByType,
            'total_by_project' => $totalByProject,
        ]);
    }
    
    public function getProjectsData(Request $request)
    {
        $projectIds = $request->get('project_ids', []);
        
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        if (!$dateFrom || !$dateTo) {
            $dateFrom = date('Y-m-01');
            $dateTo = date('Y-m-t');
        }
        
        if (empty($projectIds)) {
            return response()->json([
                'transactions' => [],
                'total_amount' => 0,
                'transaction_count' => 0,
            ]);
        }

        $query = Transaction::with(['project', 'note', 'expenseType', 'images'])
            ->forUser()
            ->whereIn('project_id', $projectIds);
        
        $query->whereDate('date', '>=', $dateFrom)
              ->whereDate('date', '<=', $dateTo);
        
        $transactions = $query->orderBy('date', 'desc')
                              ->orderBy('id', 'desc')
                              ->get();

        $totalAmount = $transactions->sum('amount');
        $transactionCount = $transactions->count();

        return response()->json([
            'transactions' => $transactions->map(function($t) {
                return [
                    'id' => $t->id,
                    'amount' => number_format($t->amount, 2),
                    'description' => $t->description,
                    'project_name' => optional($t->project)->name,
                    'date' => $t->date->format('Y-m-d'),
                    'notes' => $t->notes,
                    'note_id' => $t->note_id,
                    'note_title' => $t->note->title ?? '',
                    'account_owner' => $t->account_owner,
                    'expense_type' => $t->expenseType ? $t->expenseType->name : null,
                    'expense_icon' => $t->expenseType ? $t->expenseType->icon : null,
                    'expense_color' => $t->expenseType ? $t->expenseType->color : null,
                    'image_url' => $t->images->first()?->image_url,
                ];
            }),
            'total_amount' => number_format($totalAmount, 2),
            'transaction_count' => $transactionCount,
        ]);
    }
    
    public function getPersonalData(Request $request)
    {
        $expenseTypeId = $request->get('expense_type_id', '');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        
        if (!$dateFrom || !$dateTo) {
            $dateFrom = date('Y-m-01');
            $dateTo = date('Y-m-t');
        }
        
        $query = Transaction::with(['note', 'expenseType', 'images'])
            ->forUser()
            ->whereNotNull('expense_type_id');
        
        if (!empty($expenseTypeId)) {
            $query->where('expense_type_id', $expenseTypeId);
        }
        
        $query->whereDate('date', '>=', $dateFrom)
              ->whereDate('date', '<=', $dateTo);
        
        $transactions = $query->orderBy('date', 'desc')
                              ->orderBy('id', 'desc')
                              ->get();
        
        $totalAmount = $transactions->sum('amount');
        $transactionCount = $transactions->count();
        
        $statsByType = Transaction::forUser()
            ->whereNotNull('expense_type_id')
            ->whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo)
            ->with('expenseType')
            ->get()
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
                    'note_id' => $t->note_id,
                    'note_title' => $t->note->title ?? '',
                    'expense_type' => $t->expenseType ? $t->expenseType->name : null,
                    'expense_type_id' => $t->expense_type_id,
                    'expense_icon' => $t->expenseType ? $t->expenseType->icon : null,
                    'expense_color' => $t->expenseType ? $t->expenseType->color : null,
                    'account_owner' => $t->account_owner,
                    'image_url' => $t->images->first()?->image_url,
                ];
            }),
            'total_amount' => number_format($totalAmount, 2),
            'transaction_count' => $transactionCount,
            'stats_by_type' => $statsByType,
        ]);
    }
    
    public function showTransferForm(Note $note)
    {
        // ✅ التحقق من ملكية الصفحة المصدر
        if ($note->user_id !== auth()->id()) {
            abort(403, '⚠️ هذه الصفحة ليست مملوكة لك.');
        }
        
        $targetNotes = Note::forUser()
            ->where('id', '>', $note->id)
            ->orderBy('id', 'asc')
            ->get(['id', 'title', 'serial_number']);
        
        return view('notes.transfer', compact('note', 'targetNotes'));
    }

    public function transferBalance(Request $request, Note $fromNote, Note $toNote)
    {
        try {
            // ✅ التحقق من ملكية الصفحة المصدر
            if ($fromNote->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الصفحة المصدر ليست مملوكة لك.'
                ], 403);
            }
            
            // ✅ التحقق من ملكية الصفحة الهدف
            if ($toNote->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الصفحة الهدف ليست مملوكة لك.'
                ], 403);
            }
            
            if ($fromNote->id === $toNote->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن ترحيل الصفحة إلى نفسها.'
                ], 422);
            }
            
            DB::beginTransaction();

            $fromNote = Note::where('id', $fromNote->id)->lockForUpdate()->first();
            $toNote = Note::where('id', $toNote->id)->lockForUpdate()->first();

            if (!$fromNote || !$toNote || $fromNote->user_id !== auth()->id() || $toNote->user_id !== auth()->id()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الصفحتان يجب أن تكونا مملوكتين لك.'
                ], 403);
            }
            
            $amount = $fromNote->remaining_amount;
            
            if ($amount <= 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'لا يوجد رصيد متبقي للترحيل'
                ]);
            }

            $historyReady = NoteTransfer::tableReady();

            if ($historyReady) {
                NoteTransfer::create([
                    'user_id' => auth()->id(),
                    'from_note_id' => $fromNote->id,
                    'to_note_id' => $toNote->id,
                    'amount' => $amount,
                ]);
            }
            
            $fromNote->remaining_amount = 0;
            $fromNote->status = 'closed';
            $fromNote->transferred_to_note_id = $toNote->id;
            $fromNote->transferred_amount = $historyReady
                ? $fromNote->outgoingTransfers()->sum('amount')
                : $amount;
            $fromNote->save();
            
            $toNote->total_amount += $amount;
            $toNote->setRemaining((float) $toNote->remaining_amount + (float) $amount);
            $toNote->received_from_note_id = $fromNote->id;
            $toNote->received_amount = $historyReady
                ? $toNote->incomingTransfers()->sum('amount')
                : $amount;
            $toNote->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "تم ترحيل {$amount} دينار بنجاح إلى صفحة: {$toNote->title}"
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ]);
        }
    }
    
    public function destroy(Note $note)
    {
        try {
            // ✅ التحقق من ملكية الصفحة
            if ($note->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ هذه الصفحة ليست مملوكة لك.'
                ], 403);
            }
            
            if ($note->transactions()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف هذه الصفحة لأن بها معاملات مالية. قم بحذف جميع البنود أولاً.'
                ], 422);
            }
            
            $hasTransferHistory = NoteTransfer::tableReady() && NoteTransfer::where(function ($query) use ($note) {
                $query->where('from_note_id', $note->id)
                    ->orWhere('to_note_id', $note->id);
            })->exists();

            if ($hasTransferHistory || $note->transferred_amount > 0 || $note->received_amount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف هذه الصفحة لأن بها تحويلات (مرسلة أو مستلمة)'
                ], 422);
            }
            
            $note->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'تم حذف الصفحة بنجاح'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}