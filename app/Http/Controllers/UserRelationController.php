<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserRelationController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->where('id', '!=', 1)
            ->withCount(['notes', 'transactions'])
            ->orderBy('name')
            ->get();

        return view('user-relations', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        return back()->with('error', 'تعديل العلاقات غير متاح حالياً، ولم يتم حفظ أي تغيير.');
    }
}
