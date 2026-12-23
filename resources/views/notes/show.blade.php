@extends('layouts.app')

@section('content')
<div class="container mx-auto px-3 py-4 max-w-4xl" id="noteContainer" data-note-id="{{ $note->id }}">
    
    {{-- بطاقة المبالغ --}}
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-5 text-white shadow-lg mb-4">
        <div class="flex justify-between items-center mb-2">
            <div class="bg-white/20 rounded-lg px-3 py-1 text-sm">
                🔢 رقم الصفحة: <span class="font-bold">{{ $note->serial_number ?? 'جديد' }}</span>
            </div>
            <div class="flex gap-2">
                <div class="bg-white/20 rounded-lg px-3 py-1 text-sm">
                    📋 إجمالي البنود: <span class="font-bold">{{ $transactions->count() }}</span>
                </div>
                <button onclick="printNote()" 
                        class="bg-white/20 hover:bg-white/30 rounded-lg px-3 py-1 text-sm transition-all duration-300 flex items-center gap-1">
                    🖨️ <span class="hidden sm:inline">طباعة</span>
                </button>
            </div>
        </div>
        <h1 class="text-xl md:text-2xl font-bold mb-4 text-center break-words">{{ $note->title }}</h1>

        @php
            $useTransferHistory = $note->relationLoaded('incomingTransfers');
            $incomingTransfers = $useTransferHistory ? $note->incomingTransfers : collect();
            $outgoingTransfers = $useTransferHistory ? $note->outgoingTransfers : collect();
            $receivedTotal = $useTransferHistory ? round((float) $incomingTransfers->sum('amount'), 2) : (float) $note->received_amount;
            $sentTotal = $useTransferHistory ? round((float) $outgoingTransfers->sum('amount'), 2) : (float) $note->transferred_amount;
        @endphp
        
        {{-- كل الاستلامات الواردة --}}
        @if($receivedTotal > 0)
        <div class="mb-3 bg-blue-900/30 rounded-xl p-3 text-right backdrop-blur-sm">
            <div class="text-xs opacity-90 mb-2">📥 الاستلامات ({{ $useTransferHistory ? $incomingTransfers->count() : 1 }})</div>
            @if($useTransferHistory && $incomingTransfers->isNotEmpty())
            <div class="space-y-1.5">
                @foreach($incomingTransfers as $transfer)
                <div class="flex items-start justify-between gap-3 text-xs">
                    <span class="min-w-0 break-words">
                        من
                        <strong>{{ $transfer->fromNote->title ?? 'صفحة سابقة' }}</strong>
                        ({{ $transfer->fromNote->serial_number ?? 'بدون رقم' }})
                    </span>
                    <span class="font-bold whitespace-nowrap">{{ number_format($transfer->amount, 2) }}</span>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-xs opacity-90">
                تم استلام {{ number_format($receivedTotal, 2) }} دينار
                @if($note->receivedFrom)
                    من <strong>{{ $note->receivedFrom->title }}</strong> ({{ $note->receivedFrom->serial_number ?? 'بدون رقم' }})
                @endif
            </div>
            @endif
            <div class="text-sm opacity-90 mt-2">
                الرصيد الأصلي {{ number_format($note->total_amount - $receivedTotal, 2) }}
                + المضاف {{ number_format($receivedTotal, 2) }}
            </div>
        </div>
        @endif
    
        {{-- الأرقام الرئيسية --}}
        <div class="grid grid-cols-2 gap-4 text-center">
            <div class="bg-white/10 rounded-xl p-3">
                <div class="text-xs md:text-sm opacity-90">💰 الإجمالي</div>
                <div class="text-lg sm:text-xl md:text-2xl font-bold break-all" id="totalAmount">{{ number_format($note->total_amount, 2) }}</div>
                @if($receivedTotal > 0)
                <div class="text-[10px] opacity-70 mt-1">(أصلي: {{ number_format($note->total_amount - $receivedTotal, 2) }})</div>
                @endif
            </div>
            <div class="bg-white/10 rounded-xl p-3">
                <div class="text-xs md:text-sm opacity-90">💸 المصروف</div>
                <div class="text-lg sm:text-xl md:text-2xl font-bold break-all" id="spentAmount">{{ number_format($note->total_amount - $note->remaining_amount, 2) }}</div>
            </div>
            <div class="col-span-2 bg-white/10 rounded-xl p-3">
                <div class="text-xs md:text-sm opacity-90">⏳ المتبقي</div>
                <div class="text-xl sm:text-2xl md:text-3xl font-bold break-all" id="remainingAmount">{{ number_format($note->remaining_amount, 2) }}</div>
            </div>
        </div>

        {{-- NEW: أزرار التعديل والترحيل معاً --}}
        <div class="flex flex-col sm:flex-row gap-2 mt-4">
            {{-- زر التعديل - يظهر فقط للصفحات المفتوحة التي لم يُرحَّل منها --}}
            @if($note->status == 'open' && $sentTotal == 0)
            <button onclick="openEditNoteModal()" 
                    class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white py-3 rounded-xl text-sm font-bold transition duration-300 flex items-center justify-center gap-2 shadow-md active:scale-95">
                <span>✏️</span>
                <span>تعديل الصفحة</span>
            </button>
            @endif
            
            {{-- زر الترحيل يبقى طالما يوجد متبقي. الترحيل الثاني ينتظر جدول السجل حتى لا تُمسح العملية السابقة. --}}
            @if($note->remaining_amount > 0 && ($sentTotal == 0 || $useTransferHistory))
            <button onclick="openTransferModal()" 
                    class="flex-1 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white py-3 rounded-xl text-sm font-bold transition duration-300 flex items-center justify-center gap-2 shadow-md active:scale-95">
                <span>🔄</span>
                <span>ترحيل المتبقي ({{ number_format($note->remaining_amount, 2) }})</span>
            </button>
            @endif

            @if($sentTotal > 0)
            <div class="flex-1 bg-green-700/50 backdrop-blur-sm border border-green-400/50 text-white py-3 px-3 rounded-xl text-sm font-bold text-right">
                <div class="flex items-center justify-between gap-2">
                    <span>✅ الترحيلات الصادرة ({{ $useTransferHistory ? $outgoingTransfers->count() : 1 }})</span>
                    <span class="whitespace-nowrap">{{ number_format($sentTotal, 2) }}</span>
                </div>
                @if($useTransferHistory && $outgoingTransfers->isNotEmpty())
                <div class="mt-2 space-y-1.5 font-medium">
                    @foreach($outgoingTransfers as $transfer)
                    <div class="flex items-start justify-between gap-3 text-xs text-green-100">
                        <span class="min-w-0 break-words">
                            إلى
                            <strong class="text-white">{{ $transfer->toNote->title ?? 'صفحة أخرى' }}</strong>
                            ({{ $transfer->toNote->serial_number ?? 'بدون رقم' }})
                        </span>
                        <span class="whitespace-nowrap text-white">{{ number_format($transfer->amount, 2) }}</span>
                    </div>
                    @endforeach
                </div>
                @elseif($note->transferredTo)
                <div class="text-xs text-green-200 mt-1">
                    إلى صفحة:
                    <strong>{{ $note->transferredTo->title }}</strong>
                    ({{ $note->transferredTo->serial_number ?? 'بدون رقم' }})
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
    
    {{-- زر إضافة بند جديد --}}
    <button onclick="openAddModal()" 
            class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white py-4 rounded-xl font-bold shadow-lg flex items-center justify-center gap-2 transition duration-300 active:scale-98">
        <span class="text-2xl">➕</span>
        <span>بند جديد</span>
    </button>

    {{-- بحث داخل هذه الصفحة فقط --}}
    <div id="pageSearchWrap" class="print-hide mt-4">
        <div class="relative">
            <span class="pointer-events-none absolute right-3 top-1/2 z-10 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 text-white shadow-sm shadow-emerald-300/70">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" id="pageSearchInput"
                   placeholder="بحث داخل هذه الصفحة فقط — مبلغ، بيان، ملاحظات، مشروع أو مصروف"
                   autocomplete="off"
                   class="w-full rounded-2xl border-2 border-emerald-300 bg-emerald-50/80 py-3.5 px-14 text-center text-sm font-medium text-slate-700 shadow-sm outline-none transition-all duration-300 placeholder:text-center placeholder:text-emerald-700/70 placeholder:font-semibold">
            <button type="button" id="pageSearchClear" class="absolute left-3 top-1/2 hidden h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-emerald-200 text-emerald-800 hover:bg-emerald-300">
                ×
            </button>
        </div>
        <div id="pageSearchMeta" class="mt-2 hidden text-center text-xs font-medium text-emerald-800"></div>
    </div>

    {{-- قائمة البنود مع ترقيم --}}
    <div class="mt-4 space-y-3" id="transactionsList">
        @php $counter = 1; @endphp
        @foreach($transactions as $t)
        @php
            $isUncategorized = (is_null($t->project_id) || $t->project_id == '') && is_null($t->expense_type_id);
        @endphp
        <div class="bg-white rounded-xl shadow-md p-4 transaction-item hover:shadow-xl transition-all duration-300 {{ $isUncategorized ? 'border-r-4 border-r-red-500 bg-red-50' : 'border-r-4 border-r-indigo-500' }}" 
             data-id="{{ $t->id }}" 
             data-expense-type="{{ $t->expense_type_id }}"
             data-item-number="{{ $counter }}"
             data-amount="{{ $t->amount }}"
             data-description="{{ $t->description }}"
             data-notes="{{ $t->notes }}"
             data-account-owner="{{ $t->account_owner }}"
             data-project="{{ $t->project->name ?? '' }}"
             data-expense="{{ $t->expenseType->name ?? '' }}"
             data-date="{{ $t->date->format('Y-m-d') }}">
            <div class="flex flex-row items-start gap-3">
                <div class="flex-shrink-0 w-10 h-10 rounded-full {{ $isUncategorized ? 'bg-gradient-to-br from-red-500 to-red-700' : 'bg-gradient-to-br from-indigo-500 to-purple-600' }} flex items-center justify-center shadow-md">
                    <span class="text-white font-bold text-sm">{{ $counter }}</span>
                </div>
                
                <div class="flex-1">
                    <div class="flex flex-col sm:flex-row justify-between items-start gap-2">
                        <div class="flex-1">
                            <div class="font-bold text-xl {{ $isUncategorized ? 'text-red-600' : 'text-indigo-600' }} break-all">{{ number_format($t->amount, 2) }}</div>
                            @if($t->account_owner)
                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-2 py-1 rounded-full text-lg break-all font-sans">
                                    👤 <span class="break-all">{{ $t->account_owner }}</span>
                                </span>
                            @endif
                            <div class="text-gray-800 font-medium mt-1 break-words">{{ $t->description }}</div>
                            
                            @if($isUncategorized)
                            <div class="mt-2 mb-1">
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">
                                    ⚠️ غير مصنف - يرجى تحديد مشروع أو نوع مصروف
                                </span>
                            </div>
                            @endif
                            
                            <div class="text-xs text-gray-500 mt-2 flex flex-wrap gap-2">
                                @if($t->project)
                                <span class="inline-flex items-center gap-1 bg-blue-50 px-2 py-1 rounded-full">📁 <span class="break-all">{{ $t->project->name }}</span></span>
                                @else
                                <span class="bg-gray-100 px-2 py-1 rounded-full {{ $isUncategorized ? 'text-red-600 border border-red-300' : '' }}">📁 بدون مشروع</span>
                                @endif
                                <span class="bg-gray-100 px-2 py-1 rounded-full">📅 {{ $t->date->format('Y-m-d') }}</span>
                                @if($t->expenseType)
                                <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded-full text-xs break-all" style="border: 1px solid {{ $t->expenseType->color }}40;">
                                    <span style="color: {{ $t->expenseType->color }}">{{ $t->expenseType->icon }}</span>
                                    {{ $t->expenseType->name }}
                                </span>
                                @else
                                <span class="bg-gray-100 px-2 py-1 rounded-full {{ $isUncategorized ? 'text-red-600 border border-red-300' : '' }}">🏷️ بدون نوع</span>
                                @endif
                            </div>
                            @if($t->notes)
                            <div class="text-xs text-gray-500 mt-2 bg-gray-50 p-2 rounded-lg break-words border-l-2 {{ $isUncategorized ? 'border-l-red-300' : 'border-l-indigo-200' }}">📌 {{ $t->notes }}</div>
                            @endif
                            
                            @if($t->images->count() > 0)
                            <div class="flex gap-2 mt-3">
                                <div class="flex -space-x-2">
                                    @foreach($t->images->take(3) as $img)
                                    <div class="w-10 h-10 rounded-full bg-gray-200 border-2 border-white overflow-hidden shadow-sm">
                                        <img src="{{ $img->image_url }}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/400?text=خطأ'">
                                    </div>
                                    @endforeach
                                </div>
                                @if($t->images->count() > 3)
                                <span class="text-xs text-gray-500 self-center">+{{ $t->images->count() - 3 }}</span>
                                @endif
                            </div>
                            @endif
                        </div>
                        
                            @php
                                // حساب فارق التوقيت
                                $createdAt = \Carbon\Carbon::parse($t->created_at);
                                $now = \Carbon\Carbon::now();
                                $hoursDiff = $createdAt->diffInHours($now);
                                $showButtons = $hoursDiff <= 14448; // يظهر الأزرار خلال 48 ساعة فقط
                            @endphp
                        <div class="flex gap-1 self-start">
                            @if($t->images->count() > 0)
                            <button onclick="openGallery({{ $t->id }})" 
                                    class="text-blue-500 p-2 text-xl hover:bg-blue-50 rounded-lg transition min-w-[44px] min-h-[44px] active:bg-blue-100">
                                📸
                            </button>
                            @endif
                             @if($showButtons)
                                <button onclick="openEditModal({{ $t->id }})" 
                                        class="text-amber-600 p-2 text-xl hover:bg-amber-50 rounded-lg transition min-w-[44px] min-h-[44px] active:bg-amber-100">
                                    ✏️
                                </button>
                                <button onclick="deleteTransaction({{ $t->id }})" 
                                        class="text-red-600 p-2 text-xl hover:bg-red-50 rounded-lg transition min-w-[44px] min-h-[44px] active:bg-red-100">
                                    🗑️
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @php $counter++; @endphp
        @endforeach
    </div>
    
    <div class="text-center text-emerald-700 py-12 bg-emerald-50 rounded-xl shadow-md mt-4 hidden ring-1 ring-emerald-200" id="pageSearchEmpty">
        <div class="text-6xl mb-3">🔎</div>
        <p class="font-bold">لا توجد بنود مطابقة داخل هذه الصفحة</p>
        <p class="text-sm mt-2 text-emerald-800/80">جرّب مبلغاً كاملاً أو كلمة من البيان أو الملاحظات</p>
    </div>
    
    @if($transactions->count() == 0)
    <div class="text-center text-gray-400 py-12 bg-white rounded-xl shadow-md mt-4" id="emptyMessage">
        <div class="text-6xl mb-3">📭</div>
        <p>لا توجد بنود بعد</p>
        <p class="text-sm mt-2">أضف أول بند باستخدام الزر أعلاه</p>
    </div>
    @endif
