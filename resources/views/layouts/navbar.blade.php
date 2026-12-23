{{-- navbar.blade.php --}}
@php
    $me = auth()->user();
    $links = [
        ['dashboard', 'home', 'الرئيسية', request()->routeIs('dashboard')],
        ['home', 'pages', 'الصفحات', request()->routeIs('home', 'notes.*') && !request()->routeIs('notes.analysis')],
        ['projects.analysis', 'projects', 'المشاريع', request()->routeIs('projects.*', 'notes.analysis')],
    ];
    if ($me->isAdmin()) {
        $links[] = ['admin.users-report', 'report', 'التقارير', request()->routeIs('admin.users-report')];
    }
@endphp
<header class="app-nav">
    <div class="container mx-auto px-3 py-2 flex items-center gap-2">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 shrink-0">
            <img src="{{ asset('Enjaz-192.png') }}" alt="إنجاز" class="w-9 h-9 rounded-lg">
            <span class="font-bold text-blue-900 text-base hidden lg:inline">منظومة إنجاز المالية</span>
        </a>

        <div class="nav-search relative mx-2 flex-1">
            <span class="nav-search-icon pointer-events-none absolute right-3 top-1/2 z-10 -translate-y-1/2">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M20 20l-4.500-4.500M17.500 10.500a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"/></svg>
            </span>
            <input type="text" id="global-search" autocomplete="off" aria-label="بحث"
                   placeholder="{{ $me->isAdmin() ? 'بحث في كل الحسابات' : 'بحث في كل البنود' }}"
                   class="w-full rounded-xl border py-2 pr-11 pl-10 text-sm outline-none transition">
            <div id="searchIndicator" class="absolute left-3 top-1/2 -translate-y-1/2 hidden">
                <div class="w-4 h-4 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
            </div>
        </div>

        <nav class="hidden md:flex items-center gap-1">
            @foreach($links as [$route, $icon, $label, $active])
            <a href="{{ route($route) }}" class="nav-link {{ $active ? 'on' : '' }}" @if($active) aria-current="page" @endif>
                @include('layouts.icon', ['name' => $icon]) {{ $label }}
            </a>
            @endforeach
        </nav>

        <div class="user-menu hidden md:block">
            <button type="button" class="nav-link" aria-label="حسابي" aria-haspopup="true">
                @include('layouts.icon', ['name' => 'user']) @include('layouts.icon', ['name' => 'down', 'class' => 'w-4 h-4'])
            </button>
            <div class="panel">@include('layouts.user-links')</div>
        </div>

        <button id="mobileMenuBtn" type="button" class="nav-link md:hidden" aria-label="القائمة">@include('layouts.icon', ['name' => 'menu', 'class' => 'w-6 h-6'])</button>
    </div>
</header>

{{-- قائمة الموبايل --}}
<div id="mobileMenuPopup" class="fixed inset-0 bg-black/50 z-[100]" style="display: none;">
    <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl animate-slideUp p-4">
        <div class="flex justify-between items-center pb-3 mb-2 border-b border-gray-100">
            <span class="font-bold text-blue-900">{{ $me->name_ar ?: $me->name }}</span>
            <button id="closeMobileMenu" type="button" class="nav-link" aria-label="إغلاق">@include('layouts.icon', ['name' => 'close'])</button>
        </div>
        @include('layouts.user-links')
    </div>
</div>

<nav class="tab-bar">
    @foreach($links as [$route, $icon, $label, $active])
    <a href="{{ route($route) }}" class="{{ $active ? 'on' : '' }}" @if($active) aria-current="page" @endif>
        @include('layouts.icon', ['name' => $icon, 'class' => 'w-6 h-6']) {{ $label }}
    </a>
    @endforeach
