<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRelationController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ImpersonateController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\UncategorizedController;



/*
|--------------------------------------------------------------------------
| التوجيهات العامة (غير محمية)
|--------------------------------------------------------------------------
*/

Route::get('/empty', function () {
    return view('Empty');
})->name('empty');

Route::get('/Notes/{any?}', function (?string $any = null) {
    return redirect('/'.ltrim((string) $any, '/'), 301);
})->where('any', '.*');

/*
|--------------------------------------------------------------------------
| التوجيهات المحمية بتسجيل الدخول
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // ========== الصفحة الرئيسية ==========
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [NoteController::class, 'index'])->name('home');

    // ========== إدارة النوتات (Notes) ==========

Route::get('/projects-analysis', [NoteController::class, 'analysis'])->name('projects.analysis');
Route::get('/notes/analysis', [NoteController::class, 'analysis'])->name('notes.analysis');
Route::get('/api/projects-data', [NoteController::class, 'getProjectsData'])->name('api.projects-data');
Route::get('/api/all-transactions-data', [NoteController::class, 'getAllTransactionsData'])->name('api.all-transactions-data');
Route::get('/api/personal-data-transactions', [NoteController::class, 'getPersonalData'])->name('api.personal-transactions');

Route::get('/notes/{note}/edit-ajax', [NoteController::class, 'edit'])->name('notes.edit-ajax');
Route::put('/notes/{note}/update-ajax', [NoteController::class, 'updateNote'])->name('notes.update-ajax');

    Route::resource('notes', NoteController::class)->except(['update'])->whereNumber('note');
    Route::post('/notes/{note}/close-and-carry', [NoteController::class, 'closeAndCarry'])->name('notes.close-and-carry');

// ترحيل الرصيد إلى صفحة أخرى (POST)
Route::post('/notes/{fromNote}/transfer/{toNote}', [NoteController::class, 'transferBalance'])->name('notes.transfer');

    // ========== API Routes for AJAX ==========
    Route::get('/notes/{note}/data', [NoteController::class, 'getData'])->name('notes.data');
    
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');



Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/uncategorized', [UncategorizedController::class, 'index'])->name('uncategorized.index');
    Route::get('/uncategorized/counts', [UncategorizedController::class, 'getCounts'])->name('uncategorized.counts');
    Route::get('/uncategorized/notes', [UncategorizedController::class, 'getNotes'])->name('uncategorized.notes');
    Route::get('/uncategorized/data', [UncategorizedController::class, 'getData'])->name('uncategorized.data');
    Route::post('/uncategorized/{transaction}/assign-project', [UncategorizedController::class, 'assignProject'])->name('uncategorized.assign-project');
    Route::post('/uncategorized/{transaction}/assign-expense', [UncategorizedController::class, 'assignExpenseType'])->name('uncategorized.assign-expense');
    Route::post('/uncategorized/{transaction}/update-notes', [UncategorizedController::class, 'updateNotes'])->name('uncategorized.update-notes');
    Route::post('/uncategorized/{transaction}/remove-classification', [UncategorizedController::class, 'removeClassification'])->name('uncategorized.remove-classification');
});    
    // ========== إدارة المعاملات (Transactions) ==========
Route::post('/notes/{note}/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
Route::get('/transactions/{transaction}/images', [TransactionController::class, 'getTransactionImages'])->name('transactions.images');
Route::get('/receipts/{image}', [TransactionController::class, 'showImage'])->whereNumber('image')->name('receipts.show');

// ========== API ==========
Route::get('/api/personal-data', [TransactionController::class, 'getPersonalData'])->name('api.personal-data');

// ========== AJAX Routes ==========
Route::put('/transactions/{transaction}/ajax', [TransactionController::class, 'update'])->name('transactions.ajax.update');
Route::delete('/transactions/{transaction}/ajax', [TransactionController::class, 'destroy'])->name('transactions.ajax.destroy');


    // ========== إدارة المشاريع ==========
    Route::redirect('/projects', '/projects-analysis')->name('projects.index');
    
    // ========== Search Routes ==========
    Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/Search', [SearchController::class, 'search']);


// ========== رفع ملفات الإكسيل  =========

Route::middleware(['auth', 'admin'])->prefix('import')->group(function () {
    Route::get('/', [ImportController::class, 'showImportForm'])->name('import.show');
    Route::get('/get-notes', [ImportController::class, 'getNotesByUser'])->name('import.get-notes');
    Route::post('/transactions', [ImportController::class, 'importTransactions'])->name('import.transactions');
});

// ========== التقرير العام للمدير =========

// تقارير المدير
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users-report', [App\Http\Controllers\AdminController::class, 'usersReport'])
        ->name('admin.users-report');
    
    Route::get('/admin/users-data', [App\Http\Controllers\AdminController::class, 'getUsersData'])
        ->name('admin.users-data');
});




    // ========== الملف الشخصي ==========
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('admin')->group(function () {
        // ========== إدارة المشاريع ==========
        Route::get('/admin/projects', [App\Http\Controllers\ProjectController::class, 'index'])->name('admin.projects.index');
        Route::post('/admin/projects', [App\Http\Controllers\ProjectController::class, 'store'])->name('admin.projects.store');
        Route::put('/admin/projects', [App\Http\Controllers\ProjectController::class, 'update'])->name('admin.projects.update');
        Route::delete('/admin/projects/{project}', [App\Http\Controllers\ProjectController::class, 'destroy'])->name('admin.projects.destroy');

        // ========== التصنيفات (أنواع المصروفات) ==========
        Route::get('/admin/categories', [App\Http\Controllers\ExpenseTypeController::class, 'index'])->name('admin.expense-types.index');
        Route::post('/admin/categories', [App\Http\Controllers\ExpenseTypeController::class, 'store'])->name('admin.expense-types.store');
        Route::put('/admin/categories', [App\Http\Controllers\ExpenseTypeController::class, 'update'])->name('admin.expense-types.update');
        Route::delete('/admin/categories/{expenseType}', [App\Http\Controllers\ExpenseTypeController::class, 'destroy'])->name('admin.expense-types.destroy');

        // ========== الأذونات ==========
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
        Route::post('/permissions/assign', [PermissionController::class, 'assign'])->name('permissions.assign');
        Route::put('/permissions/update-user/{user}', [PermissionController::class, 'updateUserPermissions'])->name('permissions.update-user');

        // ========== علاقات المستخدمين ==========
        Route::get('/users/relations', [UserRelationController::class, 'index'])->name('admin.users.relations');
        Route::put('users/{user}/relations', [UserRelationController::class, 'update'])->name('admin.users.relations.update');

        // ========== إدارة المستخدمين ==========
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users/{id}/status', [UserController::class, 'updateStatus'])->name('users.updateStatus');
    });




// ===== Routes التقمص (خاصة بالمطور فقط) =====
Route::middleware(['auth'])->group(function () {
    Route::get('/impersonate', [ImpersonateController::class, 'index'])->middleware('admin')->name('impersonate.index');
    
    // ✅ الأهم: ضع route الـ stop قبل route الـ {user}
    // بدون شرط admin: أثناء التقمص يكون الحساب الحالي مستخدماً عادياً ويحتاج للرجوع
    Route::post('/impersonate/stop', [ImpersonateController::class, 'stop'])->name('impersonate.stop');
    
    // ثم route الـ {user} بعدها
    Route::post('/impersonate/{user}', [ImpersonateController::class, 'start'])->middleware('admin')->name('impersonate.start');
});
    // ========== تغيير اللغة ==========
    Route::get('/change-language/{lang}', function ($lang) {
        if (in_array($lang, ['en', 'ar'])) {
            session(['locale' => $lang]);
        }
        return redirect()->back();
    })->name('change.language');
});

require __DIR__ . '/auth.php';