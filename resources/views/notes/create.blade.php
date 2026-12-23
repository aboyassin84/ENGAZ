@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="container mx-auto px-3 md:px-4 py-4 md:py-6 max-w-2xl">
        
        {{-- رأس الصفحة --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl md:rounded-2xl p-4 md:p-6 text-white shadow-xl mb-4 md:mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold">إنشاء صفحة جديدة</h1>
                    <p class="text-xs md:text-sm text-blue-100 mt-0.5">أدخل تفاصيل الصفحة المحاسبية الجديدة</p>
                </div>
            </div>
        </div>

        {{-- بطاقة النموذج --}}
        <div class="bg-white rounded-xl md:rounded-2xl shadow-md overflow-hidden">
            
            {{-- تنبيه المبلغ المرحل --}}
            @if($carryAmount > 0)
            <div class="mx-4 md:mx-5 mt-4 md:mt-5">
                <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-r-4 border-amber-500 p-3 md:p-4 rounded-xl flex items-start gap-3">
                    <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-lg">🔄</span>
                    </div>
                    <div>
                        <p class="text-amber-800 text-sm md:text-base">
                            يوجد مبلغ مرحل: 
                            <strong class="text-amber-900 text-lg md:text-xl">{{ number_format($carryAmount, 2) }} دينار</strong>
                        </p>
                        <p class="text-amber-600 text-xs mt-1">من صفحة "{{ $carryFromNote }}"</p>
                    </div>
                </div>
            </div>
            @endif
            
            {{-- النموذج --}}
            <form action="{{ route('notes.store') }}" method="POST" class="p-4 md:p-6">
                @csrf
                
                {{-- الرقم التسلسلي (يظهر تلقائياً) --}}
                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                        <span class="text-lg">🔢</span>
                        <span>الرقم التسلسلي</span>
                        <span class="text-xs text-green-600">(تلقائي)</span>
                    </label>
                    <div class="bg-gray-50 rounded-xl p-3 md:p-4 border border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                                <span class="text-white text-lg">📋</span>
                            </div>
                            <div>
                                <span class="text-gray-500 text-xs">سيتم إنشاؤه تلقائياً عند الحفظ</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- عنوان الصفحة --}}
                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                        <span class="text-lg">📝</span>
                        <span>عنوان الصفحة</span>
                        <span class="text-xs text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           required 
                           class="w-full p-3 md:p-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-gray-800 placeholder:text-gray-400"
                           placeholder="مثال: مصروفات الشركة الأساسية">
                    <p class="text-xs text-gray-400 mt-1">اختر عنواناً واضحاً يصف الغرض من هذه الصفحة</p>
                </div>
                
                {{-- تاريخ الصفحة --}}
                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                        <span class="text-lg">📅</span>
                        <span>تاريخ الصفحة</span>
                        <span class="text-xs text-gray-500">(اختياري)</span>
                    </label>
                    <input type="date" 
                           name="date" 
                           id="dateInput"
                           value="{{ old('date', date('Y-m-d')) }}"
                           class="w-full p-3 md:p-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-gray-800">
                    <p class="text-xs text-gray-400 mt-1">📌 التاريخ الذي تريد ربط الصفحة به (الافتراضي: اليوم)</p>
                </div>
                
                {{-- المبلغ الإجمالي --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                        <span class="text-lg">💰</span>
                        <span>المبلغ الإجمالي</span>
                        <span class="text-xs text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               name="total_amount" 
                               step="0.01" 
                               required 
                               class="w-full p-3 md:p-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-gray-800 text-lg font-medium pl-4"
                               placeholder="0.00"
                               id="totalAmountInput">
                    </div>
                    
                    @if($carryAmount > 0)
                    <div class="mt-2 bg-green-50 rounded-lg p-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-xs text-green-700">
                            سيتم إضافة المبلغ المرحل <strong>{{ number_format($carryAmount, 2) }} دينار</strong> تلقائياً
                        </p>
                    </div>
                    @endif
                    
                    {{-- عرض المبلغ النهائي (مع الترحيل) --}}
                    @if($carryAmount > 0)
                    <div class="mt-3 bg-blue-50 rounded-xl p-3 md:p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">المبلغ النهائي بعد الإضافة:</span>
                            <span class="text-xl md:text-2xl font-bold text-blue-600" id="finalAmount">
                                {{ number_format($carryAmount, 2) }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1 flex justify-between">
                            <span>المبلغ المدخل: <span id="enteredAmount">0.00</span></span>
                            <span>+ المبلغ المرحل: {{ number_format($carryAmount, 2) }}</span>
                        </div>
                    </div>
                    @endif
                </div>
                
                {{-- أزرار التحكم --}}
                <div class="flex gap-3 pt-2">
                    <a href="{{ route('notes.index') }}" 
                       class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-center py-3 rounded-xl font-medium transition-all duration-300 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        إلغاء
                    </a>
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-3 rounded-xl font-bold shadow-md transition-all duration-300 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        إنشاء الصفحة
                    </button>
                </div>
            </form>
        </div>
        
        {{-- معلومات إضافية --}}
        <div class="mt-4 text-center text-xs text-gray-400">
            <p>📌 سيتم إنشاء صفحة جديدة ويمكنك إضافة البنود المالية بعد الإنشاء</p>
            <p class="mt-1">🔢 الرقم التسلسلي سيتم إنشاؤه تلقائياً: S00001, S00002, ...</p>
            <p class="mt-1">📅 يمكنك اختيار تاريخ الصفحة لتسهيل التنظيم والترتيب الزمني</p>
        </div>
    </div>
</div>

<script>
// عرض المبلغ النهائي بشكل مباشر عند الكتابة
document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.getElementById('totalAmountInput');
    const enteredAmountSpan = document.getElementById('enteredAmount');
    const finalAmountSpan = document.getElementById('finalAmount');
    const carryAmount = {{ $carryAmount ?? 0 }};
    
    if (amountInput && enteredAmountSpan && finalAmountSpan) {
        function updateAmounts() {
            let enteredValue = parseFloat(amountInput.value) || 0;
            enteredAmountSpan.innerHTML = enteredValue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            let finalValue = enteredValue + carryAmount;
            finalAmountSpan.innerHTML = finalValue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        
        amountInput.addEventListener('input', updateAmounts);
        updateAmounts(); // تحديث أولي
    }
});
</script>
@endsection