</nav>
<style>
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideUp {
        from { transform: translateY(100%); }
        to { transform: translateY(0); }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translate(-50%, -20px); }
        to { opacity: 1; transform: translate(-50%, 0); }
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
    }
    
    .animate-slideDown { animation: slideDown 0.25s ease-out; }
    .animate-slideUp { animation: slideUp 0.3s ease-out; }
    .animate-fadeIn { animation: fadeIn 0.3s ease-out; }
    .animate-spin { animation: spin 0.8s linear infinite; }
    .animate-bounce { animation: float 2s ease-in-out infinite; }
    
    .nav-search {
        max-width: 28rem;
        transition: max-width 0.35s ease;
        z-index: 30;
    }

    .nav-search-icon {
        transition: transform 0.35s ease, background 0.35s ease, box-shadow 0.35s ease;
    }

    .nav-search:focus-within {
        max-width: min(48rem, 68vw);
    }

    .nav-search:focus-within .nav-search-icon {
        color: var(--gold-ink);
    }

    .nav-search-icon { color: var(--mute); }
    #global-search { background: var(--field); border-color: var(--line); }
    #global-search:focus { background: #fff; border-color: var(--navy-2); box-shadow: 0 0 0 3px rgba(20, 54, 92, .13); }

    @media (max-width: 768px) {
        .nav-search,
        .nav-search:focus-within {
            max-width: none;
        }
    }

    #searchModal .search-modal-panel {
        background:
            radial-gradient(circle at top right, rgba(47, 96, 147, 0.12), transparent 32%),
            linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }

    #searchModalBody::-webkit-scrollbar { width: 6px; }
    #searchModalBody::-webkit-scrollbar-track { background: #f1f6fa; border-radius: 10px; }
    #searchModalBody::-webkit-scrollbar-thumb { background: #6189b0; border-radius: 10px; }
    
    @media (max-width: 640px) {
        .bottom-nav a { padding: 8px; }
        .bottom-nav span:first-child { font-size: 22px; }
        .bottom-nav span:last-child { font-size: 10px; }
    }
    
    button, a, .cursor-pointer {
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    
    button:active, .bottom-nav a:active, #mobileMenuPopup a:active {
        transform: scale(0.97);
    }
    
    #searchModal > div {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 90%;
        max-width: 800px;
        margin: 0;
    }
    
    @media (max-width: 640px) {
        #searchModal > div { width: 95%; top: 45%; }
    }
    
    @media print {
        .print-table th, .print-table td {
            border: 1px solid #ddd !important;
            padding: 8px !important;
            text-align: right !important;
            vertical-align: top !important;
        }
        .print-table {
            width: 100%;
            border-collapse: collapse;
        }
    }
    
    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .category-project {
        background-color: #dbeafe;
        color: #1e40af;
    }
    .category-personal {
        background-color: #f3e8ff;
        color: #6b21a5;
    }
</style>

<script>
const NAV_NOTES_BASE = @json(url('/notes'));
// ============================================
// Mobile Menu Popup
// ============================================
(function() {
    var mobileMenuBtn = document.getElementById('mobileMenuBtn');
    var mobileMenuPopup = document.getElementById('mobileMenuPopup');
    var closeMobileMenu = document.getElementById('closeMobileMenu');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenuPopup.style.display = 'flex';
        });
    }
    
    if (closeMobileMenu) {
        closeMobileMenu.addEventListener('click', function() {
            mobileMenuPopup.style.display = 'none';
        });
    }
    
    if (mobileMenuPopup) {
        mobileMenuPopup.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    }
})();

// ============================================
// Global Search with Full Details
// ============================================
var searchTimeout = null;
var currentSearchResults = null;
var currentSearchQuery = '';
var isAdminGlobalSearch = {{ auth()->user()->isAdmin() ? 'true' : 'false' }};

