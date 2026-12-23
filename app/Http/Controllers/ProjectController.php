<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('transactions')
            ->withSum('transactions', 'amount')
            ->orderByDesc('transactions_sum_amount')
            ->orderBy('name')
            ->get();

        // المشاريع التي ما زالت باسم مؤقت: نعرض آخر بنودها ليسهل التعرف عليها
        $unnamed = $projects->filter(fn ($p) => $p->name === "مشروع رقم {$p->id}")->pluck('id');
        $hints = $unnamed->isEmpty() ? collect() : Transaction::whereIn('project_id', $unnamed)
            ->whereRaw('LENGTH(description) > 12')
            ->orderByDesc('id')
            ->get(['project_id', 'description'])
            ->groupBy('project_id')
            ->map(fn ($rows) => $rows->pluck('description')->unique()->take(3)->implode(' • '));

        return view('projects-manage', compact('projects', 'hints', 'unnamed'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255|unique:projects,name']);
        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'تم إضافة المشروع "' . $data['name'] . '".');
    }

    /** حفظ أسماء كل المشاريع مرة واحدة */
    public function update(Request $request)
    {
        $names = $request->validate([
            'names' => 'required|array',
            'names.*' => 'required|string|max:255|distinct',
        ], [
            'names.*.required' => 'اسم المشروع لا يمكن أن يكون فارغًا.',
            'names.*.distinct' => 'يوجد مشروعان بنفس الاسم.',
        ])['names'];

        $changed = 0;
        DB::transaction(function () use ($names, &$changed) {
            foreach (Project::whereIn('id', array_keys($names))->get() as $project) {
                $project->name = trim($names[$project->id]);
                if ($project->isDirty()) {
                    $project->save();
                    $changed++;
                }
            }
        });

        return redirect()->route('admin.projects.index')
            ->with('success', $changed ? "تم حفظ أسماء $changed من المشاريع." : 'لا توجد تغييرات للحفظ.');
    }

    public function destroy(Project $project)
    {
        if ($project->transactions()->exists()) {
            return back()->with('error', 'لا يمكن حذف مشروع مسجل عليه بنود.');
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'تم حذف المشروع.');
    }
}
