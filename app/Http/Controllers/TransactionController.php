<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\TransactionImage;
use App\Models\ExpenseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function store(Request $request, Note $note)
    {
        // ✅ التحقق من ملكية الصفحة
        if ($note->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه الصفحة ليست مملوكة لك.'
            ], 403);
        }
        
        try {
            $request->validate([
                'amount' => 'required|numeric|min:0.01',
                'description' => 'required|string',
                'project_id' => 'nullable|exists:projects,id',
                'expense_type_id' => $this->expenseTypeRule(),
                'date' => 'required|date',
                'notes' => 'nullable|string',
                'account_owner' => 'nullable|string|max:255',
                'images' => 'nullable|array',
                'images.*' => 'file|mimes:jpeg,png,jpg,gif,webp,bmp,avif|max:5120',
            ], ['expense_type_id.in' => 'هذا التصنيف غير متاح لك.']);
            
            DB::beginTransaction();

            // قفل الصفحة حتى لا يُصرف نفس الرصيد مرتين في نفس اللحظة
            $note = Note::whereKey($note->id)->lockForUpdate()->firstOrFail();

            if (round((float) $request->amount, 2) > round((float) $note->remaining_amount, 2)) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'المبلغ أكبر من المتبقي! استخدم خاصية الترحيل.'
                ], 422);
            }
            
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'note_id' => $note->id,
                'project_id' => $request->project_id,
                'expense_type_id' => $request->expense_type_id,
                'amount' => $request->amount,
                'description' => $request->description,
                'date' => $request->date,
                'notes' => $request->notes,
                'account_owner' => $request->account_owner,
            ]);
            
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('transactions', 'public');
                    TransactionImage::create([
                        'user_id' => auth()->id(),
                        'transaction_id' => $transaction->id,
                        'image_path' => $path,
                        'order' => $index,
                    ]);
                }
            }
            
            $note->deductAmount($request->amount);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'تم إضافة البند بنجاح',
                'transaction' => [
                    'id' => $transaction->id,
                    'amount' => number_format($transaction->amount, 2),
                    'description' => $transaction->description,
                    'project_name' => $transaction->project?->name,
                    'project_id' => $transaction->project_id,
                    'expense_type_id' => $transaction->expense_type_id,
                    'expense_type' => $transaction->expenseType?->name,
                    'expense_icon' => $transaction->expenseType?->icon,
                    'expense_color' => $transaction->expenseType?->color,
                    'date' => $transaction->date->format('Y-m-d'),
                    'notes' => $transaction->notes,
                    'account_owner' => $transaction->account_owner,
                    'images_count' => $transaction->images()->count(),
                    'first_image_url' => $transaction->images()->first() ? $transaction->images()->first()->image_url : null,
                ],
                'note' => [
                    'remaining_amount' => number_format($note->remaining_amount, 2),
                    'spent_amount' => number_format($note->total_amount - $note->remaining_amount, 2),
                    'status' => $note->status,
                ],
                'carry_warning' => ($note->remaining_amount < 100 && $note->remaining_amount > 0) ? [
                    'message' => "المتبقي {$note->remaining_amount} دينار. هل تريد ترحيله؟",
                    'carry_url' => route('notes.close-and-carry', $note)
                ] : null
            ]);
            
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function update(Request $request, Transaction $transaction)
    {
        // ✅ التحقق من ملكية المعاملة
        if ($transaction->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه المعاملة ليست مملوكة لك.'
            ], 403);
        }

        try {
            $oldAmount = $transaction->amount;
            $note = $transaction->note;

            // ✅ التحقق من ملكية الصفحة المرتبطة
            if ($note->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الصفحة المرتبطة بهذه المعاملة ليست مملوكة لك.'
                ], 403);
            }

            $request->validate([
                'amount' => 'required|numeric|min:0.01',
                'description' => 'required|string',
                'project_id' => 'nullable|exists:projects,id',
                'expense_type_id' => $this->expenseTypeRule($transaction->expense_type_id),
                'date' => 'required|date',
                'account_owner' => 'nullable|string|max:255',
                'images' => 'nullable|array',
                'images.*' => 'file|mimes:jpeg,png,jpg,gif,webp,bmp,avif|max:5120',
                'deleted_images' => 'nullable|string',
            ], ['expense_type_id.in' => 'هذا التصنيف غير متاح لك.']);

            DB::beginTransaction();

            $note = Note::whereKey($note->id)->lockForUpdate()->firstOrFail();
            $available = round((float) $note->remaining_amount + (float) $oldAmount, 2);

            if (round((float) $request->amount, 2) > $available) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'المبلغ الجديد أكبر من المتاح!'
                ], 422);
            }

            $note->setRemaining($available - (float) $request->amount)->save();

            // الصور المحذوفة: من صور هذا البند فقط، والملفات تُحذف بعد نجاح الحفظ
            $deletedImagesIds = json_decode((string) $request->deleted_images, true);
            $filesToDelete = [];

            if (is_array($deletedImagesIds) && !empty($deletedImagesIds)) {
                foreach ($transaction->images()->whereIn('id', $deletedImagesIds)->get() as $image) {
                    $filesToDelete[] = $image->image_path;
                    $image->delete();
                }
            }

            // تحديث المعاملة
            $finalDescription = $request->description;

            if ($request->boolean('is_dollar')) {
                $exchangeRate = (float) $request->input('exchange_rate', 0);
                $dollarAmount = (float) $request->input('dollar_amount', $request->amount / ($exchangeRate ?: 1));
                $rateText = rtrim(rtrim(number_format($exchangeRate, 7), '0'), '.');

                // إزالة أي لاحقة دولار سابقة حتى لا تتكرر مع كل تعديل
                $finalDescription = trim(preg_replace('/\s*\(القيمة بالدولار:[^()]*\)/u', '', $request->description))
                    . ' (القيمة بالدولار: ' . number_format($dollarAmount, 2) . " بسعر صرف {$rateText})";
            }

            $transaction->update([
                'amount' => $request->amount,
                'description' => $finalDescription,
                'project_id' => $request->project_id,
                'expense_type_id' => $request->expense_type_id,
                'date' => $request->date,
                'notes' => $request->notes,
                'account_owner' => $request->account_owner,
            ]);

            // إضافة صور جديدة
            if ($request->hasFile('images')) {
                $existingCount = $transaction->images()->count();
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('transactions', 'public');
                    TransactionImage::create([
                        'user_id' => auth()->id(),
                        'transaction_id' => $transaction->id,
                        'image_path' => $path,
                        'order' => $existingCount + $index,
                    ]);
                }
            }

            DB::commit();

            Storage::disk('public')->delete($filesToDelete);

            return response()->json([
                'success' => true,
                'message' => 'تم التعديل بنجاح',
                'transaction' => [
                    'id' => $transaction->id,
                    'amount' => number_format($transaction->amount, 2),
                    'description' => $transaction->description,
                    'project_name' => $transaction->project?->name,
                    'project_id' => $transaction->project_id,
                    'expense_type_id' => $transaction->expense_type_id,
                    'expense_type' => $transaction->expenseType?->name,
                    'expense_icon' => $transaction->expenseType?->icon,
                    'expense_color' => $transaction->expenseType?->color,
                    'date' => $transaction->date->format('Y-m-d'),
                    'notes' => $transaction->notes,
                    'account_owner' => $transaction->account_owner,
                ],
                'note' => [
                    'remaining_amount' => number_format($note->remaining_amount, 2),
                    'spent_amount' => number_format($note->total_amount - $note->remaining_amount, 2),
                ]
            ]);

        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function destroy(Transaction $transaction)
    {
        // ✅ التحقق من ملكية المعاملة
        if ($transaction->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه المعاملة ليست مملوكة لك.'
            ], 403);
        }
        
        try {
            $note = $transaction->note;
            
            // ✅ التحقق من ملكية الصفحة المرتبطة
            if ($note->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ الصفحة المرتبطة بهذه المعاملة ليست مملوكة لك.'
                ], 403);
            }
            
            DB::beginTransaction();
            
            $note = Note::whereKey($note->id)->lockForUpdate()->firstOrFail();
            $note->setRemaining((float) $note->remaining_amount + (float) $transaction->amount)->save();
            
            $filesToDelete = $transaction->images->pluck('image_path')->all();
            $transaction->images()->delete();
            
            $transaction->delete();
            
            DB::commit();

            Storage::disk('public')->delete($filesToDelete);
            
            return response()->json([
                'success' => true,
                'message' => 'تم حذف البند بنجاح',
                'note' => [
                    'remaining_amount' => number_format($note->remaining_amount, 2),
                    'spent_amount' => number_format($note->total_amount - $note->remaining_amount, 2),
                ]
            ]);
            
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function validationError(ValidationException $e)
    {
        return response()->json([
            'success' => false,
            'message' => collect($e->errors())->flatten()->first(),
            'errors' => $e->errors(),
        ], 422);
    }

    /**
     * عرض صورة إيصال لصاحبها أو للمدير فقط.
     */
    public function showImage(TransactionImage $image)
    {
        $ownerId = $image->transaction?->user_id ?? $image->user_id;
        abort_unless($ownerId === auth()->id() || auth()->user()->isAdmin(), 403);
        abort_unless(Storage::disk('public')->exists($image->image_path), 404);

        return Storage::disk('public')->response($image->image_path, null, [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    public function getTransactionImages(Transaction $transaction)
    {
        // ✅ صاحب المعاملة أو المدير
        if ($transaction->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه المعاملة ليست مملوكة لك.'
            ], 403);
        }
        
        $images = $transaction->images()->orderBy('order', 'asc')->get();
        
        return response()->json([
            'success' => true,
            'images' => $images->map(function($img) {
                return [
                    'id' => $img->id,
                    'url' => $img->image_url,
                    'path' => $img->image_path,
                ];
            }),
        ]);
    }

    public function getNoteData(Note $note)
    {
        // ✅ التحقق من ملكية الصفحة
        if ($note->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ هذه الصفحة ليست مملوكة لك.'
            ], 403);
        }
        
        $transactions = $note->transactions()
            ->with(['project', 'expenseType', 'images'])
            ->forUser()
            ->orderBy('date', 'asc')
            ->get();
        
        return response()->json([
            'transactions' => $transactions->map(function($t) {
                return [
                    'id' => $t->id,
                    'amount' => number_format($t->amount, 2),
                    'description' => $t->description,
                    'project_id' => $t->project_id,
                    'project_name' => $t->project?->name,
                    'expense_type_id' => $t->expense_type_id,
                    'expense_type' => $t->expenseType?->name,
                    'expense_icon' => $t->expenseType?->icon,
                    'expense_color' => $t->expenseType?->color,
                    'date' => $t->date->format('Y-m-d'),
                    'notes' => $t->notes,
                    'account_owner' => $t->account_owner,
                    'images' => $t->images->map(function($img) {
                        return [
                            'id' => $img->id,
                            'url' => $img->image_url,
                        ];
                    }),
                    'images_count' => $t->images->count(),
                    'first_image_url' => $t->images->first()?->image_url,
                ];
            })
        ]);
    }
    
    public function getPersonalData(Request $request)
    {
        $expenseTypeId = $request->get('expense_type_id');
        $dateFrom = $request->get('date_from', '2000-01-01');
        $dateTo = $request->get('date_to', date('Y-m-d'));
        
        $query = Transaction::with(['note', 'expenseType', 'images'])
            ->forUser()
            ->whereNotNull('expense_type_id');
        
        if ($expenseTypeId) {
            $query->where('expense_type_id', $expenseTypeId);
        }
        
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
                    'expense_type' => $t->expenseType?->name,
                    'expense_type_id' => $t->expense_type_id,
                    'expense_icon' => $t->expenseType?->icon,
                    'expense_color' => $t->expenseType?->color,
                    'account_owner' => $t->account_owner,
                    'date' => $t->date->format('Y-m-d'),
                    'notes' => $t->notes,
                    'note_id' => $t->note_id,
                    'note_title' => $t->note->title ?? '',
                    'image_url' => $t->images->first()?->image_url,
                ];
            }),
            'total_amount' => number_format($totalAmount, 2),
            'transaction_count' => $transactionCount,
        ]);
    }

    /** التصنيفات المتاحة للمستخدم، مع إبقاء تصنيف البند الحالي عند التعديل */
    private function expenseTypeRule(?int $current = null): array
    {
        $ids = ExpenseType::availableTo(auth()->user())->pluck('id')->push($current)->filter();

        return ['nullable', \Illuminate\Validation\Rule::in($ids)];
    }
}
