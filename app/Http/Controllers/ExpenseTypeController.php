<?php

namespace App\Http\Controllers;

use App\Models\ExpenseType;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ExpenseTypeController extends Controller
{
    private const ICONS = ['🏷️', '👤', '💰', '🏦', '🚗', '⛽', '✈️', '🏨', '🏠', '🍽️', '🥩', '🏥', '💊', '🤲', '🎓', '📱', '💡', '🧾', '🛠️', '📦', '👷', '🎁'];

    private const MESSAGES = [
        'unique' => 'يوجد تصنيف بهذا الاسم.',
        'types.*.name.distinct' => 'يوجد تصنيفان بنفس الاسم.',
        'types.*.name.required' => 'اسم التصنيف لا يمكن أن يكون فارغًا.',
        'not_regex' => 'النص لا يقبل الرمزين < و >.',
    ];

    public function index()
    {
        $types = ExpenseType::withCount('transactions')
            ->withSum('transactions', 'amount')
            ->orderByDesc('is_active')
            ->orderByDesc('transactions_count')
            ->orderBy('name')
            ->get();

        $icons = collect(self::ICONS)->merge($types->pluck('icon'))->filter()->unique()->values();

        return view('expense-types-manage', compact('types', 'icons'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|not_regex:/[<>]/|unique:expense_types,name',
            'icon' => 'required|string|max:16|not_regex:/[<>]/',
            'color' => 'required|hex_color',
        ], self::MESSAGES);

        ExpenseType::create($data + ['is_active' => true]);

        return redirect()->route('admin.expense-types.index')->with('success', 'تم إضافة التصنيف "' . $data['name'] . '".');
    }

    /** حفظ كل التصنيفات مرة واحدة */
    public function update(Request $request)
    {
        $rows = $request->validate([
            'types' => 'required|array',
            'types.*.name' => 'required|string|max:255|distinct|not_regex:/[<>]/',
            'types.*.icon' => 'required|string|max:16|not_regex:/[<>]/',
            'types.*.color' => 'required|hex_color',
            'types.*.is_active' => 'required|boolean',
            'types.*.admin_only' => 'required|boolean',
        ], self::MESSAGES)['types'];

        try {
            $changed = DB::transaction(function () use ($rows) {
                $dirty = ExpenseType::whereIn('id', array_keys($rows))->get()
                    ->each(function ($type) use ($rows) {
                        $row = $rows[$type->id];
                        $type->fill(Arr::except($row, 'admin_only'));
                        if ((bool) $row['admin_only'] !== $type->isRestricted()) {
                            $type->user_ids = $row['admin_only'] ? [auth()->id()] : null;
                        }
                    })
                    ->filter->isDirty();

                // أسماء مؤقتة أولاً حتى ينجح تبديل اسمين ببعض
                foreach ($dirty->filter->isDirty('name') as $type) {
                    DB::table('expense_types')->where('id', $type->id)->update(['name' => "__tmp_{$type->id}"]);
                }
                $dirty->each->save();

                return $dirty->count();
            });
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors(['types' => 'يوجد تصنيفان بنفس الاسم.']);
        }

        return redirect()->route('admin.expense-types.index')
            ->with('success', $changed ? "تم حفظ $changed من التصنيفات." : 'لا توجد تغييرات للحفظ.');
    }

    public function destroy(ExpenseType $expenseType)
    {
        if ($expenseType->transactions()->exists()) {
            return back()->with('error', 'لا يمكن حذف تصنيف مسجل عليه بنود. يمكنك إخفاؤه بدلاً من ذلك.');
        }
        $expenseType->delete();

        return redirect()->route('admin.expense-types.index')->with('success', 'تم حذف التصنيف.');
    }
}
