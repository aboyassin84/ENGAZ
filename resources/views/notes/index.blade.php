@extends('layouts.app')

@section('title', 'الصفحات')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-gray-50 to-blue-50/30">
    <div class="container mx-auto px-4 sm:px-6 py-6 sm:py-10 max-w-6xl">
        
        {{-- رأس الصفحة --}}
        @php
            $openCount = $notes->where('status', 'open')->count();
            $spentShare = $totalNotesAmount > 0 ? floor($totalExpenses / $totalNotesAmount * 1000) / 10 : 0;
        @endphp
        <header class="ledger-hero nh">
            <div class="nh-top">
                <div>
                    <span class="nh-tag">@include('layouts.icon', ['name' => 'report', 'class' => 'w-4 h-4']) لوحة التحكم</span>
                    <h1>الصفحات المالية</h1>
                    <p>إدارة ومتابعة جميع صفحاتك المحاسبية في مكان واحد</p>
                </div>
                <a href="{{ route('notes.create') }}" class="btn nh-new">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    صفحة جديدة
                </a>
            </div>
            <div class="nh-money">
                <div class="nh-main"><span>المتبقي النقدي</span><strong>{{ number_format($totalRemaining, 0) }}</strong></div>
                <div><span>إجمالي النقدية</span><strong>{{ number_format($totalNotesAmount, 0) }}</strong></div>
                <div><span>إجمالي المصروفات</span><strong>{{ number_format($totalExpenses, 0) }}</strong></div>
            </div>
            <div class="nh-bar" role="img" aria-label="تم صرف {{ $spentShare }}% من الإجمالي"><i style="width: {{ min(100, max(0, $spentShare)) }}%"></i></div>
            <p class="nh-share">تم صرف {{ $spentShare }}% من الإجمالي</p>
        </header>

        {{-- فلترة سريعة --}}
        @if($notes->isNotEmpty())
        <div class="nf">
            <div class="nf-tabs" role="group" aria-label="حالة الصفحات">
                <button type="button" data-show="all" class="on" aria-pressed="true">الكل <b>{{ $notes->count() }}</b></button>
                <button type="button" data-show="open" aria-pressed="false">مفتوحة <b>{{ $openCount }}</b></button>
                <button type="button" data-show="closed" aria-pressed="false">مغلقة <b>{{ $notes->count() - $openCount }}</b></button>
            </div>
            <input type="search" id="noteFilter" placeholder="ابحث باسم الصفحة أو رقمها" aria-label="ابحث باسم الصفحة أو رقمها">
        </div>
        <p id="noteNone" class="nf-none" hidden>لا توجد صفحة بهذا الاسم أو الرقم.</p>
        @endif
        {{-- قائمة الصفحات - تصميم عصري --}}
        <div class="space-y-4">
            @forelse($notes as $index => $note)
            @php
                $spent = $note->total_amount - $note->remaining_amount;
                $percentage = $note->total_amount > 0 ? round(($spent / $note->total_amount) * 100) : 0;
                $serialNumber = $note->serial_number ?? '#' . ($index + 1);
                $displayDate = $note->date ? $note->date->format('Y-m-d') : $note->created_at->format('Y-m-d');
                $useTransferHistory = $note->relationLoaded('incomingTransfers');
                $receivedTotal = $useTransferHistory ? round((float) $note->incomingTransfers->sum('amount'), 2) : (float) $note->received_amount;
                $sentTotal = $useTransferHistory ? round((float) $note->outgoingTransfers->sum('amount'), 2) : (float) $note->transferred_amount;
                $incomingCount = $useTransferHistory ? $note->incomingTransfers->count() : ($receivedTotal > 0 ? 1 : 0);
                $outgoingCount = $useTransferHistory ? $note->outgoingTransfers->count() : ($sentTotal > 0 ? 1 : 0);
                $originalAmount = $note->total_amount - $receivedTotal;
                $canOpenNote = $note->status == 'open' || $note->remaining_amount > 0;
            @endphp
            <div data-note="{{ $note->status == 'open' ? 'open' : 'closed' }}" data-text="{{ $note->title }} {{ $serialNumber }}" class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-400 border border-gray-100 hover:border-blue-200 relative overflow-hidden">
                <!-- شريط جانبي ملون -->
                <div class="absolute right-0 top-0 bottom-0 w-1 bg-gradient-to-b {{ $note->status == 'open' ? 'from-emerald-500 to-blue-500' : 'from-gray-400 to-gray-500' }}"></div>
                
                <div class="p-5 md:p-6">
                    {{-- الصف الأول: الرقم والعنوان --}}
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-5">
                        <div class="flex items-center gap-4 flex-1 min-w-0">
                            <!-- رقم الصفحة بشكل دائري -->
                            <div class="relative">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-all duration-300">
                                    <span class="text-white font-bold text">{{ $serialNumber }}</span>
                                </div>
                                @if($note->status == 'open')
                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white animate-pulse"></div>
                                @endif
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-800 text-lg md:text-xl truncate group-hover:text-blue-600 transition-colors duration-300">
                                    {{ $note->title }}
                                </h3>
                                <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                    <span class="inline-flex items-center gap-1 text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        {{ $displayDate }}
                                    </span>
                                    @if($note->date && $note->date->format('Y-m-d') != $note->created_at->format('Y-m-d'))
                                    <span class="text-[10px] text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full font-medium">📅 تاريخ مخصص</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                                                        
                                                        {{-- الأزرار --}}
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold {{ $note->status == 'open' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $note->status == 'open' ? '● مفتوحة' : '○ مغلقة' }}
                                    </span>
                                    
                                    {{-- زر الفتح --}}
                                    <a href="{{ route('notes.show', $note) }}" 
                                       class="relative group/btn flex items-center justify-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition-all duration-300 overflow-hidden
                                       {{ $canOpenNote 
                                          ? 'bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow-md hover:shadow-lg active:scale-95' 
                                          : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                                        @if($canOpenNote)
                                            <span class="relative z-10 hidden sm:inline text-xs sm:text-sm">فتح الصفحة</span>
                                            <svg class="relative z-10 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        @else
                                            <span class="relative z-10 text-xs sm:text-sm">عرض</span>
                                            <svg class="relative z-10 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        @endif
                                    </a>
                                    
                                    {{-- زر الحذف - يظهر فقط إذا لم يكن هناك تحويلات --}}
                                    @php
                                        $hasTransactions = $note->transactions->count() > 0;
                                        $hasTransfers = ($sentTotal > 0 || $receivedTotal > 0);
                                        $canDelete = (!$hasTransactions && !$hasTransfers);
                                    @endphp
                                    
                                    @if($canDelete)
                                    <button onclick="deleteNote({{ $note->id }}, '{{ addslashes($note->title) }}')" 
                                            class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl font-medium text-sm transition-all duration-300 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 active:scale-95">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        <span class="hidden sm:inline">حذف</span>
                                    </button>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-3 py-2 rounded-xl text-xs bg-gray-100 text-gray-400 cursor-not-allowed" title="لا يمكن حذف صفحة بها تحويلات أو معاملات">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                        🔒
                                    </span>
                                    @endif
                                </div>
                    </div>
                    
                    {{-- الأرقام المالية بتصميم عصري --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5 pb-4 border-b border-gray-100">
                        <div class="text-right">
                            <p class="text-xs text-gray-400 mb-1">المبلغ الأصلي</p>
                            <p class="text-base sm:text-lg font-bold text-gray-800 break-all">{{ number_format($originalAmount, 0) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400 mb-1">المبلغ المستلم</p>
                            <p class="text-base sm:text-lg font-bold text-emerald-600 break-all">
                                {{ number_format($receivedTotal, 0) }}
                                <span class="text-xs font-semibold text-emerald-700">({{ $incomingCount }})</span>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400 mb-1">المصروف</p>
                            <p class="text-base sm:text-lg font-bold text-rose-500 break-all">{{ number_format($spent, 0) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400 mb-1">الباقي</p>
                            <p class="text-base sm:text-lg font-bold break-all {{ $note->remaining_amount > 0 ? 'text-emerald-600' : 'text-gray-400' }}">
                                {{ number_format($note->remaining_amount, 0) }}
                            </p>
                        </div>
                    </div>
                    
                    {{-- شريط التقدم المتطور --}}
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs">
                            <span class="text-gray-500">📊 نسبة الإنجاز</span>
                            <span class="font-semibold {{ $percentage >= 70 ? 'text-emerald-600' : ($percentage >= 30 ? 'text-blue-600' : 'text-gray-500') }}">
                                {{ $percentage }}%
                            </span>
                        </div>
                        <div class="relative h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full transition-all duration-1000 ease-out" 
                                 style="width: {{ $percentage }}%;">
                            </div>
                            @if($percentage < 100)
                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-full animate-shimmer" 
                                 style="width: {{ $percentage }}%;"></div>
                            @endif
                        </div>
                    </div>
                    
                    {{-- معلومات إضافية بتصميم أنيق --}}
                    @if($note->carried_amount > 0 || $receivedTotal > 0 || $sentTotal > 0)
                    <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2">
                        @if($note->carried_amount > 0)
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-amber-50 rounded-xl text-xs text-amber-700 font-medium">
                            <span class="text-base">🔄</span>
                            <span>مرحل {{ number_format($note->carried_amount, 0) }}</span>
                        </div>
                        @endif
                        
                        @if($receivedTotal > 0)
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-emerald-50 rounded-xl text-xs text-emerald-700 font-medium">
                            <span class="text-base">📥</span>
                            <span>مستلم {{ number_format($receivedTotal, 0) }}@if($incomingCount > 1) · {{ $incomingCount }} ترحيلات@endif</span>
                        </div>
                        @endif
                        
                        @if($sentTotal > 0)
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-purple-50 rounded-xl text-xs text-purple-700 font-medium">
                            <span class="text-base">📤</span>
                            <span>مرسل {{ number_format($sentTotal, 0) }}@if($outgoingCount > 1) · {{ $outgoingCount }} ترحيلات@endif</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="relative bg-white rounded-3xl shadow-xl border border-gray-100 py-20 text-center overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 to-purple-50/50"></div>
                <div class="relative z-10">
                    <div class="text-8xl mb-4 animate-bounce">📭</div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">لا توجد صفحات بعد</h3>
                    <p class="text-gray-400 mb-8">أضف صفحتك الأولى وابدأ في إدارة حساباتك</p>
                    <a href="{{ route('notes.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-8 py-3 rounded-2xl text-sm font-semibold transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                        </svg>
                        إنشاء صفحة جديدة
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    /* أنيميشن النبض البطيء */
    @keyframes ping-slow {
        0% {
            transform: scale(1);
            opacity: 0.4;
            box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.5);
        }
        50% {
            transform: scale(1.1);
            opacity: 0;
            box-shadow: 0 0 0 8px rgba(59, 130, 246, 0.2);
        }
        100% {
            transform: scale(1.2);
            opacity: 0;
            box-shadow: 0 0 0 12px rgba(59, 130, 246, 0);
        }
    }
    
    .animate-ping-slow {
        animation: ping-slow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    /* أنيميشن اللمعان */
    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }
        100% {
            transform: translateX(100%);
        }
    }
    
    .animate-shimmer {
        animation: shimmer 2s infinite;
    }
    
    /* تحسينات الموبايل */
    @media (max-width: 640px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .group:active {
            transform: scale(0.98);
        }
    }
    
    /* تحسين اللمس للأجهزة التي تعمل باللمس */
    @media (hover: none) {
        .group\/btn:active {
            transform: scale(0.95);
        }
    }
    
    /* تحسينات التمرير */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #3b82f6, #23967b);
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #2563eb, #177864);
    }
    
    /* تحسينات النصوص للموبايل */
    @media (max-width: 640px) {
        .text-3xl {
            font-size: 1.75rem;
        }
        .text-2xl {
            font-size: 1.25rem;
        }
        .text-lg {
            font-size: 1rem;
        }
    }
</style>
<style>
    .nh { padding: 28px; margin-bottom: 18px; border-radius: 24px; color: #fff; }
    .nh-top { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 18px; }
    .nh-tag { display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 700; color: var(--gold); }
    .nh h1 { margin: 4px 0 2px; font-size: clamp(26px, 4vw, 36px); font-weight: 800; line-height: 1.35; }
    .nh p { font-size: 14.5px; color: #b9c8d9; }
    main .nh-new { min-height: 48px; padding: 10px 22px; border-radius: 14px; background: var(--gold); color: var(--navy); font-size: 15.5px; box-shadow: 0 10px 22px -12px rgba(217, 183, 104, .9); }
    .nh-new svg { transition: rotate .3s; }
    .nh-new:hover svg { rotate: 90deg; }
    .nh-money { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 16px 44px; margin-top: 26px; }
    .nh-money span { display: block; font-size: 13.5px; color: #b9c8d9; }
    .nh-money strong { font-size: 20px; font-weight: 700; }
    .nh-money .nh-main { flex: 1 1 260px; }
    .nh-money .nh-main strong { font-size: clamp(30px, 5vw, 42px); font-weight: 800; line-height: 1.3; }
    .nh-bar { height: 7px; margin-top: 18px; border-radius: 9px; background: rgba(255, 255, 255, .14); overflow: hidden; }
    .nh-bar i { display: block; height: 100%; border-radius: 9px; background: var(--gold); transform-origin: right; animation: grow 1s cubic-bezier(.22, 1, .36, 1); }
    @keyframes grow { from { transform: scaleX(0); } }
    .nh .nh-share { margin-top: 8px; font-size: 13px; }
    .nf { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .nf-tabs { display: flex; gap: 4px; padding: 4px; border-radius: 14px; background: #e4eaf1; }
    .nf-tabs button { padding: 8px 16px; border-radius: 11px; font-size: 14.5px; font-weight: 700; color: var(--mute); }
    .nf-tabs button.on { background: #fff; color: var(--navy); box-shadow: 0 3px 10px -5px rgba(10, 28, 51, .5); }
    .nf-tabs b { margin-right: 4px; font-size: 13px; color: var(--gold-ink); }
    .nf input { flex: 1 1 220px; padding: 10px 16px; font-size: 16px; }
    .nf-none { padding: 40px 0; text-align: center; color: var(--mute); }
    @media (max-width: 640px) {
        .nh { padding: 22px 18px; border-radius: 20px; }
        main .nh-new { width: 100%; }
        .nh-money { gap: 14px 28px; }
        .nh-money .nh-main { flex-basis: 100%; }
        .nf-tabs { width: 100%; }
        .nf-tabs button { flex: 1; padding: 8px 4px; }
    }
</style>
<script>
(function () {
    var box = document.getElementById('noteFilter'), show = 'all';
    if (!box) return;
    function apply() {
        var words = box.value.trim().toLowerCase(), any = false;
        document.querySelectorAll('[data-note]').forEach(function (card) {
            var ok = (show === 'all' || card.dataset.note === show) && card.dataset.text.toLowerCase().includes(words);
            card.hidden = !ok;
            any = any || ok;
        });
        document.getElementById('noteNone').hidden = any;
    }
    box.addEventListener('input', apply);
    document.querySelectorAll('[data-show]').forEach(function (button) {
        button.addEventListener('click', function () {
            show = button.dataset.show;
            document.querySelectorAll('[data-show]').forEach(function (b) { b.classList.toggle('on', b === button); b.setAttribute('aria-pressed', b === button); });
            apply();
        });
    });
})();
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function deleteNote(noteId, noteTitle) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        html: `سيتم حذف صفحة <strong>"${noteTitle}"</strong> بشكل نهائي.<br>⚠️ لا يمكن التراجع عن هذا الإجراء!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b42318',
        cancelButtonColor: '#5d6b7e',
        confirmButtonText: 'نعم، احذف الصفحة',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'جاري الحذف...',
                text: 'يرجى الانتظار',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            let deleteUrl = "{{ route('notes.destroy', ':id') }}".replace(':id', noteId);
            
            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'تم الحذف!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire({
                        title: 'خطأ!',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: 'حسناً'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'خطأ في الاتصال',
                    text: 'حدث خطأ أثناء محاولة حذف الصفحة: ' + error.message,
                    icon: 'error',
                    confirmButtonText: 'حسناً'
                });
            });
        }
    });
}
</script>
@endsection