</div>

{{-- مودال إضافة / تعديل بند --}}
<div id="transactionModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden transition-all duration-300 p-2 sm:p-4">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-lg mx-auto max-h-[90vh] flex flex-col animate-fadeIn">
        
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-4 sm:px-6 py-4 shrink-0">
            <div class="flex justify-between items-center">
                <div class="flex-1">
                    <h3 id="modalTitle" class="text-white font-bold text-lg sm:text-xl">إضافة بند جديد</h3>
                    <p class="text-indigo-100 text-xs mt-1">أدخل تفاصيل العملية المالية</p>
                </div>
                <button onclick="closeModal()" 
                        class="text-white text-2xl hover:rotate-90 transition duration-300 w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/10 active:bg-white/20">
                    &times;
                </button>
            </div>
        </div>

        <form id="transactionForm" class="p-5 sm:p-6 overflow-y-auto flex-1">
            @csrf
            <input type="hidden" id="transaction_id" name="transaction_id">
            <input type="hidden" id="method_field" name="_method" value="POST">
            <input type="hidden" id="deleted_images" name="deleted_images" value="">

            <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-4">
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-1" id="amountLabel">💰 المبلغ</label>
                    <input type="number" id="amount" name="amount" step="0.01" required 
                           placeholder="0.00"
                           class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition text-lg">
                </div>
                
                <div id="projectContainer">
                    <label class="text-xs font-bold text-gray-600 block mb-1">📁 المشروع</label>
                    <select id="project_id" name="project_id" data-dropdown-parent="#transactionModal"
                            class="searchable-select w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="">اختر المشروع</option>
                        @foreach($projects as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div id="expenseTypeContainer" class="hidden">
                    <label class="text-xs font-bold text-gray-600 block mb-1">🏷️ نوع المصروف الشخصي</label>
                    <select id="expense_type_select" data-dropdown-parent="#transactionModal" class="searchable-select w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="">-- اختر نوع المصروف --</option>
                        @foreach($expenseTypes as $type)
                            <option value="{{ $type->id }}" @disabled(! $availableTypeIds->contains($type->id))>{{ $type->icon }} {{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4 border-b border-gray-100 pb-3">
                <label class="flex items-center gap-2 cursor-pointer p-2 hover:bg-gray-50 rounded-lg transition">
                    <input type="checkbox" id="isDollarCheckbox" class="w-5 h-5 text-indigo-600 rounded focus:ring-indigo-500">
                    <span class="text-sm font-medium text-gray-700">💵 عملية بالدولار</span>
                </label>
                
                <label class="flex items-center gap-2 cursor-pointer p-2 hover:bg-gray-50 rounded-lg transition">
                    <input type="checkbox" id="isPersonalCheckbox" class="w-5 h-5 text-indigo-600 rounded focus:ring-indigo-500">
                    <span class="text-sm font-medium text-gray-700">👤 مصروفات شخصية</span>
                </label>
            </div>

            <div id="exchangeRateContainer" class="hidden mb-4">
                <div class="flex flex-col sm:flex-row items-center gap-2">
                    <div class="flex-1 w-full">
                        <input type="number" id="exchangeRate" name="exchange_rate" step="0.0000001" 
                               placeholder="سعر الصرف"
                               class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition text-center">
                    </div>
                    <div class="text-xs text-gray-500 whitespace-nowrap">
                        <span class="font-bold">💱</span> دولار → دينار
                    </div>
                </div>
            </div>
            
            <div class="mb-5">
                <input type="text" id="account_owner" name="account_owner" 
                       placeholder="صاحب الحساب: "
                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition">
                <p class="text-xs text-gray-400 mt-1">📌 يمكنك إضافة اسم الشخص أو الشركة صاحبة الحساب</p>
            </div>
            
            <div class="mb-4">
                <input type="text" id="description" name="description" required 
                       placeholder="البيـــان"
                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-1">📅 التاريخ</label>
                    <input type="date" id="date" name="date" required 
                           class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-1">🖼️ صور (يمكنك اختيار عدة صور)</label>
                    <label class="flex items-center justify-center w-full p-3 rounded-xl border-2 border-dashed border-gray-300 cursor-pointer hover:border-indigo-500 transition bg-gray-50 active:bg-gray-100">
                        <span class="text-gray-500 text-sm">📤 اختر ملفات</span>
                        <input type="file" id="images" name="images[]" accept="image/*" multiple class="hidden">
                    </label>
                    <div id="selectedImagesPreview" class="mt-2 flex flex-wrap gap-2"></div>
                </div>
            </div>

            <div id="currentImagesContainer" class="hidden mb-4">
                <label class="text-xs font-bold text-gray-600 block mb-2">🖼️ الصور الحالية</label>
                <div id="currentImagesList" class="flex flex-wrap gap-2"></div>
            </div>

            {{-- حقل الملاحظات - تصميم جديد مع التسمية بجانب الحقل --}}
            <div class="mb-5 flex items-start gap-3">
                <label class="text-xs font-bold text-gray-600 whitespace-nowrap mt-3">📌 ملاحظات</label>
                <div class="flex-1">
                    <textarea id="notes" name="notes" rows="1" 
                              placeholder="أي تفاصيل إضافية..."
                              class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 resize-none"></textarea>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t border-gray-100">
                <button type="button" onclick="closeModal()" 
                        class="flex-1 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium transition active:scale-95 active:bg-gray-300">
                    إلغاء
                </button>
                <button type="submit" 
                        class="flex-1 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-md transition active:scale-95 flex items-center justify-center gap-2 active:bg-indigo-800">
                    <span>💾</span>
                    <span>حفظ</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- مودال عرض الصور --}}
<div id="galleryModal" class="fixed inset-0 z-[200] hidden items-center justify-center p-4" style="background: rgba(0,0,0,0.75); backdrop-filter: blur(5px);">
    <div class="relative w-full max-w-5xl mx-auto bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden animate-fadeIn border border-white/20">
        
        <div class="absolute top-0 left-0 right-0 flex justify-between items-center p-4 z-10 bg-gradient-to-b from-black/40 to-transparent">
            <div class="flex items-center gap-3">
                <div class="bg-black/60 backdrop-blur-md rounded-full px-4 py-1.5">
                    <span id="galleryCounter" class="text-white text-sm font-medium">
                        <i class="fas fa-image ml-1"></i> صورة 1 من 1
                    </span>
                </div>
                <div class="bg-black/60 backdrop-blur-md rounded-full px-3 py-1.5">
                    <span id="galleryImageInfo" class="text-white text-xs">استخدم الأسهم ← → للتنقل</span>
                </div>
            </div>
            <button onclick="closeGallery()" 
                    class="text-white text-2xl w-10 h-10 rounded-full bg-black/60 backdrop-blur-md hover:bg-red-500/80 transition-all duration-300 flex items-center justify-center hover:scale-110 active:scale-95">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <button onclick="prevImage()" 
                class="absolute left-3 top-1/2 transform -translate-y-1/2 z-20 text-white text-3xl w-12 h-12 rounded-full bg-black/50 backdrop-blur-md hover:bg-indigo-500/80 transition-all duration-300 flex items-center justify-center hover:scale-110 active:scale-95">
            <i class="fas fa-chevron-right"></i>
        </button>
        
        <button onclick="nextImage()" 
                class="absolute right-3 top-1/2 transform -translate-y-1/2 z-20 text-white text-3xl w-12 h-12 rounded-full bg-black/50 backdrop-blur-md hover:bg-indigo-500/80 transition-all duration-300 flex items-center justify-center hover:scale-110 active:scale-95">
            <i class="fas fa-chevron-left"></i>
        </button>
        
        <div class="flex items-center justify-center p-8 pt-20 pb-24 min-h-[500px]">
            <div class="relative max-w-full max-h-[65vh]">
                <img id="galleryMainImage" src="" alt="صورة" 
                     class="max-w-full max-h-[65vh] object-contain rounded-xl shadow-2xl transition-all duration-300">
                <div id="galleryLoader" class="absolute inset-0 flex items-center justify-center bg-black/30 rounded-xl hidden">
                    <div class="w-12 h-12 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
                </div>
            </div>
        </div>
        
        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent">
            <div id="galleryThumbnails" class="flex justify-center gap-3 overflow-x-auto pb-2 px-4"></div>
        </div>
        
        <div class="absolute bottom-4 left-4 z-20">
            <button onclick="downloadCurrentGalleryImage()" 
                    class="bg-black/60 backdrop-blur-md hover:bg-indigo-500/80 text-white w-10 h-10 rounded-full transition-all duration-300 flex items-center justify-center hover:scale-110 active:scale-95">
                <i class="fas fa-download"></i>
            </button>
        </div>
        
        <div class="absolute bottom-4 right-4 z-20">
            <button onclick="toggleFullscreen()" 
                    class="bg-black/60 backdrop-blur-md hover:bg-indigo-500/80 text-white w-10 h-10 rounded-full transition-all duration-300 flex items-center justify-center hover:scale-110 active:scale-95">
                <i class="fas fa-expand"></i>
            </button>
        </div>
    </div>
</div>

{{-- مودال ترحيل الرصيد --}}
<div id="transferModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[250] hidden transition-all duration-300 p-4">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden w-full max-w-md mx-auto animate-fadeIn">
        
        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 p-5 text-white">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <span class="text-xl">🔄</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">ترحيل الرصيد المتبقي</h3>
                        <p class="text-xs opacity-90">اختر الصفحة المراد الترحيل إليها</p>
                    </div>
                </div>
                <button onclick="closeTransferModal()" 
                        class="text-white text-2xl w-8 h-8 rounded-full hover:bg-white/20 flex items-center justify-center">
                    &times;
                </button>
            </div>
        </div>
        
        <div class="p-5">
            <div class="bg-amber-50 rounded-xl p-4 mb-5 text-center">
                <div class="text-sm text-gray-600">💰 المبلغ المراد ترحيله</div>
                <div class="text-2xl font-bold text-amber-600">{{ number_format($note->remaining_amount, 2) }} دينار</div>
                <div class="text-xs text-gray-500 mt-1">🔢 من صفحة: {{ $note->serial_number ?? 'بدون رقم' }}</div>
                <div class="text-xs text-gray-500">📋 {{ $note->title }}</div>
                <div class="text-xs text-gray-500">📊 رصيد الصفحة الحالي: {{ number_format($note->total_amount, 2) }} دينار</div>
            </div>
            
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-3">📌 اختر الصفحة الوجهة</label>
                
                <select id="transfer_target_select" data-dropdown-parent="#transferModal" class="searchable-select w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition bg-white">
                    <option value="">-- اختر الصفحة --</option>
                    @php
                        $targetNotes = App\Models\Note::forUser()
                            ->where('id', '>', $note->id)
                            ->where('status', 'open')
                            ->orderBy('id', 'asc')
                            ->get();
                    @endphp
                    @foreach($targetNotes as $target)
                    <option value="{{ $target->id }}" 
                            data-title="{{ $target->title }}"
                            data-serial="{{ $target->serial_number }}"
                            data-total="{{ number_format($target->total_amount, 2) }}"
                            data-remaining="{{ number_format($target->remaining_amount, 2) }}"
                            data-date="{{ $target->created_at->format('Y-m-d') }}">
                        🔢 {{ $target->serial_number ?? 'بدون رقم' }} - {{ $target->title }} ({{ number_format($target->remaining_amount, 2) }} متبقي)
                    </option>
                    @endforeach
                </select>
                
                <div id="selectedNoteDetails" class="mt-3 hidden">
                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-200">
                        <div class="text-xs text-gray-500 mb-2">📄 تفاصيل الصفحة الوجهة</div>
                        <div class="space-y-1 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">🔢 الرقم:</span>
                                <span id="detail_serial" class="font-medium">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">📋 العنوان:</span>
                                <span id="detail_title" class="font-medium">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">💰 الإجمالي الأصلي:</span>
                                <span id="detail_original_total" class="font-medium">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">⏳ المتبقي الأصلي:</span>
                                <span id="detail_original_remaining" class="font-medium text-green-600">-</span>
                            </div>
                            <div class="flex justify-between border-t pt-1 mt-1">
                                <span class="text-gray-600">💰 الإجمالي بعد الإضافة:</span>
                                <span id="detail_new_total" class="font-bold text-amber-600">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">⏳ المتبقي بعد الإضافة:</span>
                                <span id="detail_new_remaining" class="font-bold text-amber-600">-</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @if($targetNotes->count() == 0)
            <div class="text-center py-4 bg-red-50 rounded-xl text-gray-500">
                <p>❌ لا توجد صفحات متاحة للترحيل</p>
                <p class="text-xs mt-1">الترحيل يتم إلى الصفحات التي تأتي بعد هذه الصفحة</p>
            </div>
            @endif
            
            <div class="flex gap-3 mt-4">
                <button type="button" onclick="closeTransferModal()" 
                        class="flex-1 bg-gray-100 hover:bg-gray-200 py-3 rounded-xl font-medium transition">
                    إلغاء
                </button>
                <button type="button" onclick="confirmTransfer()" 
                        id="confirmTransferBtn"
                        class="flex-1 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white py-3 rounded-xl font-bold transition disabled:opacity-50">
                    تأكيد الترحيل
                </button>
            </div>
        </div>
    </div>
</div>

{{-- NEW: مودال تعديل الصفحة --}}
<div id="editNoteModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[300] hidden transition-all duration-300 p-4">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden w-full max-w-md mx-auto animate-fadeIn">
        
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 p-5 text-white">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <span class="text-xl">✏️</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">تعديل الصفحة</h3>
                        <p class="text-xs opacity-90">تعديل العنوان والمبلغ الإجمالي</p>
                    </div>
                </div>
                <button onclick="closeEditNoteModal()" 
                        class="text-white text-2xl w-8 h-8 rounded-full hover:bg-white/20 flex items-center justify-center">
                    &times;
                </button>
            </div>
        </div>
        
        <div class="p-5">
            <form id="editNoteForm" onsubmit="submitEditNote(event)">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">📝 عنوان الصفحة</label>
                    <input type="text" id="edit_note_title" name="title" required 
                           class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition text-lg">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">💰 المبلغ الإجمالي</label>
                    <input type="number" id="edit_note_total" name="total_amount" step="0.01" required 
                           class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition text-lg font-bold">
                    <div id="edit_note_warning" class="hidden mt-2 bg-red-50 border-r-4 border-red-500 p-3 rounded-lg text-sm text-red-700">
                        ⚠️ <span id="edit_note_warning_text"></span>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-4 mb-4 border border-gray-200">
                    <div class="text-sm text-gray-600 space-y-2">
                        <div class="flex justify-between">
                            <span>💸 المصروفات الحالية:</span>
                            <span id="edit_current_spent" class="font-bold text-red-600">0.00</span>
                        </div>
                        <div class="flex justify-between border-t pt-2">
                            <span>⏳ المتبقي الحالي:</span>
                            <span id="edit_current_remaining" class="font-bold text-green-600">0.00</span>
                        </div>
                        <div class="flex justify-between border-t pt-2 border-amber-300">
                            <span>⏳ المتبقي الجديد:</span>
                            <span id="edit_new_remaining" class="font-bold text-amber-600">0.00</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-4">
                    <button type="button" onclick="closeEditNoteModal()" 
                            class="flex-1 bg-gray-100 hover:bg-gray-200 py-3 rounded-xl font-medium transition active:scale-95">
                        إلغاء
                    </button>
                    <button type="submit" 
                            id="editNoteSubmitBtn"
                            disabled
                            class="flex-1 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white py-3 rounded-xl font-bold transition active:scale-95 flex items-center justify-center gap-2 opacity-50 cursor-not-allowed">
                        <span>💾</span>
                        <span>تحديث</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-fadeIn { animation: fadeIn 0.2s ease-out; }
    
    @media (max-width: 768px) {
        button, [onclick], .cursor-pointer { 
            cursor: pointer; 
            min-height: 48px; 
        }
        .transaction-item:active { 
            transform: scale(0.98); 
            background-color: #f9fafb; 
        }
        .overflow-y-auto { 
            -webkit-overflow-scrolling: touch; 
        }
        input, select, textarea { 
            font-size: 16px !important; 
        }
        input[type="checkbox"] { 
            width: 20px; 
            height: 20px; 
        }
        .container {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
    }
    
    @media (min-width: 1024px) { 
        .transaction-item:hover { 
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    }
    
    .overflow-y-auto::-webkit-scrollbar { width: 4px; }
    .overflow-y-auto::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .overflow-y-auto::-webkit-scrollbar-thumb { background: #c3d5e6; border-radius: 10px; }
    
    #galleryThumbnails::-webkit-scrollbar { height: 4px; }
    #galleryThumbnails::-webkit-scrollbar-track { background: rgba(255,255,255,0.2); border-radius: 10px; }
    #galleryThumbnails::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.5); border-radius: 10px; }
    
    .break-all { word-break: break-all; }
    .break-words { word-break: break-word; }
    
    #galleryMainImage {
        transition: opacity 0.3s ease;
        background: #f5f5f5;
    }
    
    .gallery-thumb {
        transition: all 0.2s ease;
    }
    .gallery-thumb:hover {
        transform: scale(1.05);
    }
    
    #transferModal {
        z-index: 250;
    }
    
    .deleted {
        opacity: 0.5;
        filter: grayscale(0.5);
        text-decoration: line-through;
    }

    #pageSearchWrap:focus-within {
        transform: translateY(-1px);
    }
    #pageSearchInput:focus {
        border-color: #059669;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.22), 0 10px 24px rgba(5, 150, 105, 0.18);
    }
    
    @media print {
        body {
            background: white;
            padding: 0;
            margin: 0;
        }
        .container {
            max-width: 100%;
            padding: 10px;
            margin: 0;
        }
        .bg-gradient-to-r, .shadow-lg, .shadow-md, .shadow-xl {
            box-shadow: none !important;
        }
        .bg-gradient-to-r.from-blue-500.to-purple-600 {
            background: linear-gradient(135deg, #3b82f6, #23967b) !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .bg-white\/10, .bg-white\/20 {
            background: rgba(255,255,255,0.15) !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        button, .print-hide, .text-blue-500, .text-amber-600, .text-red-600 {
            display: none !important;
        }
        .transaction-item {
            break-inside: avoid;
            page-break-inside: avoid;
            border: 1px solid #e5e7eb;
            margin-bottom: 10px;
        }
        .bg-white {
            background: white !important;
        }
        .text-indigo-600 {
            color: #1d4a78 !important;
        }
        .text-gray-800 {
            color: #1f2937 !important;
        }
        .text-gray-500 {
            color: #6b7280 !important;
        }
        body * {
            visibility: visible;
        }
    }
</style>

<script>
// ============================================================
// 🔥 المتغيرات العامة
// ============================================================

let currentNoteId = {{ $note->id }};
let isEditMode = false;
let currentGalleryImages = [];
let currentGalleryIndex = 0;
let deletedImagesIds = [];

const TRANSFER_URL = "{{ route('notes.transfer', ['fromNote' => $note->id, 'toNote' => '__ID__']) }}";

const UPDATE_URL = "{{ route('notes.update-ajax', $note->id) }}";


function getCurrentRoutePrefix() {
    return @json(url('/notes'));
}

let routePrefix = getCurrentRoutePrefix();
let baseUrl = window.location.origin;
let STORE_URL = routePrefix + '/' + currentNoteId + '/transactions';
let DATA_URL = routePrefix + '/' + currentNoteId + '/data';
let transactionsBase = @json(url('/transactions'));

function pageNumberAppearsWhole(text, numberText) {
    if (!text || !numberText) return false;
    var normalized = String(text).replace(/,/g, '');
    var escaped = String(numberText).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    return new RegExp('(^|[^0-9])' + escaped + '([^0-9]|$)').test(normalized);
}

function pageItemMatchesSearch(item, rawQuery) {
    var q = (rawQuery || '').trim().toLowerCase();
    if (q.length < 1) return true;

    var amountQuery = q.replace(/[, ،٬]/g, '').replace(/٫/g, '.');
    var isExactAmount = /^\d+(\.\d{1,2})?$/.test(amountQuery);
    var fields = [
        item.dataset.description || '',
        item.dataset.notes || '',
        item.dataset.accountOwner || '',
        item.dataset.project || '',
        item.dataset.expense || '',
        item.dataset.date || ''
    ];

    if (isExactAmount) {
        var itemAmount = parseFloat(String(item.dataset.amount || '').replace(/,/g, ''));
        var wanted = parseFloat(amountQuery);
        if (!isNaN(itemAmount) && !isNaN(wanted) && Math.abs(itemAmount - wanted) < 0.001) {
            return true;
        }
        return fields.some(function(field) {
            return pageNumberAppearsWhole(field, amountQuery);
        });
    }

    return fields.some(function(field) {
        return field.toLowerCase().indexOf(q) !== -1;
    });
}

function applyPageSearch() {
    var input = document.getElementById('pageSearchInput');
    var clearBtn = document.getElementById('pageSearchClear');
    var meta = document.getElementById('pageSearchMeta');
    var emptySearch = document.getElementById('pageSearchEmpty');
    if (!input) return;

    var query = input.value.trim();
    var items = document.querySelectorAll('.transaction-item');
    var visible = 0;

    items.forEach(function(item) {
        var match = pageItemMatchesSearch(item, query);
        item.classList.toggle('hidden', !match);
        if (match) visible += 1;
    });

    if (clearBtn) {
        if (query) {
            clearBtn.classList.remove('hidden');
            clearBtn.classList.add('flex');
        } else {
            clearBtn.classList.add('hidden');
            clearBtn.classList.remove('flex');
        }
    }

    if (meta) {
        if (query) {
            meta.classList.remove('hidden');
            meta.textContent = 'نتائج هذه الصفحة: ' + visible + ' من ' + items.length;
        } else {
            meta.classList.add('hidden');
            meta.textContent = '';
        }
    }

    if (emptySearch) {
        emptySearch.classList.toggle('hidden', !(query && visible === 0 && items.length > 0));
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var input = document.getElementById('pageSearchInput');
    var clearBtn = document.getElementById('pageSearchClear');
    if (!input) return;

    input.addEventListener('input', applyPageSearch);
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            input.value = '';
            applyPageSearch();
            input.focus();
        });
    }
});

