<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonateController extends Controller
{
    /**
     * عرض صفحة اختيار المستخدم
     */
    public function index()
    {
        // ✅ التحقق: فقط المستخدم رقم 1 يمكنه التقمص
        if (auth()->id() !== 1) {
            abort(403, '⚠️ غير مصرح لك بهذه الصفحة. هذه الصفحة خاصة بالمطور فقط.');
        }
        
        $users = User::where('id', '!=', 1) // استثناء المطور نفسه
            ->orderBy('name')
            ->get();
        
        return view('impersonate', compact('users'));
    }
    
    /**
     * بدء التقمص (تسجيل الدخول باسم مستخدم آخر)
     */
    public function start(User $user)
    {
        // ✅ التحقق: فقط المستخدم رقم 1 يمكنه التقمص
        if (auth()->id() !== 1) {
            abort(403, '⚠️ غير مصرح لك بهذه العملية.');
        }
        
        // منع التقمص على حساب المطور نفسه (id = 1)
        if ($user->id === 1) {
            return back()->with('error', '⚠️ لا يمكنك التقمص على حساب المطور نفسه.');
        }
        
        // حفظ معرف المستخدم الأصلي في الجلسة
        session()->put('impersonate_original_user_id', auth()->id());
        session()->put('impersonate_target_user_id', $user->id);
        
        // تسجيل الدخول باسم المستخدم المستهدف
        Auth::login($user);
        
        return redirect('/')->with('success', "✅ أنت الآن تتقمص حساب: {$user->name}");
    }
    
    /**
     * إنهاء التقمص والعودة للحساب الأصلي
     */
    public function stop()
    {
        // التحقق من وجود جلسة تقمص
        if (!session()->has('impersonate_original_user_id')) {
            return redirect('/')->with('error', '⚠️ لا توجد جلسة تقمص نشطة.');
        }
        
        $originalUserId = session()->get('impersonate_original_user_id');
        $originalUser = User::find($originalUserId);
        
        if (!$originalUser) {
            session()->forget(['impersonate_original_user_id', 'impersonate_target_user_id']);
            Auth::logout();
            return redirect('/login')->with('error', '⚠️ حدث خطأ في العودة للحساب الأصلي.');
        }
        
        // تسجيل الخروج من الحساب المستهدف
        Auth::logout();
        
        // تسجيل الدخول بالحساب الأصلي
        Auth::login($originalUser);
        
        // تنظيف الجلسة
        session()->forget(['impersonate_original_user_id', 'impersonate_target_user_id']);
        
        return redirect('/')->with('success', '✅ تم العودة إلى حسابك الأصلي بنجاح.');
    }
}