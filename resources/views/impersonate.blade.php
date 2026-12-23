@if(auth()->id() === 1)
@extends('layouts.app')


@section('title', '🔑 التقمص - تسجيل الدخول باسم المستخدم')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 py-8 px-4">
    <div class="container mx-auto max-w-4xl">
        
        {{-- رأس الصفحة --}}
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-6 text-white shadow-xl mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center text-3xl">
                    🔑
                </div>
                <div>
                    <h1 class="text-2xl font-bold">التقمص - تسجيل الدخول باسم المستخدم</h1>
                    <p class="text-indigo-100 text-sm">اختر المستخدم الذي تريد تسجيل الدخول باسمه للدعم الفني</p>
                </div>
            </div>
        </div>
        
        {{-- معلومات --}}
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-blue-800 text-sm">
            <div class="flex items-start gap-3">
                <span class="text-xl">ℹ️</span>
                <div>
                    <p class="font-bold">تنبيه:</p>
                    <ul class="list-disc list-inside space-y-1 mt-1">
                        <li>ستتمكن من رؤية كل ما يراه المستخدم بالضبط</li>
                        <li>جميع العمليات ستسجل باسم المستخدم الذي تتقمصه</li>
                        <li>للعودة لحسابك، اضغط على زر "إنهاء التقمص" في الأعلى</li>
                    </ul>
                </div>
            </div>
        </div>
        
        {{-- قائمة المستخدمين --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h2 class="font-bold text-gray-800">👥 اختيار المستخدم</h2>
                <span class="text-sm text-gray-400">{{ $users->count() }} مستخدم</span>
            </div>
            
            <div class="divide-y divide-gray-100">
                @forelse($users as $user)
                <div class="px-6 py-4 hover:bg-gray-50 transition flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0 flex-1">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center text-indigo-600 font-bold text-sm flex-shrink-0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-800 truncate">{{ $user->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <span class="text-xs px-2 py-1 rounded-full {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $user->role === 'admin' ? '👑 مدير' : '👤 مستخدم' }}
                            </span>
                        </div>
                    </div>
                    
                    <form action="{{ route('impersonate.start', $user) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        <button type="submit" 
                                class="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white rounded-lg text-sm font-medium transition shadow-md hover:shadow-lg active:scale-95 flex items-center gap-2">
                            🚀 تقمص
                        </button>
                    </form>
                </div>
                @empty
                <div class="text-center py-12 text-gray-400">
                    <div class="text-5xl mb-3">📭</div>
                    <p>لا يوجد مستخدمين للتقمص</p>
                </div>
                @endforelse
            </div>
        </div>
        
        {{-- زر العودة --}}
        <div class="mt-6 text-center">
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 text-sm transition">
                ← العودة للوحة التحكم
            </a>
        </div>
        
    </div>
</div>
@endsection
@endif