// ============================================================
// 🖨️ دالة الطباعة
// ============================================================

function printNote() {
    const noteTitle = document.querySelector('h1').innerText;
    const serialNumber = document.querySelector('.bg-white\\/20 .font-bold')?.innerText || 'جديد';
    const totalAmount = document.getElementById('totalAmount')?.innerText || '0';
    const spentAmount = document.getElementById('spentAmount')?.innerText || '0';
    const remainingAmount = document.getElementById('remainingAmount')?.innerText || '0';
    const searchQuery = (document.getElementById('pageSearchInput')?.value || '').trim();
    const isSearchPrint = searchQuery.length > 0;
    const allItems = Array.from(document.querySelectorAll('.transaction-item'));
    const sourceItems = isSearchPrint
        ? allItems.filter(item => !item.classList.contains('hidden'))
        : allItems;

    if (isSearchPrint && sourceItems.length === 0) {
        showMessage('لا توجد نتائج بحث للطباعة', 'warning');
        return;
    }

    const itemsCount = sourceItems.length;
    let resultsTotal = 0;
    
    const transactionItems = [];
    sourceItems.forEach((item, index) => {
        const rawAmount = parseFloat(String(item.dataset.amount || '').replace(/,/g, ''));
        if (!isNaN(rawAmount)) resultsTotal += rawAmount;
        const amount = item.querySelector('.font-bold.text-xl')?.innerText || '';
        const accountOwnerSpan = item.querySelector('.bg-green-50');
        const accountOwner = accountOwnerSpan ? accountOwnerSpan.innerText.replace('👤 ', '') : '';
        const description = item.querySelector('.text-gray-800.font-medium')?.innerText || '';
        const projectSpan = Array.from(item.querySelectorAll('.bg-gray-100, .bg-blue-50')).find(el => el.innerText.includes('📁'));
        const project = projectSpan ? projectSpan.innerText.replace('📁 ', '').replace('بدون مشروع', '').trim() : '';
        const dateSpan = Array.from(item.querySelectorAll('.bg-gray-100')).find(el => el.innerText.includes('📅'));
        const date = dateSpan ? dateSpan.innerText.replace('📅 ', '') : '';
        const expenseTypeSpan = Array.from(item.querySelectorAll('.bg-purple-100, .bg-gray-100')).find(el => el.innerText.includes('🏷️'));
        const expenseType = expenseTypeSpan ? expenseTypeSpan.innerText.replace('🏷️ ', '').replace('بدون نوع', '').trim() : '';
        const notesDiv = item.querySelector('.border-l-2');
        const notes = notesDiv ? notesDiv.innerText.replace('📌 ', '') : '';
        const isUncategorized = item.classList.contains('border-r-red-500');
        
        let category = '';
        if (project && project !== '') {
            category = `📁 ${project}`;
        } else if (expenseType && expenseType !== '') {
            category = `🏷️ ${expenseType}`;
        } else if (isUncategorized) {
            category = '⚠️ غير مصنف';
        } else {
            category = '—';
        }
        
        transactionItems.push({
            number: index + 1,
            amount,
            accountOwner,
            description,
            category,
            date,
            notes,
            isUncategorized
        });
    });

    const formattedResultsTotal = resultsTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const printTitle = isSearchPrint ? 'تقرير نتائج البحث' : 'طباعة الصفحة';
    const headerMeta = isSearchPrint
        ? `<p>🔍 كلمة البحث: ${escapeHtml(searchQuery)}</p><p>🔢 رقم الصفحة: ${escapeHtml(serialNumber)}</p>`
        : `<p>🔢 رقم الصفحة: ${escapeHtml(serialNumber)} | 📋 عدد البنود: ${itemsCount}</p>`;
    const statsHtml = isSearchPrint
        ? `<div class="stats-grid">
                <div class="stat-card green"><div class="label">💰 إجمالي النتائج</div><div class="value">${formattedResultsTotal}</div></div>
                <div class="stat-card blue"><div class="label">📋 عدد النتائج</div><div class="value">${itemsCount}</div></div>
           </div>`
        : `<div class="stats-grid">
                <div class="stat-card blue"><div class="label">💰 الإجمالي</div><div class="value">${totalAmount}</div></div>
                <div class="stat-card green"><div class="label">💸 المصروف</div><div class="value">${spentAmount}</div></div>
                <div class="stat-card purple"><div class="label">⏳ المتبقي</div><div class="value">${remainingAmount}</div></div>
           </div>`;
    
    const printHtml = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>${printTitle} - ${escapeHtml(noteTitle)}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Segoe UI', 'Tahoma', 'Arial', sans-serif; padding: 15px; background: white; font-size: 14px; line-height: 1.5; }
                .print-container { max-width: 1200px; margin: 0 auto; }
                .print-header { text-align: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 3px solid #2f6093; }
                .print-header h1 { font-size: 24px; color: #1e40af; margin-bottom: 5px; }
                .print-header h3 { font-size: 18px; color: #374151; margin-bottom: 8px; }
                .print-header p { font-size: 12px; color: #6b7280; margin: 3px 0; }
                .stats-grid { display: flex; justify-content: space-between; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
                .stat-card { flex: 1; border-radius: 16px; padding: 15px; text-align: center; color: white; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .stat-card.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
                .stat-card.green { background: linear-gradient(135deg, #10b981, #059669); }
                .stat-card.purple { background: linear-gradient(135deg, #23967b, #177864); }
                .stat-card .label { font-size: 12px; opacity: 0.9; margin-bottom: 5px; }
                .stat-card .value { font-size: 22px; font-weight: bold; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th { background: #f3f4f6; border-bottom: 2px solid #2f6093; padding: 12px 10px; text-align: right; font-size: 12px; font-weight: bold; }
                td { border-bottom: 1px solid #e5e7eb; padding: 10px; font-size: 12px; vertical-align: top; }
                .account-owner { color: #15803d; font-size: 11px; font-weight: bold; margin-bottom: 5px; display: inline-block; background: #dcfce7; padding: 2px 8px; border-radius: 20px; }
                .description-text { font-weight: 500; margin-bottom: 3px; }
                .notes-text { color: #6b7280; font-size: 10px; margin-top: 5px; padding-top: 3px; border-top: 1px dashed #e5e7eb; }
                .category-badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 10px; }
                .category-project { background: #dbeafe; color: #1e40af; }
                .category-personal { background: #f3e8ff; color: #6b21a5; }
                .category-uncategorized { background: #fee2e2; color: #dc2626; }
                .print-footer { margin-top: 25px; padding-top: 15px; border-top: 1px solid #e5e7eb; text-align: center; font-size: 11px; color: #9ca3af; }
                @media print { body { margin: 0; padding: 10px; } @page { size: A4; margin: 8mm; } .stat-card, tr { break-inside: avoid; } }
            </style>
        </head>
        <body>
            <div class="print-container">
                <div class="print-header">
                    <h1>منظومة إنجاز الماليـة</h1>
                    <h3>${escapeHtml(noteTitle)}</h3>
                    ${isSearchPrint ? '<p style="font-size:16px;color:#047857;font-weight:bold;margin-top:6px;">تقرير نتائج البحث</p>' : ''}
                    ${headerMeta}
                    <p>📅 تاريخ الطباعة: ${new Date().toLocaleDateString('ar-EG')} - ${new Date().toLocaleTimeString('ar-EG')}</p>
                </div>
                
                ${statsHtml}
                
                <table cellspacing="0">
                    <thead>
                        <tr><th style="width: 5%">#</th><th style="width: 12%">المبلغ</th><th style="width: 35%">البيان / التفاصيل</th><th style="width: 18%">التصنيف</th><th style="width: 10%">التاريخ</th><th style="width: 20%">صاحب الحساب</th></tr>
                    </thead>
                    <tbody>
                        ${transactionItems.map(t => {
                            let categoryClass = 'category-uncategorized';
                            if (t.category.includes('📁')) categoryClass = 'category-project';
                            else if (t.category.includes('🏷️')) categoryClass = 'category-personal';
                            return `<tr><td style="text-align: center;">${t.number}</td><td style="font-weight: bold; color: #1d4a78; white-space: nowrap;">${t.amount}</td><td><div class="description-text">${escapeHtml(t.description)}</div>${t.notes ? `<div class="notes-text">📌 ${escapeHtml(t.notes)}</div>` : ''}</td><td>${t.category !== '—' ? `<span class="category-badge ${categoryClass}">${escapeHtml(t.category)}</span>` : '—'}</td><td style="white-space: nowrap;">${t.date || '—'}</td><td>${t.accountOwner ? `<span class="account-owner">👤 ${escapeHtml(t.accountOwner)}</span>` : '—'}</td></tr>`;
                        }).join('')}
                    </tbody>
                </table>
                
                <div class="print-footer">
                    <p>تم إنشاء هذا التقرير بواسطة منظومة إنجاز الماليـة</p>
                    <p>جميع الحقوق محفوظة © ${new Date().getFullYear()}</p>
                </div>
            </div>
            <script>
                setTimeout(function() { window.print(); setTimeout(function() { window.close(); }, 500); }, 500);
            <\/script>
        </body>
        </html>
    `;
    
    const printWindow = window.open('', '_blank', 'width=900,height=700,scrollbars=yes,resizable=yes');
    if (printWindow) {
        printWindow.document.write(printHtml);
        printWindow.document.close();
    } else {
        const iframe = document.createElement('iframe');
        iframe.style.position = 'fixed';
        iframe.style.top = '-9999px';
        iframe.style.left = '-9999px';
        iframe.style.width = '1px';
        iframe.style.height = '1px';
        iframe.style.border = 'none';
        document.body.appendChild(iframe);
        const iframeDoc = iframe.contentWindow || iframe.contentDocument;
        iframeDoc.document.open();
        iframeDoc.document.write(printHtml);
        iframeDoc.document.close();
        setTimeout(() => showMessage('✅ جاهز للطباعة', 'success'), 800);
    }
}

// ============================================================
// 💵 معالجة Checkbox
// ============================================================

const isDollarCheckbox = document.getElementById('isDollarCheckbox');
const isPersonalCheckbox = document.getElementById('isPersonalCheckbox');
const exchangeRateContainer = document.getElementById('exchangeRateContainer');
const amountInput = document.getElementById('amount');
const projectSelect = document.getElementById('project_id');
const descriptionInput = document.getElementById('description');
const amountLabel = document.getElementById('amountLabel');
const expenseTypeSelect = document.getElementById('expense_type_select');
const imagesInput = document.getElementById('images');
const selectedImagesPreview = document.getElementById('selectedImagesPreview');

if (imagesInput) {
    imagesInput.addEventListener('change', function(e) {
        selectedImagesPreview.innerHTML = '';
        if (this.files.length > 0) {
            Array.from(this.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const imgDiv = document.createElement('div');
                    imgDiv.className = 'relative w-16 h-16 rounded-lg overflow-hidden border-2 border-indigo-300';
                    imgDiv.innerHTML = `<img src="${ev.target.result}" class="w-full h-full object-cover"><span class="absolute bottom-0 right-0 bg-indigo-600 text-white text-xs px-1 rounded-tl-lg">${index + 1}</span>`;
                    selectedImagesPreview.appendChild(imgDiv);
                };
                reader.readAsDataURL(file);
            });
        }
    });
}

if (isDollarCheckbox) {
    isDollarCheckbox.addEventListener('change', function() {
        if (this.checked) {
            exchangeRateContainer.classList.remove('hidden');
            amountLabel.innerHTML = '💵 المبلغ بالدولار <span class="text-red-500">*</span>';
            amountInput.placeholder = '0.00';
        } else {
            exchangeRateContainer.classList.add('hidden');
            amountLabel.innerHTML = '💰 المبلغ <span class="text-red-500">*</span>';
            amountInput.placeholder = '0.00';
        }
    });
}

if (isPersonalCheckbox) {
    isPersonalCheckbox.addEventListener('change', function() {
        const projectContainerDiv = document.getElementById('projectContainer');
        const expenseTypeContainerDiv = document.getElementById('expenseTypeContainer');
        
        if (this.checked) {
            if (projectContainerDiv) projectContainerDiv.classList.add('hidden');
            if (expenseTypeContainerDiv) expenseTypeContainerDiv.classList.remove('hidden');
        } else {
            if (projectContainerDiv) projectContainerDiv.classList.remove('hidden');
            if (expenseTypeContainerDiv) expenseTypeContainerDiv.classList.add('hidden');
            if (expenseTypeSelect) {
                expenseTypeSelect.value = '';
                refreshSearchSelect(expenseTypeSelect);
            }
        }
    });
}

// ============================================================
// 🔄 دوال ترحيل الرصيد
// ============================================================

const transferSelect = document.getElementById('transfer_target_select');
const selectedNoteDetails = document.getElementById('selectedNoteDetails');
const amountToTransfer = {{ $note->remaining_amount }};

if (transferSelect) {
    transferSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const targetId = this.value;
        
        if (targetId && targetId !== '') {
            const serial = selectedOption.getAttribute('data-serial') || 'بدون رقم';
            const title = selectedOption.getAttribute('data-title');
            const totalOriginal = selectedOption.getAttribute('data-total');
            const remainingOriginal = selectedOption.getAttribute('data-remaining');
            
            const totalOriginalNum = parseFloat(totalOriginal.replace(/,/g, ''));
            const remainingOriginalNum = parseFloat(remainingOriginal.replace(/,/g, ''));
            
            const newTotal = (totalOriginalNum + amountToTransfer).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            const newRemaining = (remainingOriginalNum + amountToTransfer).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            
            document.getElementById('detail_serial').innerHTML = serial;
            document.getElementById('detail_title').innerHTML = title;
            document.getElementById('detail_original_total').innerHTML = totalOriginal + ' دينار';
            document.getElementById('detail_original_remaining').innerHTML = remainingOriginal + ' دينار';
            document.getElementById('detail_new_total').innerHTML = newTotal + ' دينار';
            document.getElementById('detail_new_remaining').innerHTML = newRemaining + ' دينار';
            
            selectedNoteDetails.classList.remove('hidden');
        } else {
            selectedNoteDetails.classList.add('hidden');
        }
    });
}

function openTransferModal() {
    const modal = document.getElementById('transferModal');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    if (transferSelect) {
        transferSelect.value = '';
        refreshSearchSelect(transferSelect);
    }
    if (selectedNoteDetails) selectedNoteDetails.classList.add('hidden');
}

function closeTransferModal() {
    const modal = document.getElementById('transferModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function confirmTransfer() {
    const select = document.getElementById('transfer_target_select');
    const targetId = select.value;
    
    if (!targetId || targetId === '') {
        showMessage('الرجاء اختيار صفحة الوجهة', 'error');
        return;
    }
    
    const fromNoteId = currentNoteId;
    const btn = document.getElementById('confirmTransferBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin mx-auto"></div>';
    btn.disabled = true;
    
    const url = TRANSFER_URL.replace('__ID__', targetId);
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            from_note_id: fromNoteId,
            to_note_id: targetId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            closeTransferModal();
            setTimeout(() => location.reload(), 1500);
        } else {
            showMessage(data.message, 'error');
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('حدث خطأ أثناء الترحيل: ' + error.message, 'error');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// ============================================================
// 🖼️ معرض الصور
// ============================================================

function openGallery(transactionId) {
    showMessage('جاري تحميل الصور...', 'info');
    
    fetch(transactionsBase + '/' + transactionId + '/images')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.images.length > 0) {
                currentGalleryImages = data.images;
                currentGalleryIndex = 0;
                updateGalleryDisplay();
                
                const modal = document.getElementById('galleryModal');
                modal.classList.remove('hidden');
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            } else {
                showMessage('لا توجد صور لهذا البند', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('حدث خطأ في تحميل الصور', 'error');
        });
}

function updateGalleryDisplay() {
    const mainImage = document.getElementById('galleryMainImage');
    const counter = document.getElementById('galleryCounter');
    const thumbnailsContainer = document.getElementById('galleryThumbnails');
    const loader = document.getElementById('galleryLoader');
    const imageInfo = document.getElementById('galleryImageInfo');
    
    if (!currentGalleryImages[currentGalleryIndex]) return;
    
    counter.innerHTML = `<i class="fas fa-image ml-1"></i> ${currentGalleryIndex + 1} / ${currentGalleryImages.length}`;
    if (imageInfo) imageInfo.innerHTML = `${currentGalleryIndex + 1} / ${currentGalleryImages.length}`;
    
    if (loader) loader.classList.remove('hidden');
    mainImage.style.opacity = '0';
    
    const img = new Image();
    img.onload = function() {
        mainImage.src = currentGalleryImages[currentGalleryIndex].url;
        mainImage.style.opacity = '1';
        if (loader) loader.classList.add('hidden');
    };
    img.onerror = function() {
        mainImage.src = 'https://placehold.co/800x600?text=خطأ+في+تحميل+الصورة';
        if (loader) loader.classList.add('hidden');
    };
    img.src = currentGalleryImages[currentGalleryIndex].url;
    
    thumbnailsContainer.innerHTML = '';
    currentGalleryImages.forEach((img, index) => {
        const thumb = document.createElement('div');
        thumb.className = `gallery-thumb relative flex-shrink-0 w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden cursor-pointer transition-all duration-300 ${index === currentGalleryIndex ? 'ring-2 ring-indigo-500 scale-105 shadow-lg' : 'opacity-60 hover:opacity-100'}`;
        thumb.innerHTML = `<img src="${img.url}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/100?text=خطأ'">${index === currentGalleryIndex ? '<div class="absolute inset-0 bg-indigo-500/20"></div>' : ''}`;
        thumb.onclick = () => {
            currentGalleryIndex = index;
            updateGalleryDisplay();
        };
        thumbnailsContainer.appendChild(thumb);
    });
    
    if (thumbnailsContainer.children[currentGalleryIndex]) {
        thumbnailsContainer.children[currentGalleryIndex].scrollIntoView({
            behavior: 'smooth',
            block: 'nearest',
            inline: 'center'
        });
    }
}

function prevImage() {
    if (currentGalleryImages.length > 0) {
        currentGalleryIndex = (currentGalleryIndex - 1 + currentGalleryImages.length) % currentGalleryImages.length;
        updateGalleryDisplay();
    }
}

function nextImage() {
    if (currentGalleryImages.length > 0) {
        currentGalleryIndex = (currentGalleryIndex + 1) % currentGalleryImages.length;
        updateGalleryDisplay();
    }
}

function closeGallery() {
    const modal = document.getElementById('galleryModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
    document.body.style.overflow = '';
    currentGalleryImages = [];
    currentGalleryIndex = 0;
}

function downloadCurrentGalleryImage() {
    if (currentGalleryImages[currentGalleryIndex]) {
        const link = document.createElement('a');
        link.href = currentGalleryImages[currentGalleryIndex].url;
        link.download = 'image_' + Date.now() + '.jpg';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        showMessage('جاري تحميل الصورة...', 'success');
    }
}

function toggleFullscreen() {
    const modalContent = document.querySelector('#galleryModal .bg-white\\/95');
    if (!document.fullscreenElement) {
        modalContent.requestFullscreen();
    } else {
        document.exitFullscreen();
    }
}

// ============================================================
// 💬 دوال مساعدة
// ============================================================

function showMessage(message, type = 'success') {
    let bgColor = type === 'success' ? 'bg-green-500' : (type === 'error' ? 'bg-red-500' : 'bg-blue-500');
    let msgDiv = document.createElement('div');
    msgDiv.className = `fixed top-20 left-1/2 transform -translate-x-1/2 ${bgColor} text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl shadow-lg z-[200] animate-fadeIn text-sm sm:text-base`;
    msgDiv.style.minWidth = '200px';
    msgDiv.style.textAlign = 'center';
    msgDiv.style.zIndex = '9999';
    msgDiv.innerHTML = message;
    document.body.appendChild(msgDiv);
    setTimeout(() => {
        msgDiv.style.opacity = '0';
        setTimeout(() => msgDiv.remove(), 300);
    }, 2000);
}

// ============================================================
// 📝 إرسال النموذج
// ============================================================

document.getElementById('transactionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let isDollar = isDollarCheckbox ? isDollarCheckbox.checked : false;
    let isPersonal = isPersonalCheckbox ? isPersonalCheckbox.checked : false;
    let exchangeRate = parseFloat(document.getElementById('exchangeRate')?.value) || 0;
    let enteredAmount = parseFloat(amountInput.value) || 0;
    
    let expenseTypeId = null;
    if (isPersonal && expenseTypeSelect) {
        expenseTypeId = expenseTypeSelect.value;
        if (!expenseTypeId) {
            showMessage('الرجاء اختيار نوع المصروف', 'error');
            return;
        }
    }
    
    if (isDollar && exchangeRate <= 0) {
        showMessage('الرجاء إدخال سعر الصرف', 'error');
        return;
    }

    let libyanAmount = enteredAmount;
    let dollarAmount = enteredAmount;
    
    if (isDollar && exchangeRate > 0) {
        libyanAmount = Math.round((enteredAmount * exchangeRate + Number.EPSILON) * 100) / 100;
    }
    
    let description = descriptionInput.value;
    if (isDollar && exchangeRate > 0) {
        description = description + ` (القيمة بالدولار: ${dollarAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})} بسعر صرف ${exchangeRate.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 7})})`;
    }
    
    let notesText = document.getElementById('notes').value || '';
    
    let projectId = projectSelect.value;
    if (isPersonal) {
        projectId = '';
    }
    
    let formData = new FormData(this);
    let transactionId = document.getElementById('transaction_id').value;
    
    formData.set('amount', libyanAmount);
    formData.set('description', description);
    formData.set('notes', notesText);
    
    // إرسال expense_type_id فقط
    if (expenseTypeId) {
        formData.set('expense_type_id', expenseTypeId);
    }
    
    formData.delete('project_id');
    formData.append('project_id', projectId || '');
    
    if (deletedImagesIds.length > 0) {
        formData.append('deleted_images', JSON.stringify(deletedImagesIds));
    }
    
    if (isDollar) {
        formData.append('exchange_rate', exchangeRate);
        formData.append('dollar_amount', dollarAmount);
    }
    formData.append('is_personal', isPersonal ? '1' : '0');
    formData.append('is_dollar', isDollar ? '1' : '0');
    
    let url = isEditMode ? transactionsBase + '/' + transactionId + '/ajax' : STORE_URL;
    
    if (isEditMode) {
        formData.append('_method', 'PUT');
    }
    
    let submitBtn = this.querySelector('button[type="submit"]');
    let originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>';
    submitBtn.disabled = true;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(response => {
        if (response.success) {
            closeModal();
            showMessage(response.message, 'success');
            setTimeout(() => location.reload(), 600);
        } else {
            showMessage(response.message || 'حدث خطأ', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('حدث خطأ في الاتصال', 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// ✅ دالة فتح مودال الإضافة مع التركيز التلقائي على حقل المبلغ
function openAddModal() {
    isEditMode = false;
    deletedImagesIds = [];
    document.getElementById('modalTitle').innerHTML = '➕ إضافة بند جديد';
    document.getElementById('transactionForm').reset();
    document.getElementById('transaction_id').value = '';
    document.getElementById('currentImagesContainer').classList.add('hidden');
    selectedImagesPreview.innerHTML = '';
    document.getElementById('date').value = new Date().toLocaleDateString('en-CA');
    
    if (isDollarCheckbox) isDollarCheckbox.checked = false;
    if (isPersonalCheckbox) isPersonalCheckbox.checked = false;
    if (exchangeRateContainer) exchangeRateContainer.classList.add('hidden');
    if (amountLabel) amountLabel.innerHTML = '💰 المبلغ <span class="text-red-500">*</span>';
    
    const projectContainerDiv = document.getElementById('projectContainer');
    const expenseTypeContainerDiv = document.getElementById('expenseTypeContainer');
    
    if (projectContainerDiv) projectContainerDiv.classList.remove('hidden');
    if (expenseTypeContainerDiv) expenseTypeContainerDiv.classList.add('hidden');
    
    if (expenseTypeSelect) {
        expenseTypeSelect.value = '';
        refreshSearchSelect(expenseTypeSelect);
    }
    refreshSearchSelect(document.getElementById('project_id'));
    
    if (document.getElementById('account_owner')) {
        document.getElementById('account_owner').value = '';
    }
    
    document.getElementById('transactionModal').classList.remove('hidden');
    document.getElementById('transactionModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    // ✅ التركيز التلقائي على حقل المبلغ
    setTimeout(() => {
        const amountField = document.getElementById('amount');
        if (amountField) {
            amountField.focus();
            amountField.select();
        }
    }, 150);
}

function openEditModal(id) {
    isEditMode = true;
    deletedImagesIds = [];
    
    // ✅ استخدم DATA_URL (المعرفة في الأعلى)
    fetch(DATA_URL)
        .then(response => response.json())
        .then(data => {
            let transaction = data.transactions.find(t => t.id == id);
            if (transaction) {
                document.getElementById('transaction_id').value = transaction.id;
                
                let amountValue = transaction.amount.replace(/,/g, '');
                document.getElementById('amount').value = amountValue;
                
                document.getElementById('description').value = transaction.description;
                document.getElementById('project_id').value = transaction.project_id || '';
                refreshSearchSelect(document.getElementById('project_id'));
                document.getElementById('date').value = transaction.date;
                
                document.getElementById('notes').value = transaction.notes || '';
                
                if (document.getElementById('account_owner')) {
                    document.getElementById('account_owner').value = transaction.account_owner || '';
                }
                
                document.getElementById('modalTitle').innerHTML = '✏️ تعديل بند';
                
                // معالجة الدولار
                if (isDollarCheckbox) isDollarCheckbox.checked = false;
                if (exchangeRateContainer) exchangeRateContainer.classList.add('hidden');
                if (amountLabel) amountLabel.innerHTML = '💰 المبلغ <span class="text-red-500">*</span>';
                amountInput.placeholder = '0.00';
                
                if (transaction.is_dollar === true && transaction.dollar_amount) {
                    if (isDollarCheckbox) isDollarCheckbox.checked = true;
                    if (exchangeRateContainer) exchangeRateContainer.classList.remove('hidden');
                    if (amountLabel) amountLabel.innerHTML = '💵 المبلغ بالدولار <span class="text-red-500">*</span>';
                    
                    document.getElementById('amount').value = transaction.dollar_amount;
                    
                    const exchangeRateInput = document.getElementById('exchangeRate');
                    if (exchangeRateInput && transaction.exchange_rate) {
                        exchangeRateInput.value = transaction.exchange_rate;
                    }
                }
                
                // معالجة النوع (مشروع / شخصي)
                const projectContainerDiv = document.getElementById('projectContainer');
                const expenseTypeContainerDiv = document.getElementById('expenseTypeContainer');
                const currentImagesContainer = document.getElementById('currentImagesContainer');
                const currentImagesList = document.getElementById('currentImagesList');
                
                if (transaction.expense_type_id) {
                    if (isPersonalCheckbox) isPersonalCheckbox.checked = true;
                    if (expenseTypeContainerDiv) expenseTypeContainerDiv.classList.remove('hidden');
                    if (projectContainerDiv) projectContainerDiv.classList.add('hidden');
                    
                    if (expenseTypeSelect) {
                        expenseTypeSelect.value = transaction.expense_type_id;
                        refreshSearchSelect(expenseTypeSelect);
                    }
                } else {
                    if (isPersonalCheckbox) isPersonalCheckbox.checked = false;
                    if (expenseTypeContainerDiv) expenseTypeContainerDiv.classList.add('hidden');
                    if (projectContainerDiv) projectContainerDiv.classList.remove('hidden');
                    if (expenseTypeSelect) {
                        expenseTypeSelect.value = '';
                        refreshSearchSelect(expenseTypeSelect);
                    }
                }
                
                // عرض الصور الحالية
                if (transaction.images && transaction.images.length > 0) {
                    currentImagesContainer.classList.remove('hidden');
                    currentImagesList.innerHTML = '';
                    transaction.images.forEach(img => {
                        const imgDiv = document.createElement('div');
                        imgDiv.className = 'relative w-20 h-20 rounded-lg overflow-hidden border-2 border-gray-300 group';
                        imgDiv.setAttribute('data-image-id', img.id);
                        imgDiv.innerHTML = `
                            <img src="${img.url}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/100?text=خطأ'">
                            <button type="button" onclick="markImageForDelete(${img.id}, this)" 
                                    class="absolute top-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs opacity-0 group-hover:opacity-100 transition">
                                ✕
                            </button>
                        `;
                        currentImagesList.appendChild(imgDiv);
                    });
                } else {
                    currentImagesContainer.classList.add('hidden');
                }
                
                document.getElementById('transactionModal').classList.remove('hidden');
                document.getElementById('transactionModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('فشل تحميل البيانات', 'error');
        });
}
function markImageForDelete(imageId, btnElement) {
    const imgDiv = btnElement.closest('.relative');
    if (imgDiv && !imgDiv.classList.contains('deleted')) {
        imgDiv.classList.add('deleted', 'opacity-50', 'line-through');
        deletedImagesIds.push(imageId);
        document.getElementById('deleted_images').value = JSON.stringify(deletedImagesIds);
    }
}

function deleteTransaction(id) {
    if (!confirm('⚠️ هل أنت متأكد من حذف هذا البند؟')) return;
    
    // ✅ استخدم POST بدلاً من DELETE مع _method
    fetch(transactionsBase + '/' + id + '/ajax', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            _method: 'DELETE'
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error('Server returned ' + response.status + ': ' + text.substring(0, 100));
            });
        }
        return response.json();
    })
    .then(response => {
        if (response.success) {
            showMessage(response.message, 'success');
            setTimeout(() => location.reload(), 500);
        } else {
            showMessage(response.message || 'حدث خطأ', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('حدث خطأ أثناء الحذف: ' + error.message, 'error');
    });
}
function closeModal() {
    let modal = document.getElementById('transactionModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
    document.body.style.overflow = '';
    selectedImagesPreview.innerHTML = '';
    if (imagesInput) imagesInput.value = '';
    deletedImagesIds = [];
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener('keydown', function(e) {
    const galleryModal = document.getElementById('galleryModal');
    if (galleryModal && !galleryModal.classList.contains('hidden')) {
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            nextImage();
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            prevImage();
        } else if (e.key === 'Escape') {
            closeGallery();
        }
    }
    
    if (e.key === 'Escape') {
        closeModal();
    }
});

document.getElementById('galleryModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeGallery();
    }
});

// ============================================================
// NEW: ✏️ دوال تعديل الصفحة
// ============================================================

let editNoteCurrentSpent = 0;
let editNoteCurrentRemaining = 0;

function openEditNoteModal() {
    const noteId = currentNoteId;
    
    // جلب بيانات الصفحة
    fetch(routePrefix + '/' + noteId + '/edit-ajax')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const note = data.note;
                document.getElementById('edit_note_title').value = note.title;
                document.getElementById('edit_note_total').value = note.total_amount;
                
                editNoteCurrentSpent = parseFloat(note.spent_amount || 0);
                editNoteCurrentRemaining = parseFloat(note.remaining_amount || 0);
                
                document.getElementById('edit_current_spent').textContent = editNoteCurrentSpent.toFixed(2);
                document.getElementById('edit_current_remaining').textContent = editNoteCurrentRemaining.toFixed(2);
                document.getElementById('edit_new_remaining').textContent = editNoteCurrentRemaining.toFixed(2);
                
                document.getElementById('edit_note_warning').classList.add('hidden');
                
                // ✅ تفعيل زر التحديث (لأن المبلغ الحالي صحيح)
                const submitBtn = document.getElementById('editNoteSubmitBtn');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                
                document.getElementById('editNoteModal').classList.remove('hidden');
                document.getElementById('editNoteModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('فشل تحميل بيانات الصفحة', 'error');
        });
}
function closeEditNoteModal() {
    document.getElementById('editNoteModal').classList.add('hidden');
    document.getElementById('editNoteModal').style.display = 'none';
    document.body.style.overflow = '';
}

function submitEditNote(e) {
    e.preventDefault();
    
    const noteId = currentNoteId;
    const title = document.getElementById('edit_note_title').value;
    const totalAmount = parseFloat(document.getElementById('edit_note_total').value);
    
    if (!title || !totalAmount || totalAmount <= 0) {
        showMessage('الرجاء إدخال عنوان ومبلغ صحيح', 'error');
        return;
    }
    
    if (totalAmount < editNoteCurrentSpent) {
        const warningDiv = document.getElementById('edit_note_warning');
        const warningText = document.getElementById('edit_note_warning_text');
        warningText.textContent = '⚠️ المبلغ الإجمالي (' + totalAmount.toFixed(2) + ') أقل من المصروفات الحالية (' + editNoteCurrentSpent.toFixed(2) + ')';
        warningDiv.classList.remove('hidden');
        return;
    }
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>';
    submitBtn.disabled = true;
    
    // ✅ التعديل هنا: استخدم POST بدل PUT مع _method
    fetch(UPDATE_URL, {
        method: 'POST',  // ✅ غير من PUT إلى POST
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            _method: 'PUT',  // ✅ أضف هذا السطر
            title: title,
            total_amount: totalAmount
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error('Server returned ' + response.status + ': ' + text.substring(0, 100));
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            closeEditNoteModal();
            document.querySelector('h1').textContent = data.note.title;
            document.getElementById('totalAmount').textContent = data.note.total_amount;
            document.getElementById('remainingAmount').textContent = data.note.remaining_amount;
            document.getElementById('spentAmount').textContent = data.note.spent_amount;
            
            const transferBtn = document.querySelector('button[onclick="openTransferModal()"]');
            if (transferBtn) {
                const newRemaining = parseFloat(data.note.remaining_amount.replace(/,/g, ''));
                transferBtn.innerHTML = '<span>🔄</span><span>ترحيل المتبقي (' + newRemaining.toFixed(2) + ')</span>';
            }
        } else {
            showMessage(data.message, 'error');
        }
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('حدث خطأ أثناء التحديث: ' + error.message, 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// استمع لتغير المبلغ في مودال التعديل
document.addEventListener('DOMContentLoaded', function() {
    const totalInput = document.getElementById('edit_note_total');
    const submitBtn = document.getElementById('editNoteSubmitBtn');
    
    if (totalInput && submitBtn) {
        totalInput.addEventListener('input', function() {
            const value = parseFloat(this.value) || 0;
            const newRemaining = value - editNoteCurrentSpent;
            document.getElementById('edit_new_remaining').textContent = newRemaining.toFixed(2);
            
            const warningDiv = document.getElementById('edit_note_warning');
            
            if (value < editNoteCurrentSpent) {
                const warningText = document.getElementById('edit_note_warning_text');
                warningText.textContent = '⚠️ المبلغ الإجمالي (' + value.toFixed(2) + ') أقل من المصروفات الحالية (' + editNoteCurrentSpent.toFixed(2) + ')';
                warningDiv.classList.remove('hidden');
                
                // ❌ تعطيل زر التحديث
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                warningDiv.classList.add('hidden');
                
                // ✅ تفعيل زر التحديث
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });
    }
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection