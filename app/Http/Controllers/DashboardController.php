<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Transaction;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==============================================
        // الحسابات الصحيحة مع مراعاة الترحيلات بين الصفحات
        // مع فلترة المستخدم الحالي
        // ==============================================
        
        $showsAllUsers = auth()->user()->isAdmin() && !Note::forUser()->exists();
        $scope = fn ($query) => $showsAllUsers ? $query : $query->forUser();

        $notes = $scope(Note::query())->get();
        
        // 1. إجمالي الأموال الحقيقية = مجموع total_amount ناقص المبالغ المرسلة
        $totalNotesAmount = $notes->sum('total_amount') - $notes->sum('transferred_amount');
        
        // 2. إجمالي المصروفات الحقيقية (جميع المعاملات)
        $totalExpenses = $scope(Transaction::query())->sum('amount');
        
        // 3. المبلغ المتبقي الحقيقي
        $totalRemaining = $totalNotesAmount - $totalExpenses;
        
        // 4. عدد المعاملات الكلي
        $totalTransactions = $scope(Transaction::query())->count();
        
        // 5. عدد الصفحات المفتوحة
        $openNotesCount = $scope(Note::query())->where('status', 'open')->count();
        
        // 6. آخر 5 معاملات (للعرض السريع) ← المعدل
        $latestTransactions = $scope(Transaction::with(['project', 'note', 'expenseType', 'user']))
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();
        
        // 7. المشاريع الأكثر صرفاً (أعلى 5)
        $topProjects = Project::query()
            ->withSum(['transactions' => fn ($q) => $scope($q)], 'amount')
            ->get()
            ->filter(fn ($project) => (float) ($project->transactions_sum_amount ?? 0) > 0)
            ->sortByDesc('transactions_sum_amount')
            ->take(5)
            ->values();
        
        // 8. الصفحات التي أوشكت على الانتهاء (متبقي أقل من 5000)
        $almostClosedNotes = $scope(Note::query())
            ->where('status', 'open')
            ->where('remaining_amount', '>', 0)
            ->where('remaining_amount', '<', 5000)
            ->orderBy('remaining_amount', 'asc')
            ->get();
        
        // 9. إحصائيات شهرية (آخر 6 أشهر)
        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? 'strftime("%Y-%m", date)'
            : 'DATE_FORMAT(date, "%Y-%m")';

        $monthlyStats = $scope(Transaction::query())
            ->selectRaw($monthExpression.' as month, SUM(amount) as total')
            ->whereDate('date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();
        
        // إجمالي المبالغ المرحلة (المرسلة)
        $totalTransferred = $notes->sum('transferred_amount');
        
        // إجمالي المبالغ المستلمة
        $totalReceived = $notes->sum('received_amount');
        
        // مجموع remaining_amount من قاعدة البيانات (للمقارنة)
        $dbRemainingSum = $scope(Note::query())->sum('remaining_amount');
        
        return view('dashboard', compact(
            'showsAllUsers',
            'totalNotesAmount',
            'totalExpenses',
            'totalTransactions',
            'openNotesCount',
            'totalRemaining',
            'latestTransactions',
            'topProjects',
            'almostClosedNotes',
            'monthlyStats',
            'totalTransferred',
            'totalReceived',
            'dbRemainingSum'
        ));
    }
}