$(document).ready(function() {
    // Create search modal if not exists
    if ($('#searchModal').length === 0) {
        $('body').append(`
            <div id="searchModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[100] hidden transition-all duration-300" onclick="closeSearchModal(event)">
                <div class="search-modal-panel rounded-3xl shadow-2xl shadow-indigo-900/20 ring-1 ring-indigo-100 overflow-hidden animate-slideDown w-[90%] max-w-3xl">
                    <div class="bg-gradient-to-l from-indigo-600 via-blue-600 to-sky-500 p-4 text-white">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/30">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </span>
                                <div>
                                    <span class="block font-bold leading-5">نتائج البحث المتقدم</span>
                                    <span class="block text-[11px] text-white/80">${isAdminGlobalSearch ? 'بحث في كل حسابات المستخدمين' : 'كل البنود المطابقة في مكان واحد'}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button id="printSearchResultsBtn" class="text-white/80 hover:text-white transition-all p-1.5 rounded-lg hover:bg-white/20 active:bg-white/30" title="طباعة النتائج">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                </button>
                                <button onclick="closeSearchModal()" class="text-white/80 hover:text-white text-2xl leading-none w-8 h-8 rounded-full flex items-center justify-center hover:bg-white/20 transition">&times;</button>
                            </div>
                        </div>
                        <div id="searchModalStats" class="mt-3 flex flex-wrap justify-between items-center gap-2">
                            <div class="rounded-full bg-white/15 px-3 py-1 text-sm ring-1 ring-white/20">🔍 "<span id="searchQueryText"></span>"</div>
                            <div class="rounded-full bg-white px-3 py-1 text-sm font-bold text-indigo-700">💰 إجمالي: <span id="searchTotalAmount">0</span></div>
                        </div>
                    </div>
                    <div id="searchModalBody" class="max-h-[60vh] overflow-y-auto bg-white/70">
                        <div class="text-center py-12 text-gray-400">
                            <div class="text-5xl mb-2">🔍</div>
                            <p class="text-sm">${isAdminGlobalSearch ? 'ابدأ الكتابة للبحث في كل حسابات المستخدمين...' : 'ابدأ الكتابة للبحث في جميع البنود...'}</p>
                            <p class="text-xs mt-1">يبحث في: المبلغ، البيان، الملاحظات، المشروع، نوع المصروف، صاحب الحساب${isAdminGlobalSearch ? '، واسم المستخدم' : ''}</p>
                        </div>
                    </div>
                </div>
            </div>
        `);
    }
    
    var searchInput = $('#global-search');
    var searchModal = $('#searchModal');
    var searchModalBody = $('#searchModalBody');
    var searchTotalAmount = $('#searchTotalAmount');
    var searchQueryText = $('#searchQueryText');
    var searchIndicator = $('#searchIndicator');
    
    searchInput.on('input', function() {
        clearTimeout(searchTimeout);
        var q = $(this).val().trim();
        currentSearchQuery = q;
        
        if (q.length < 2) {
            searchModal.fadeOut(200);
            searchIndicator.addClass('hidden');
            return;
        }
        
        searchIndicator.removeClass('hidden');
        searchQueryText.text(q);
        searchModalBody.html(`
            <div class="text-center py-12">
                <div class="w-8 h-8 border-3 border-blue-500 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                <p class="text-gray-400 text-sm">جاري البحث في جميع البنود...</p>
            </div>
        `);
        searchModal.fadeIn(200);
        
        searchTimeout = setTimeout(function() {
            var searchUrl = "{{ route('search') }}";
            
            $.ajax({
                url: searchUrl + '?q=' + encodeURIComponent(q),
                method: 'GET',
                success: function(data) {
                    searchIndicator.addClass('hidden');
                    currentSearchResults = data;
                    
                    if (data.count === 0) {
                        searchModalBody.html(`
                            <div class="text-center py-12">
                                <div class="text-6xl mb-3 opacity-50">🔍</div>
                                <p class="text-gray-400 text-sm">لا توجد نتائج مطابقة</p>
                                <p class="text-gray-400 text-xs mt-1">حاول بكلمات مختلفة</p>
                            </div>
                        `);
                        searchTotalAmount.text('0');
                        return;
                    }
                    
                    searchTotalAmount.html(data.total);
                    
                    var html = '';
                    data.results.forEach(function(r) {
                        var desc = escapeHtml(r.description);
                        var notes = r.notes ? escapeHtml(r.notes) : '';
                        var accountOwner = r.account_owner ? escapeHtml(r.account_owner) : '';
                        var userName = r.user_name ? escapeHtml(r.user_name) : '';
                        var project = (r.project && r.project !== 'بدون مشروع') ? escapeHtml(r.project) : null;
                        var expenseType = r.expense_type ? escapeHtml(r.expense_type) : null;
                        var noteTitle = escapeHtml(r.note_title);
                        var isDollar = r.is_dollar;
                        var exchangeRate = r.exchange_rate;
                        
                        var mainCategory = '';
                        var mainCategoryIcon = '';
                        var mainCategoryClass = '';
                        
                        if (project) {
                            mainCategory = project;
                            mainCategoryIcon = '📁';
                            mainCategoryClass = 'category-project';
                        } else if (expenseType) {
                            mainCategory = expenseType;
                            mainCategoryIcon = '👤';
                            mainCategoryClass = 'category-personal';
                        }
                        
                        html += `
                            <div class="m-2 rounded-2xl border border-indigo-100 bg-white p-4 shadow-sm transition-all cursor-pointer group hover:border-indigo-300 hover:bg-indigo-50/40 hover:shadow-md active:bg-indigo-50" onclick="window.location.href='${NAV_NOTES_BASE}/${r.note_id}'">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-sky-500 text-white flex items-center justify-center shrink-0 shadow-sm group-hover:scale-110 transition-transform">
                                            <span class="text-lg">📄</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <span class="font-bold text-blue-600 text-lg">${r.amount}</span>
                                                ${isDollar ? `<span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">💵 دولار (سعر: ${exchangeRate})</span>` : ''}
                                                ${mainCategory ? `<span class="${mainCategoryClass} category-badge">${mainCategoryIcon} ${mainCategory}</span>` : ''}
                                            </div>
                                            <p class="text-gray-800 text-base font-medium mb-1">📝 ${desc}</p>
                                            ${notes ? `<p class="text-gray-500 text-sm mb-1 border-r-2 border-blue-200 pr-2">📌 ${notes}</p>` : ''}
                                            <div class="flex flex-wrap items-center gap-2 mt-2 text-xs">
                                                <span class="flex items-center gap-1 bg-gray-100 px-2 py-1 rounded-full">
                                                    📅 ${r.date}
                                                </span>
                                                <span class="flex items-center gap-1 bg-gray-100 px-2 py-1 rounded-full">
                                                    📄 ${noteTitle}
                                                </span>
                                                ${isAdminGlobalSearch && userName ? `
                                                <span class="flex items-center gap-1 bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">
                                                    🧑‍💼 ${userName}
                                                </span>
                                                ` : ''}
                                                ${!mainCategory && !expenseType && !project ? `
                                                <span class="flex items-center gap-1 bg-gray-100 px-2 py-1 rounded-full text-gray-500">
                                                    📋 بدون تصنيف
                                                </span>
                                                ` : ''}
                                            </div>
                                            ${accountOwner ? `<div class="mt-2 flex items-center gap-1 text-green-600 text-xs bg-green-50 inline-flex px-2 py-1 rounded-full">
                                                👤 صاحب الحساب: ${accountOwner}
                                            </div>` : ''}
                                        </div>
                                        <svg class="w-5 h-5 text-gray-300 group-hover:text-blue-500 transition-colors shrink-0 mt-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    html += `
                        <div class="m-2 rounded-2xl bg-indigo-50 px-3 py-2 text-center ring-1 ring-indigo-100">
                            <span class="text-xs font-medium text-indigo-700">📊 ${data.count} نتيجة | إجمالي المصروفات ${data.total}</span>
                        </div>
                    `;
                    
                    searchModalBody.html(html);
                },
                error: function() {
                    searchIndicator.addClass('hidden');
                    searchModalBody.html(`
                        <div class="text-center py-12">
                            <div class="text-6xl mb-3 opacity-50">⚠️</div>
                            <p class="text-red-400 text-sm">حدث خطأ في البحث</p>
                            <p class="text-gray-400 text-xs mt-1">الرجاء المحاولة مرة أخرى</p>
                        </div>
                    `);
                }
            });
        }, 400);
    });
    
    // Print search results
    $('#printSearchResultsBtn').on('click', function() {
        if (!currentSearchResults || currentSearchResults.count === 0) {
            showMessage('لا توجد نتائج للطباعة', 'warning');
            return;
        }
        printSearchResultsEnhanced();
    });
    
    window.closeSearchModal = function(event) {
        if (event && event.target !== event.currentTarget) return;
        searchModal.fadeOut(200);
        $('#global-search').val('');
        currentSearchResults = null;
        currentSearchQuery = '';
        searchIndicator.addClass('hidden');
    };
    
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && searchModal.is(':visible')) {
            closeSearchModal();
        }
    });
});

// ============================================
// Enhanced Professional Print Function with Landscape
// ============================================
function printSearchResultsEnhanced() {
    if (!currentSearchResults || currentSearchResults.count === 0) {
        showMessage('لا توجد نتائج للطباعة', 'warning');
        return;
    }
    
    showMessage('⏳ جاري تجهيز التقرير...', 'info');
    
    var COMPANY_NAME = "شركة القمم العاليــة";
    var COMPANY_LOGO = "📒";
    var printDate = new Date().toLocaleDateString('ar-EG', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    var printTime = new Date().toLocaleTimeString('ar-EG', {
        hour: '2-digit',
        minute: '2-digit'
    });
    var searchQuery = currentSearchQuery || '';
    var results = currentSearchResults;
    
    var printHtml = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>تقرير نتائج البحث - ${COMPANY_NAME}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body {
                    font-family: 'Segoe UI', 'Tahoma', 'Arial', sans-serif;
                    padding: 15px;
                    background: #f8fafc;
                    font-size: 12px;
                    line-height: 1.5;
                    color: #1e293b;
                }
                
                @page {
                    size: A4 landscape;
                    margin: 8mm 10mm;
                }
                
                @media print {
                    body { background: white; padding: 5px; font-size: 10px; }
                    .print-header {
                        background: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #3b82f6 100%) !important;
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                        padding: 15px 20px !important;
                        margin-bottom: 15px !important;
                    }
                    .print-stat-card {
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                        border: 1px solid #e2e8f0 !important;
                    }
                    .print-stat-icon.blue { background: #dbeafe !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-stat-icon.green { background: #d1fae5 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-stat-icon.purple { background: #ede9fe !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-stat-icon.orange { background: #fed7aa !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .badge-personal { background: #f3e8ff !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .badge-project { background: #dbeafe !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .badge-account { background: #d1fae5 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-table thead { background: #f1f5f9 !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-table tbody tr:nth-child(even) { background: #fafcff !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                    .print-table-wrapper { border: 1px solid #dce1e9 !important; box-shadow: none !important; }
                    .print-watermark { opacity: 0.02 !important; }
                    .print-table td, .print-table th {
                        break-inside: avoid;
                        padding: 6px 8px !important;
                        overflow: visible !important;
                        white-space: normal !important;
                        text-overflow: unset !important;
                        word-break: break-word !important;
                    }
                    .print-table tr { break-inside: avoid; }
                    .no-print { display: none !important; }
                }
                
                .print-header {
                    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
                    border-radius: 12px;
                    padding: 20px 25px;
                    margin-bottom: 20px;
                    color: white;
                    position: relative;
                    overflow: hidden;
                    box-shadow: 0 8px 20px -5px rgba(30, 64, 175, 0.3);
                }
                .print-header::before {
                    content: '';
                    position: absolute;
                    top: -50%;
                    right: -10%;
                    width: 300px;
                    height: 300px;
                    background: rgba(255, 255, 255, 0.05);
                    border-radius: 50%;
                }
                .print-header::after {
                    content: '';
                    position: absolute;
                    bottom: -30%;
                    left: -5%;
                    width: 200px;
                    height: 200px;
                    background: rgba(255, 255, 255, 0.03);
                    border-radius: 50%;
                }
                .print-header-content {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    position: relative;
                    z-index: 1;
                    flex-wrap: wrap;
                    gap: 10px;
                }
                .print-header-right {
                    display: flex;
                    align-items: center;
                    gap: 15px;
                }
                .print-logo {
                    font-size: 36px;
                    background: rgba(255, 255, 255, 0.15);
                    width: 60px;
                    height: 60px;
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    backdrop-filter: blur(10px);
                    border: 2px solid rgba(255, 255, 255, 0.2);
                }
                .print-title h1 {
                    font-size: 22px;
                    font-weight: 800;
                    letter-spacing: 1px;
                    margin-bottom: 2px;
                    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .print-title .subtitle {
                    font-size: 12px;
                    opacity: 0.9;
                    font-weight: 300;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }
                .print-title .subtitle span {
                    background: rgba(255, 255, 255, 0.15);
                    padding: 2px 10px;
                    border-radius: 20px;
                    font-size: 10px;
                }
                .print-header-left {
                    text-align: left;
                    font-size: 11px;
                    opacity: 0.9;
                    background: rgba(255, 255, 255, 0.1);
                    padding: 8px 16px;
                    border-radius: 10px;
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.15);
                    line-height: 1.6;
                }
                .print-header-left strong { font-weight: 600; }
                .print-search-badge {
                    margin-top: 12px;
                    padding: 8px 16px;
                    background: rgba(255, 255, 255, 0.12);
                    border-radius: 10px;
                    border: 1px solid rgba(255, 255, 255, 0.15);
                    display: inline-block;
                    backdrop-filter: blur(10px);
                    font-size: 12px;
                }
                .print-search-badge strong {
                    font-weight: 700;
                    background: rgba(255, 255, 255, 0.2);
                    padding: 2px 12px;
                    border-radius: 20px;
                }
                
                .print-stats {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 12px;
                    margin-bottom: 20px;
                }
                .print-stat-card {
                    background: white;
                    border-radius: 12px;
                    padding: 14px 18px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
                    border: 1px solid #e8edf5;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .print-stat-icon {
                    font-size: 28px;
                    width: 48px;
                    height: 48px;
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                .print-stat-icon.blue { background: #dbeafe; }
                .print-stat-icon.green { background: #d1fae5; }
                .print-stat-icon.purple { background: #ede9fe; }
                .print-stat-icon.orange { background: #fed7aa; }
                .print-stat-info .label {
                    font-size: 10px;
                    color: #64748b;
                    font-weight: 500;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }
                .print-stat-info .value {
                    font-size: 18px;
                    font-weight: 800;
                    color: #0f172a;
                    margin-top: 1px;
                }
                .print-stat-info .value.blue-text { color: #2563eb; }
                .print-stat-info .value.green-text { color: #059669; }
                .print-stat-info .value.purple-text { color: #177864; }
                .print-stat-info .value.orange-text { color: #d97706; }
                
                .print-table-wrapper {
                    background: white;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
                    border: 1px solid #e8edf5;
                }
                .print-table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 11px;
                    table-layout: fixed;
                }
                .print-table thead {
                    background: linear-gradient(135deg, #f1f5f9 0%, #e8edf5 100%);
                }
                .print-table th {
                    padding: 10px 12px;
                    text-align: center;
                    font-weight: 700;
                    font-size: 11px;
                    color: #334155;
                    letter-spacing: 0.5px;
                    border-bottom: 2px solid #cbd5e1;
                    white-space: normal;
                }
                .print-table th:not(:last-child) {
                    border-left: 1px solid #dce1e9;
                }
                .print-table td {
                    padding: 8px 10px;
                    border-bottom: 1px solid #f1f5f9;
                    vertical-align: top;
                    overflow: visible;
                    white-space: normal;
                    word-break: break-word;
                    line-height: 1.45;
                }
                .print-table tbody tr:nth-child(even) {
                    background: #fafcff;
                }
                
                .col-amount { width: 10%; }
                .col-description { width: 22%; }
                .col-notes { width: 18%; }
                .col-category { width: 14%; }
                .col-account { width: 12%; }
                .col-date { width: 12%; }
                .col-page { width: 12%; }
                
                .col-amount {
                    font-weight: 700;
                    color: #1e40af;
                    text-align: center;
                    white-space: nowrap;
                    font-size: 13px;
                }
                .col-amount .dollar-info {
                    display: block;
                    font-size: 9px;
                    color: #64748b;
                    font-weight: 400;
                    margin-top: 1px;
                }
                .col-description {
                    font-weight: 500;
                    color: #0f172a;
                    word-wrap: break-word;
                    white-space: normal;
                    line-height: 1.4;
                }
                .col-notes {
                    color: #475569;
                    font-size: 10px;
                    word-wrap: break-word;
                    white-space: normal;
                    line-height: 1.4;
                }
                .col-category {
                    text-align: center;
                    white-space: normal;
                }
                .col-account {
                    text-align: center;
                    white-space: normal;
                }
                .col-date {
                    text-align: center;
                    white-space: normal;
                    font-size: 10px;
                    color: #475569;
                }
                .col-page {
                    text-align: center;
                    white-space: normal;
                    font-size: 10px;
                    color: #475569;
                    overflow: visible;
                    word-break: break-word;
                }
                
                .badge-category {
                    display: inline-block;
                    padding: 3px 10px;
                    border-radius: 20px;
                    font-size: 10px;
                    font-weight: 600;
                    white-space: normal;
                    line-height: 1.45;
                    max-width: 100%;
                }
                .badge-personal { background: #f3e8ff; color: #6b21a5; }
                .badge-project { background: #dbeafe; color: #1e40af; }
                .badge-none { background: #f1f5f9; color: #94a3b8; }
                .badge-account {
                    display: inline-block;
                    padding: 2px 10px;
                    border-radius: 20px;
                    font-size: 10px;
                    background: #d1fae5;
                    color: #065f46;
                    font-weight: 500;
                    white-space: normal;
                    line-height: 1.45;
                    max-width: 100%;
                }
                
                .print-footer {
                    margin-top: 20px;
                    padding-top: 15px;
                    border-top: 2px solid #e8edf5;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 10px;
                }
                .print-footer .footer-left {
                    font-size: 10px;
                    color: #94a3b8;
                }
                .print-footer .footer-left strong { color: #475569; }
                .print-footer .footer-right {
                    display: flex;
                    gap: 15px;
                    font-size: 10px;
                    color: #94a3b8;
                }
                .print-footer .footer-right .page-number {
                    color: #475569;
                    font-weight: 600;
                }
                
                .print-watermark {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%) rotate(-30deg);
                    font-size: 60px;
                    opacity: 0.03;
                    font-weight: 900;
                    color: #1e40af;
                    pointer-events: none;
                    z-index: 0;
                    letter-spacing: 15px;
                    white-space: nowrap;
                }
                
                @media screen and (max-width: 1024px) {
                    .print-stats { grid-template-columns: repeat(2, 1fr); }
                }
                @media screen and (max-width: 768px) {
                    .print-header-content { flex-direction: column; align-items: flex-start; }
                    .print-header-left { width: 100%; text-align: right; }
                    .print-stats { grid-template-columns: 1fr 1fr; }
                    .print-table-wrapper { overflow-x: auto; }
                    .print-table { font-size: 10px; min-width: 800px; }
                }
                @media screen and (max-width: 480px) {
                    .print-stats { grid-template-columns: 1fr; }
                    .print-header { padding: 15px; }
                    .print-logo { width: 45px; height: 45px; font-size: 28px; }
                    .print-title h1 { font-size: 18px; }
                }
                
                .print-button-container {
                    text-align: center;
                    margin: 20px 0;
                }
                .print-button {
                    background: linear-gradient(135deg, #1e40af, #3b82f6);
                    color: white;
                    border: none;
                    padding: 12px 40px;
                    border-radius: 12px;
                    font-size: 16px;
                    font-weight: 600;
                    cursor: pointer;
                    box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
                    transition: all 0.3s;
                }
                .print-button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 6px 20px rgba(30, 64, 175, 0.4);
                }
            </style>
        </head>
        <body>
            <div class="print-watermark">${COMPANY_NAME}</div>
            
            <div class="print-button-container no-print">
                <button onclick="window.print()" class="print-button">
                    🖨️ طباعة التقرير (عرض)
                </button>
                <br>
                <small style="color: #94a3b8; display: block; margin-top: 8px;">
                    💡 سيتم الطباعة بوضعية <strong>أفقي (Landscape)</strong> لعرض جميع الأعمدة
                </small>
            </div>
            
            <div class="print-header">
                <div class="print-header-content">
                    <div class="print-header-right">
                        <div class="print-logo">${COMPANY_LOGO}</div>
                        <div class="print-title">
                            <h1>${COMPANY_NAME}</h1>
                            <div class="subtitle">
                                تقرير نتائج البحث المتقدم
                                <span>📊 تحليل مالي</span>
                                <span>🖨️ عرض</span>
                            </div>
                        </div>
                    </div>
                    <div class="print-header-left">
                        <div>📅 <strong>التاريخ:</strong> ${printDate}</div>
                        <div>⏰ <strong>الوقت:</strong> ${printTime}</div>
                        <div>📋 <strong>رقم التقرير:</strong> RPT-${String(Date.now()).slice(-6)}</div>
                    </div>
                </div>
                <div class="print-search-badge">
                    🔍 كلمة البحث: <strong>"${escapeHtml(searchQuery)}"</strong>
                </div>
            </div>
            
            <div class="print-stats">
                <div class="print-stat-card">
                    <div class="print-stat-icon blue">📊</div>
                    <div class="print-stat-info">
                        <div class="label">إجمالي النتائج</div>
                        <div class="value blue-text">${results.count}</div>
                    </div>
                </div>
                <div class="print-stat-card">
                    <div class="print-stat-icon green">💰</div>
                    <div class="print-stat-info">
                        <div class="label">إجمالي المصروفات</div>
                        <div class="value green-text">${results.total}</div>
                    </div>
                </div>
                <div class="print-stat-card">
                    <div class="print-stat-icon purple">📁</div>
                    <div class="print-stat-info">
                        <div class="label">المشاريع</div>
                        <div class="value purple-text">${new Set(results.results.filter(r => r.project).map(r => r.project)).size}</div>
                    </div>
                </div>
                <div class="print-stat-card">
                    <div class="print-stat-icon orange">👤</div>
                    <div class="print-stat-info">
                        <div class="label">أصحاب الحسابات</div>
                        <div class="value orange-text">${new Set(results.results.filter(r => r.account_owner).map(r => r.account_owner)).size}</div>
                    </div>
                </div>
            </div>
            
            <div class="print-table-wrapper">
                <table class="print-table" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="col-amount">المبلغ</th>
                            <th class="col-description">البيان</th>
                            <th class="col-notes">الملاحظات</th>
                            <th class="col-category">التصنيف</th>
                            <th class="col-account">صاحب الحساب</th>
                            ${isAdminGlobalSearch ? '<th class="col-account">المستخدم</th>' : ''}
                            <th class="col-date">التاريخ</th>
                            <th class="col-page">الصفحة</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${results.results.map(function(r) {
                            var notes = r.notes && r.notes !== '' ? escapeHtml(r.notes) : '—';
                            var accountOwner = r.account_owner && r.account_owner !== '' ? escapeHtml(r.account_owner) : null;
                            var expenseType = r.expense_type && r.expense_type !== '' ? escapeHtml(r.expense_type) : null;
                            var project = r.project && r.project !== '' && r.project !== 'بدون مشروع' ? escapeHtml(r.project) : null;
                            
                            var categoryHtml = '<span class="badge-category badge-none">—</span>';
                            if (project) {
                                categoryHtml = '<span class="badge-category badge-project">📁 ' + project + '</span>';
                            } else if (expenseType) {
                                categoryHtml = '<span class="badge-category badge-personal">👤 ' + expenseType + '</span>';
                            }
                            
                            var accountHtml = '—';
                            if (accountOwner) {
                                accountHtml = '<span class="badge-account">👤 ' + accountOwner + '</span>';
                            }
                            
                            var amountDisplay = '<span>' + r.amount + '</span>';
                            if (r.is_dollar && r.exchange_rate) {
                                amountDisplay = '<span>' + r.amount + '</span><span class="dollar-info">💵 ' + (r.dollar_amount || r.amount_devided) + ' @ ' + r.exchange_rate + '</span>';
                            }
                            
                            var userCell = '';
                            if (isAdminGlobalSearch) {
                                var userName = r.user_name && r.user_name !== '' ? escapeHtml(r.user_name) : '—';
                                userCell = '<td class="col-account">' + userName + '</td>';
                            }

                            return '<tr><td class="col-amount">' + amountDisplay + '</td><td class="col-description">' + escapeHtml(r.description) + '</td><td class="col-notes">' + notes + '</td><td class="col-category">' + categoryHtml + '</td><td class="col-account">' + accountHtml + '</td>' + userCell + '<td class="col-date">' + r.date + '</td><td class="col-page" title="' + escapeHtml(r.note_title) + '">' + escapeHtml(r.note_title) + '</td></tr>';
                        }).join('')}
                    </tbody>
                </table>
            </div>
            
            <div class="print-footer">
                <div class="footer-left">
                    <strong>${COMPANY_NAME}</strong> -  منظومة إنجاز الماليـة
                    <br>
                    تم إنشاء هذا التقرير بواسطة النظام الآلي © ${new Date().getFullYear()}
                </div>
                <div class="footer-right">
                    <span>📄 <span class="page-number">صفحة 1 من 1</span></span>
                    <span>📊 ${results.count} بند</span>
                    <span>🏷️ v3.0</span>
                    <span>🖨️ عرض</span>
                </div>
            </div>
            
            <script>
                setTimeout(function() {
                    window.print();
                    setTimeout(function() {
                        window.close();
                    }, 800);
                }, 800);
            <\/script>
        </body>
        </html>
    `;
    
    var printWindow = window.open('', '_blank', 'width=1100,height=800,scrollbars=yes');
    if (printWindow) {
        printWindow.document.write(printHtml);
        printWindow.document.close();
    } else {
        var iframe = document.createElement('iframe');
        iframe.style.position = 'fixed';
        iframe.style.top = '-9999px';
        iframe.style.left = '-9999px';
        iframe.style.width = '1px';
        iframe.style.height = '1px';
        iframe.style.border = 'none';
        document.body.appendChild(iframe);
        
        var iframeDoc = iframe.contentWindow || iframe.contentDocument;
        iframeDoc.document.open();
        iframeDoc.document.write(printHtml);
        iframeDoc.document.close();
        
        setTimeout(function() {
            showMessage('✅ تم تجهيز التقرير للطباعة بوضعية العرض (Landscape)', 'success');
        }, 800);
    }
}

// ============================================
// Helper Functions
// ============================================
function showMessage(message, type) {
    if (!type) type = 'info';
    var bgColor = type === 'error' ? 'bg-red-500' : (type === 'success' ? 'bg-green-500' : (type === 'warning' ? 'bg-orange-500' : 'bg-blue-500'));
    var msgDiv = document.createElement('div');
    msgDiv.className = 'fixed top-20 left-1/2 transform -translate-x-1/2 ' + bgColor + ' text-white px-4 py-2 rounded-xl shadow-lg z-[200] text-sm animate-fadeIn';
    msgDiv.style.minWidth = '200px';
    msgDiv.style.textAlign = 'center';
    msgDiv.innerHTML = message;
    document.body.appendChild(msgDiv);
    setTimeout(function() {
        msgDiv.style.opacity = '0';
        setTimeout(function() { msgDiv.remove(); }, 300);
    }, 2500);
}

function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>