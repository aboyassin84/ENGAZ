@extends('layouts.app')

@section('title', '📊 التقارير والتحليلات')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="container mx-auto px-3 md:px-4 py-4 md:py-6 max-w-7xl">
        
        {{-- رأس الصفحة --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl md:rounded-2xl p-4 md:p-6 text-white shadow-xl mb-4 md:mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-3xl font-bold">التقارير والتحليلات</h1>
                        <p class="text-xs md:text-sm text-blue-100 mt-0.5 md:mt-1">تحليل جميع المصروفات حسب الشهر</p>
                    </div>
                </div>
                
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button id="excelBtn"
                            class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 flex items-center justify-center gap-2 border border-white/30">
                        <span>📊</span>
                        <span>Excel</span>
                    </button>
                    <button id="printBtn" 
                            class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 flex items-center justify-center gap-2 border border-white/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        <span>طباعة التقرير</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- التبويبات --}}
        <div class="mb-4 md:mb-6">
            <div class="flex border-b border-gray-200 overflow-x-auto">
                <button id="tabAll" 
                        class="tab-btn active px-4 md:px-6 py-2 md:py-3 text-sm md:text-base font-medium rounded-t-xl transition-all duration-200 whitespace-nowrap">
                    📊 كل المصروفات
                </button>
                <button id="tabProjects" 
                        class="tab-btn px-4 md:px-6 py-2 md:py-3 text-sm md:text-base font-medium rounded-t-xl transition-all duration-200 whitespace-nowrap">
                    🏗️ المشاريع
                </button>
                <button id="tabPersonal" 
                        class="tab-btn px-4 md:px-6 py-2 md:py-3 text-sm md:text-base font-medium rounded-t-xl transition-all duration-200 whitespace-nowrap">
                    👤 المصروفات الشخصية
                </button>
            </div>
        </div>

        {{-- ============================================ --}}
        {{-- تبويب كل المصروفات --}}
        {{-- ============================================ --}}
        <div id="allTab" class="tab-content">
            <div class="bg-white rounded-xl md:rounded-2xl shadow-md mb-4 md:mb-6 print-hide">
                <div class="px-4 md:px-5 py-3 md:py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 md:w-8 md:h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <span class="text-sm md:text-base">📅</span>
                        </div>
                        <h2 class="font-bold text-gray-800 text-sm md:text-base">اختر الشهر</h2>
                    </div>
                </div>
                <div class="p-4 md:p-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">📆 من شهر</label>
                            <div class="month-wrapper">
                                <input type="month" id="allDateFrom" 
                                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition text-sm cursor-pointer">
                                <button type="button" class="calendar-btn" 
                                        onclick="this.previousElementSibling.showPicker ? this.previousElementSibling.showPicker() : this.previousElementSibling.click()">
                                    📅
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">📆 إلى شهر</label>
                            <div class="month-wrapper">
                                <input type="month" id="allDateTo" 
                                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition text-sm cursor-pointer">
                                <button type="button" class="calendar-btn" 
                                        onclick="this.previousElementSibling.showPicker ? this.previousElementSibling.showPicker() : this.previousElementSibling.click()">
                                    📅
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 md:gap-3">
                        <button id="searchAllBtn" 
                                class="flex-1 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white px-4 md:px-6 py-3 rounded-xl font-bold shadow-md transition-all duration-300 flex items-center justify-center gap-2 active:scale-[0.98]">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span>بحث</span>
                        </button>
                        <button id="resetAllDatesBtn" 
                                class="text-xs md:text-sm text-gray-500 hover:text-gray-600 px-2 md:px-3 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition flex items-center gap-1">
                            <span>🔄</span> <span>إعادة تعيين</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4 بطاقات إحصائية --}}
            <div id="allStatsSection" class="hidden mb-4 md:mb-6">
                <div class="stats-grid four-cols">
                    <div class="stat-card indigo">
                        <div class="stat-icon">💰</div>
                        <div>
                            <div class="stat-label">إجمالي المصروفات</div>
                            <div class="stat-value" id="allTotalAmount">0</div>
                        </div>
                    </div>
                    <div class="stat-card indigo">
                        <div class="stat-icon">📋</div>
                        <div>
                            <div class="stat-label">عدد المعاملات</div>
                            <div class="stat-value" id="allTransactionCount">0</div>
                        </div>
                    </div>
                    <div class="stat-card indigo">
                        <div class="stat-icon">🏗️</div>
                        <div>
                            <div class="stat-label">مصروفات المشاريع</div>
                            <div class="stat-value" id="allProjectsCount">0</div>
                        </div>
                    </div>
                    <div class="stat-card indigo">
                        <div class="stat-icon">👤</div>
                        <div>
                            <div class="stat-label">مصروفات شخصية</div>
                            <div class="stat-value" id="allPersonalCount">0</div>
                        </div>
                    </div>
                </div>
                <div id="allDateRangeInfo" class="text-center text-xs text-gray-400 mt-2"></div>
            </div>

            <div id="allTransactionsSection" class="hidden bg-white rounded-xl md:rounded-2xl shadow-md overflow-hidden mb-4">
                <div class="px-4 md:px-5 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center flex-wrap gap-2 bg-gradient-to-r from-indigo-50 to-transparent">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 md:w-8 md:h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <span class="text-sm md:text-base">📋</span>
                        </div>
                        <h2 class="font-bold text-gray-800 text-sm md:text-base">قائمة البنود</h2>
                        <span id="allItemsCount" class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">0</span>
                    </div>
                    <div class="text-[10px] md:text-xs text-gray-400">مرتبة حسب الأحدث أولاً</div>
                </div>
                <div class="px-4 py-3 border-b border-gray-100 print-hide">
                    <div class="relative">
                        <input type="text" id="allQuickSearch" autocomplete="off"
                               placeholder="بحث فوري داخل النتائج — مبلغ، بيان، ملاحظات، مشروع أو مصروف"
                               class="analysis-quick-search w-full rounded-xl border-2 border-indigo-200 bg-indigo-50/80 py-2.5 px-10 text-center text-sm font-medium text-slate-700 outline-none placeholder:text-center placeholder:text-indigo-700/70">
                        <button type="button" id="allQuickClear" class="absolute left-3 top-1/2 hidden h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-indigo-200 text-indigo-800">×</button>
                    </div>
                    <div id="allQuickMeta" class="mt-1 hidden text-center text-xs font-medium text-indigo-700"></div>
                </div>
                <div id="allQuickEmpty" class="hidden text-center py-8 text-indigo-700">
                    <div class="text-4xl mb-2">🔎</div>
                    <p class="text-sm font-bold">لا توجد نتائج مطابقة داخل هذه القائمة</p>
                </div>
                <div id="allTransactionsList" class="divide-y divide-gray-100 max-h-[600px] overflow-y-auto">
                    <div class="text-center py-12 text-gray-400">
                        <div class="text-5xl mb-3">📭</div>
                        <p class="text-sm">اختر الشهر ثم اضغط بحث</p>
                    </div>
                </div>
            </div>
            
            {{-- إحصائيات إضافية --}}
            <div id="allExtraStatsSection" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white rounded-xl shadow-md p-4">
                    <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-2">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🏷️</span>
                            <h3 class="font-bold text-gray-700">حسب نوع المصروف</h3>
                        </div>
                        <span class="text-sm font-bold text-indigo-600" id="allTotalByTypeAmount">0</span>
                    </div>
                    <div id="allStatsByType" class="space-y-2 max-h-64 overflow-y-auto">
                        <div class="text-center text-gray-400 text-sm">لا توجد بيانات</div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4">
                    <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-2">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🏗️</span>
                            <h3 class="font-bold text-gray-700">حسب المشروع</h3>
                        </div>
                        <span class="text-sm font-bold text-indigo-600" id="allTotalByProjectAmount">0</span>
                    </div>
                    <div id="allStatsByProject" class="space-y-2 max-h-64 overflow-y-auto">
                        <div class="text-center text-gray-400 text-sm">لا توجد بيانات</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================ --}}
        {{-- تبويب المشاريع --}}
        {{-- ============================================ --}}
        <div id="projectsTab" class="tab-content hidden">
            <div class="bg-white rounded-xl md:rounded-2xl shadow-md mb-4 md:mb-6 print-hide">
                <div class="px-4 md:px-5 py-3 md:py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 md:w-8 md:h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-sm md:text-base">🔍</span>
                        </div>
                        <h2 class="font-bold text-gray-800 text-sm md:text-base">اختر المشاريع والشهر</h2>
                        <span class="text-xs text-gray-400">(اختيار متعدد)</span>
                    </div>
                </div>
                <div class="p-4 md:p-5">
                    <div class="mb-4">
                        <button id="selectProjectsBtn" 
                                class="w-full bg-white border-2 border-dashed border-blue-300 rounded-xl p-3 text-right flex justify-between items-center hover:bg-blue-50 transition-all active:scale-[0.99]">
                            <div class="flex items-center gap-2">
                                <span class="text-xl">📁</span>
                                <span id="selectedProjectsText" class="text-gray-600 text-sm">اختر المشاريع</span>
                            </div>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">📆 من شهر</label>
                            <div class="month-wrapper">
                                <input type="month" id="projectsDateFrom" 
                                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 transition text-sm cursor-pointer">
                                <button type="button" class="calendar-btn" 
                                        onclick="this.previousElementSibling.showPicker ? this.previousElementSibling.showPicker() : this.previousElementSibling.click()">
                                    📅
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">📆 إلى شهر</label>
                            <div class="month-wrapper">
                                <input type="month" id="projectsDateTo" 
                                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 transition text-sm cursor-pointer">
                                <button type="button" class="calendar-btn" 
                                        onclick="this.previousElementSibling.showPicker ? this.previousElementSibling.showPicker() : this.previousElementSibling.click()">
                                    📅
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 md:gap-3">
                        <button id="searchProjectsBtn" 
                                class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-4 md:px-6 py-3 rounded-xl font-bold shadow-md transition-all duration-300 flex items-center justify-center gap-2 active:scale-[0.98]">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span>بحث</span>
                        </button>
                        <button id="resetProjectsDatesBtn" 
                                class="text-xs md:text-sm text-gray-500 hover:text-gray-600 px-2 md:px-3 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition flex items-center gap-1">
                            <span>🔄</span> <span>إعادة تعيين</span>
                        </button>
                    </div>
                </div>
            </div>

            <div id="projectsStatsSection" class="hidden mb-4 md:mb-6">
                <div class="stats-grid">
                    <div class="stat-card blue">
                        <div class="stat-icon">💰</div>
                        <div>
                            <div class="stat-label">إجمالي المصروفات</div>
                            <div class="stat-value" id="projectsTotalAmount">0</div>
                        </div>
                    </div>
                    <div class="stat-card green">
                        <div class="stat-icon">📋</div>
                        <div>
                            <div class="stat-label">عدد المعاملات</div>
                            <div class="stat-value" id="projectsTransactionCount">0</div>
                        </div>
                    </div>
                </div>
                <div id="projectsDateRangeInfo" class="text-center text-xs text-gray-400 mt-2"></div>
            </div>

            <div id="projectsTransactionsSection" class="hidden bg-white rounded-xl md:rounded-2xl shadow-md overflow-hidden">
                <div class="px-4 md:px-5 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 md:w-8 md:h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-sm md:text-base">📋</span>
                        </div>
                        <h2 class="font-bold text-gray-800 text-sm md:text-base">قائمة البنود</h2>
                        <span id="projectsItemsCount" class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">0</span>
                    </div>
                    <div class="text-[10px] md:text-xs text-gray-400">مرتبة حسب الأحدث أولاً</div>
                </div>
                <div class="px-4 py-3 border-b border-gray-100 print-hide">
                    <div class="relative">
                        <input type="text" id="projectsQuickSearch" autocomplete="off"
                               placeholder="بحث فوري داخل النتائج — مبلغ، بيان، ملاحظات أو مشروع"
                               class="analysis-quick-search w-full rounded-xl border-2 border-blue-200 bg-blue-50/80 py-2.5 px-10 text-center text-sm font-medium text-slate-700 outline-none placeholder:text-center placeholder:text-blue-700/70">
                        <button type="button" id="projectsQuickClear" class="absolute left-3 top-1/2 hidden h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-blue-200 text-blue-800">×</button>
                    </div>
                    <div id="projectsQuickMeta" class="mt-1 hidden text-center text-xs font-medium text-blue-700"></div>
                </div>
                <div id="projectsQuickEmpty" class="hidden text-center py-8 text-blue-700">
                    <div class="text-4xl mb-2">🔎</div>
                    <p class="text-sm font-bold">لا توجد نتائج مطابقة داخل هذه القائمة</p>
                </div>
                <div id="projectsTransactionsList" class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
                    <div class="text-center py-12 text-gray-400">
                        <div class="text-5xl mb-3">📭</div>
                        <p class="text-sm">اختر المشاريع والشهر ثم اضغط بحث</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================ --}}
        {{-- تبويب المصروفات الشخصية --}}
        {{-- ============================================ --}}
        <div id="personalTab" class="tab-content hidden">
            <div class="bg-white rounded-xl md:rounded-2xl shadow-md mb-4 md:mb-6">
                <div class="px-4 md:px-5 py-3 md:py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 md:w-8 md:h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-sm md:text-base">🏷️</span>
                        </div>
                        <h2 class="font-bold text-gray-800 text-sm md:text-base">فلترة المصروفات الشخصية</h2>
                    </div>
                </div>
                <div class="p-4 md:p-5">
                    <div class="mb-4">
    <label class="block text-xs font-medium text-gray-600 mb-2">اختر نوع المصروف الشخصي</label>
      <select id="expenseTypeSelect" class="searchable-select w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 transition" style="text-align: center;">
    <option value="">-- جميع الأنواع --</option>
    @foreach($expenseTypes as $type)
    <option value="{{ $type->id }}" style="direction: ltr; text-align: center;">{{ $type->icon }} {{ $type->name }}</option>
    @endforeach
</select>
</div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">📆 من شهر</label>
                            <div class="month-wrapper">
                                <input type="month" id="personalDateFrom" 
                                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 transition text-sm cursor-pointer">
                                <button type="button" class="calendar-btn" 
                                        onclick="this.previousElementSibling.showPicker ? this.previousElementSibling.showPicker() : this.previousElementSibling.click()">
                                    📅
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">📆 إلى شهر</label>
                            <div class="month-wrapper">
                                <input type="month" id="personalDateTo" 
                                       class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 transition text-sm cursor-pointer">
                                <button type="button" class="calendar-btn" 
                                        onclick="this.previousElementSibling.showPicker ? this.previousElementSibling.showPicker() : this.previousElementSibling.click()">
                                    📅
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 md:gap-3">
                        <button id="searchPersonalBtn" 
                                class="flex-1 bg-gradient-to-r from-indigo-500 to-indigo-700 hover:from-indigo-600 hover:to-indigo-800 text-white px-4 md:px-6 py-3 rounded-xl font-bold shadow-md transition-all duration-300 flex items-center justify-center gap-2 active:scale-[0.98]">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span>بحث</span>
                        </button>
                        <button id="resetPersonalDatesBtn" 
                                class="text-xs md:text-sm text-gray-500 hover:text-gray-600 px-2 md:px-3 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition flex items-center gap-1">
                            <span>🔄</span> <span>إعادة تعيين</span>
                        </button>
                    </div>
                </div>
            </div>

            <div id="personalStatsSection" class="hidden mb-4 md:mb-6">
                <div class="stats-grid three-cols">
                    <div class="stat-card purple-pink">
                        <div class="stat-icon">💰</div>
                        <div>
                            <div class="stat-label">إجمالي المصروفات</div>
                            <div class="stat-value" id="personalTotalAmount">0</div>
                        </div>
                    </div>
                    <div class="stat-card purple-pink">
                        <div class="stat-icon">📋</div>
                        <div>
                            <div class="stat-label">عدد المعاملات</div>
                            <div class="stat-value" id="personalTransactionCount">0</div>
                        </div>
                    </div>
                    <div class="stat-card purple-pink">
                        <div class="stat-icon">🏷️</div>
                        <div>
                            <div class="stat-label">نوع المصروف</div>
                            <div class="stat-value" id="personalExpenseTypeLabel">الكل</div>
                        </div>
                    </div>
                </div>
                <div id="personalDateRangeInfo" class="text-center text-xs text-gray-400 mt-2"></div>
            </div>

            <div id="personalTransactionsSection" class="hidden bg-white rounded-xl md:rounded-2xl shadow-md overflow-hidden">
                <div class="px-4 md:px-5 py-3 md:py-4 border-b border-gray-100 flex justify-between items-center flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 md:w-8 md:h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-sm md:text-base">👤</span>
                        </div>
                        <h2 class="font-bold text-gray-800 text-sm md:text-base">قائمة المصروفات الشخصية</h2>
                        <span id="personalItemsCount" class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">0</span>
                    </div>
                    <div class="text-[10px] md:text-xs text-gray-400">مرتبة حسب الأحدث أولاً</div>
                </div>
                <div class="px-4 py-3 border-b border-gray-100 print-hide">
                    <div class="relative">
                        <input type="text" id="personalQuickSearch" autocomplete="off"
                               placeholder="بحث فوري داخل النتائج — مبلغ، بيان، ملاحظات أو نوع المصروف"
                               class="analysis-quick-search w-full rounded-xl border-2 border-purple-200 bg-purple-50/80 py-2.5 px-10 text-center text-sm font-medium text-slate-700 outline-none placeholder:text-center placeholder:text-purple-700/70">
                        <button type="button" id="personalQuickClear" class="absolute left-3 top-1/2 hidden h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-purple-200 text-purple-800">×</button>
                    </div>
                    <div id="personalQuickMeta" class="mt-1 hidden text-center text-xs font-medium text-purple-700"></div>
                </div>
                <div id="personalQuickEmpty" class="hidden text-center py-8 text-purple-700">
                    <div class="text-4xl mb-2">🔎</div>
                    <p class="text-sm font-bold">لا توجد نتائج مطابقة داخل هذه القائمة</p>
                </div>
                <div id="personalTransactionsList" class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
                    <div class="text-center py-12 text-gray-400">
                        <div class="text-5xl mb-3">📭</div>
                        <p class="text-sm">اختر نوع المصروف والشهر ثم اضغط بحث</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="loadingIndicator" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-6 flex items-center gap-3 shadow-2xl">
                <div class="w-8 h-8 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-gray-700">جاري تحميل البيانات...</span>
            </div>
        </div>
    </div>
</div>

{{-- مودال عرض الصورة --}}
<div id="imageModal" class="fixed inset-0 bg-black/90 backdrop-blur-md flex items-center justify-center z-[100] hidden transition-all duration-300" onclick="closeImageModal()">
    <div class="relative max-w-[95vw] max-h-[95vh]">
        <img id="modalImage" src="" alt="الصورة المرفقة" class="max-w-full max-h-full object-contain rounded-2xl shadow-2xl">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white/80 hover:text-white text-3xl transition-all w-10 h-10 rounded-full bg-black/50 flex items-center justify-center">&times;</button>
        <button onclick="downloadImage()" class="absolute bottom-4 right-4 text-white/80 hover:text-white transition-all bg-black/50 px-3 py-2 rounded-full text-sm flex items-center gap-2">
            📥 تحميل
        </button>
    </div>
</div>

{{-- مودال اختيار المشاريع --}}
<div id="projectsModal" class="fixed inset-0 bg-black/50 z-[1000] hidden" style="display: none;">
    <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl max-h-[85vh] overflow-hidden animate-slideUp">
        <div class="sticky top-0 bg-white border-b border-gray-100 p-4 flex justify-between items-center rounded-t-3xl">
            <h3 class="font-bold text-gray-800 text-base">اختر المشاريع</h3>
            <button id="closeProjectsModal" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 active:bg-gray-200 transition">✕</button>
        </div>
        
        <div class="p-3">
            <div class="mb-3">
                <input type="text" id="searchProjectInput" placeholder="🔍 بحث عن مشروع..." class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
        </div>
        
        <div id="projectsListContainer" class="overflow-y-auto max-h-[50vh] px-3 space-y-2">
            @foreach($projects as $project)
            <label class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 cursor-pointer active:bg-gray-100 transition">
                <input type="checkbox" name="project_checkbox" value="{{ $project->id }}" 
                       class="project-checkbox w-5 h-5 rounded border-gray-300 focus:ring-blue-500" 
                       onchange="updateModalSelectedCount()">
                <div class="flex-1">
                    <div class="font-medium text-gray-800 text-sm">📁 {{ $project->name }}</div>
                    <div class="text-xs text-gray-400">{{ $project->transactions_count }} بند</div>
                </div>
            </label>
            @endforeach
        </div>
        
        <div class="sticky bottom-0 bg-white border-t border-gray-100 p-4 flex gap-3">
            <button id="confirmProjectsBtn" class="flex-1 bg-blue-500 text-white py-3 rounded-xl font-bold active:bg-blue-600 transition">تأكيد (<span id="selectedCount">0</span>)</button>
            <button id="selectAllProjectsBtn" class="px-4 bg-gray-100 rounded-xl text-sm font-medium text-gray-700 active:bg-gray-200 transition">الكل</button>
        </div>
    </div>
</div>

<style>
.tab-btn { background: transparent; color: #6b7280; border: none; cursor: pointer; transition: all 0.2s ease; }
.tab-btn.active { background: white; color: #2f6093; border-bottom: 2px solid #2f6093; }
.tab-content { transition: all 0.3s ease; }
.analysis-quick-search:focus {
    background: #fff;
    border-color: #1d4a78;
    box-shadow: 0 0 0 4px rgba(29, 74, 120, 0.16);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}
.stats-grid.three-cols {
    grid-template-columns: repeat(3, 1fr);
}
.stats-grid.four-cols {
    grid-template-columns: repeat(4, 1fr);
}
.stat-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border-radius: 20px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
}
.stat-card:hover {
    transform: translateY(-2px);
}
.stat-card.blue {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}
.stat-card.green {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}
.stat-card.purple-pink {
    background: linear-gradient(135deg, #23967b, #0f3f38);
    color: white;
}
.stat-card.indigo {
    background: linear-gradient(135deg, #2f6093, #1d4a78);
    color: white;
}
.stat-icon {
    width: 48px;
    height: 48px;
    background: rgba(255,255,255,0.2);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
.stat-label {
    font-size: 12px;
    opacity: 0.9;
    margin-bottom: 4px;
}
.stat-value {
    font-size: 22px;
    font-weight: bold;
    line-height: 1.2;
}

/* ===== تحسين حقل الشهر ===== */
.month-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.month-wrapper input[type="month"] {
    width: 100%;
    padding: 12px 14px;
    padding-left: 44px;
    border-radius: 12px;
    border: 2px solid #e5e7eb;
    font-size: 14px;
    transition: all 0.3s ease;
    background: white;
    cursor: pointer;
    min-height: 48px;
}

.month-wrapper input[type="month"]:focus {
    border-color: #2f6093;
    outline: none;
    box-shadow: 0 0 0 4px rgba(47, 96, 147, 0.15);
}

.month-wrapper .calendar-btn {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    padding: 4px 6px;
    border-radius: 6px;
    transition: all 0.2s ease;
    color: #2f6093;
}

.month-wrapper .calendar-btn:hover {
    background: #f1f5f9;
}

/* تحسين لمتصفح Firefox */
@-moz-document url-prefix() {
    .month-wrapper input[type="month"] {
        padding-left: 14px;
        padding-right: 44px;
    }
    .month-wrapper .calendar-btn {
        left: auto;
        right: 10px;
    }
}

@keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}
.animate-slideUp { animation: slideUp 0.3s ease-out; }

@media (max-width: 768px) {
    .stats-grid.four-cols {
        grid-template-columns: repeat(2, 1fr);
    }
    .stats-grid, .stats-grid.three-cols { gap: 8px; }
    .stat-card { padding: 10px; gap: 8px; }
    .stat-icon { width: 36px; height: 36px; font-size: 18px; border-radius: 12px; }
    .stat-label { font-size: 9px; }
    .stat-value { font-size: 16px; }
    .tab-btn { padding: 8px 12px; font-size: 12px; }
    .project-checkbox { width: 22px; height: 22px; }
}

@media (min-width: 641px) and (max-width: 768px) {
    .stat-card { padding: 14px; }
    .stat-icon { width: 44px; height: 44px; font-size: 22px; }
    .stat-value { font-size: 20px; }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .stats-grid.four-cols {
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }
    .stat-card { padding: 10px 8px; gap: 6px; border-radius: 14px; min-height: 60px; }
    .stat-icon { width: 32px; height: 32px; font-size: 16px; border-radius: 10px; }
    .stat-label { font-size: 9px; margin-bottom: 2px; }
    .stat-value { font-size: 15px; }
}

@keyframes spin { to { transform: rotate(360deg); } }
.animate-spin { animation: spin 0.8s linear infinite; }

@keyframes fadeIn { from { opacity: 0; transform: translate(-50%, -10px); } to { opacity: 1; transform: translate(-50%, 0); } }
.animate-fadeIn { animation: fadeIn 0.3s ease-out; }

/* ===== تنسيق الطباعة ===== */
@media print {
    .print-hide, .tab-btn, button:not(.print-button), #searchAllBtn, #searchProjectsBtn, #searchPersonalBtn, #selectProjectsBtn, #projectsModal { display: none !important; }
    body { background: white !important; padding: 0 !important; margin: 0 !important; }
    .container { max-width: 100% !important; padding: 10px !important; margin: 0 !important; }
    .stats-grid, .stats-grid.three-cols, .stats-grid.four-cols { display: flex; justify-content: space-between; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
    .stat-card { border: 1px solid #ddd; background: white !important; color: black !important; box-shadow: none; break-inside: avoid; }
    .stat-icon { background: #f0f0f0; color: black; }
    .stat-card.blue .stat-value, .stat-card.green .stat-value, .stat-card.purple-pink .stat-value, .stat-card.indigo .stat-value { color: #2563eb; }
    #allTransactionsSection, #projectsTransactionsSection, #personalTransactionsSection { box-shadow: none; border: 1px solid #e5e7eb; break-inside: avoid; }
}

button, .cursor-pointer, .project-checkbox, label {
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}
#selectProjectsBtn:active { transform: scale(0.98); }
</style>

<script>
// ============================================
// روابط من Laravel
// ============================================
const API_ALL_DATA_URL = "{{ route('api.all-transactions-data') }}";
const API_PROJECTS_DATA_URL = "{{ route('api.projects-data') }}";
const API_PERSONAL_DATA_URL = "{{ route('api.personal-transactions') }}";
const NOTES_SHOW_BASE = @json(url('/notes'));
const COMPANY_NAME = "شركة القمم العاليــة";

// ============================================
// التبويبات
// ============================================
const tabAll = document.getElementById('tabAll');
const tabProjects = document.getElementById('tabProjects');
const tabPersonal = document.getElementById('tabPersonal');
const allTab = document.getElementById('allTab');
const projectsTabDiv = document.getElementById('projectsTab');
const personalTabDiv = document.getElementById('personalTab');

let currentActiveTab = 'all';

tabAll.addEventListener('click', function() {
    tabAll.classList.add('active');
    tabProjects.classList.remove('active');
    tabPersonal.classList.remove('active');
    allTab.classList.remove('hidden');
    projectsTabDiv.classList.add('hidden');
    personalTabDiv.classList.add('hidden');
    currentActiveTab = 'all';
});

tabProjects.addEventListener('click', function() {
    tabProjects.classList.add('active');
    tabAll.classList.remove('active');
    tabPersonal.classList.remove('active');
    projectsTabDiv.classList.remove('hidden');
    allTab.classList.add('hidden');
    personalTabDiv.classList.add('hidden');
    currentActiveTab = 'projects';
});

tabPersonal.addEventListener('click', function() {
    tabPersonal.classList.add('active');
    tabAll.classList.remove('active');
    tabProjects.classList.remove('active');
    personalTabDiv.classList.remove('hidden');
    allTab.classList.add('hidden');
    projectsTabDiv.classList.add('hidden');
    currentActiveTab = 'personal';
});

// ============================================
// إعداد التواريخ الافتراضية
// ============================================
function setDefaultDates() {
    const currentDate = new Date();
    const currentYearMonth = currentDate.toLocaleDateString('en-CA').slice(0, 7);
    
    const pastDate = new Date(currentDate.getFullYear(), currentDate.getMonth() - 11, 1);
    const pastYearMonth = pastDate.toLocaleDateString('en-CA').slice(0, 7);
    
    document.getElementById('allDateFrom').value = pastYearMonth;
    document.getElementById('allDateTo').value = currentYearMonth;
    document.getElementById('projectsDateFrom').value = pastYearMonth;
    document.getElementById('projectsDateTo').value = currentYearMonth;
    document.getElementById('personalDateFrom').value = pastYearMonth;
    document.getElementById('personalDateTo').value = currentYearMonth;
}

function monthToDateRange(yearMonth) {
    if (!yearMonth) return { from: null, to: null };
    const [year, month] = yearMonth.split('-');
    const firstDay = `${year}-${month}-01`;
    const lastDay = `${year}-${month}-${String(new Date(year, month, 0).getDate()).padStart(2, '0')}`;
    return { from: firstDay, to: lastDay };
}

function getMonthName(yearMonth) {
    if (!yearMonth) return '';
    const months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    const [year, month] = yearMonth.split('-');
    return `${months[parseInt(month) - 1]} ${year}`;
}

// ============================================
// اختيار المشاريع
// ============================================
let selectedProjects = [];
let projectsData = [];

document.querySelectorAll('.project-checkbox').forEach(checkbox => {
    const label = checkbox.closest('label');
    const nameElement = label?.querySelector('.font-medium');
    projectsData.push({
        id: checkbox.value,
        name: nameElement ? nameElement.textContent.replace('📁 ', '') : '',
    });
});

function updateModalSelectedCount() {
    const count = document.querySelectorAll('.project-checkbox:checked').length;
    document.getElementById('selectedCount').innerHTML = count;
}

function updateSelectedProjectsText() {
    const textSpan = document.getElementById('selectedProjectsText');
    const count = selectedProjects.length;
    if (count === 0) {
        textSpan.innerHTML = '📁 اختر المشاريع';
        textSpan.classList.remove('text-blue-600', 'font-bold');
        textSpan.classList.add('text-gray-600');
    } else if (count === 1) {
        const project = projectsData.find(p => p.id == selectedProjects[0]);
        textSpan.innerHTML = `📁 ${project ? project.name : 'مشروع واحد'}`;
        textSpan.classList.add('text-blue-600', 'font-bold');
        textSpan.classList.remove('text-gray-600');
    } else {
        textSpan.innerHTML = `📁 ${count} مشاريع مختارة`;
        textSpan.classList.add('text-blue-600', 'font-bold');
        textSpan.classList.remove('text-gray-600');
    }
    document.getElementById('selectedCount').innerHTML = count;
}

document.getElementById('selectProjectsBtn').addEventListener('click', function() {
    const modal = document.getElementById('projectsModal');
    modal.style.display = 'flex';
    document.querySelectorAll('.project-checkbox').forEach(checkbox => {
        checkbox.checked = selectedProjects.includes(checkbox.value);
    });
    updateModalSelectedCount();
    document.body.style.overflow = 'hidden';
});

function closeProjectsModal() {
    document.getElementById('projectsModal').style.display = 'none';
    document.body.style.overflow = '';
}

document.getElementById('closeProjectsModal').addEventListener('click', closeProjectsModal);
document.getElementById('projectsModal').addEventListener('click', function(e) {
    if (e.target === this) closeProjectsModal();
});

document.getElementById('confirmProjectsBtn').addEventListener('click', function() {
    selectedProjects = [];
    document.querySelectorAll('.project-checkbox:checked').forEach(checkbox => {
        selectedProjects.push(checkbox.value);
    });
    updateSelectedProjectsText();
    closeProjectsModal();
});

document.getElementById('selectAllProjectsBtn').addEventListener('click', function() {
    const allCheckboxes = document.querySelectorAll('.project-checkbox');
    const allChecked = Array.from(allCheckboxes).every(cb => cb.checked);
    allCheckboxes.forEach(checkbox => { checkbox.checked = !allChecked; });
    updateModalSelectedCount();
});

document.getElementById('searchProjectInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    document.querySelectorAll('#projectsListContainer label').forEach(label => {
        label.style.display = label.textContent.toLowerCase().includes(searchTerm) ? 'flex' : 'none';
    });
});

// ============================================
// المتغيرات العامة
// ============================================
let currentImageUrlForDownload = '';
let currentAllPrintData = null;
let currentProjectsPrintData = null;
let currentPersonalPrintData = null;

// ============================================
// الأحداث
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    setDefaultDates();
    
    document.getElementById('resetAllDatesBtn').addEventListener('click', () => setDefaultDates());
    document.getElementById('resetProjectsDatesBtn').addEventListener('click', () => {
        const current = new Date().toLocaleDateString('en-CA').slice(0, 7);
        document.getElementById('projectsDateFrom').value = current;
        document.getElementById('projectsDateTo').value = current;
    });
    document.getElementById('resetPersonalDatesBtn').addEventListener('click', () => {
        const current = new Date().toLocaleDateString('en-CA').slice(0, 7);
        document.getElementById('personalDateFrom').value = current;
        document.getElementById('personalDateTo').value = current;
    });
    
    [
        { inputId: 'allQuickSearch', clearId: 'allQuickClear', listId: 'allTransactionsList', countId: 'allItemsCount', metaId: 'allQuickMeta', emptyId: 'allQuickEmpty' },
        { inputId: 'projectsQuickSearch', clearId: 'projectsQuickClear', listId: 'projectsTransactionsList', countId: 'projectsItemsCount', metaId: 'projectsQuickMeta', emptyId: 'projectsQuickEmpty' },
        { inputId: 'personalQuickSearch', clearId: 'personalQuickClear', listId: 'personalTransactionsList', countId: 'personalItemsCount', metaId: 'personalQuickMeta', emptyId: 'personalQuickEmpty' }
    ].forEach(function(config) {
        const input = document.getElementById(config.inputId);
        const clearBtn = document.getElementById(config.clearId);
        if (!input) return;
        input.addEventListener('input', function() { applyAnalysisFilter(config); });
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                input.value = '';
                applyAnalysisFilter(config);
                input.focus();
            });
        }
    });

    document.getElementById('searchAllBtn').addEventListener('click', () => performAllSearch());
    document.getElementById('searchProjectsBtn').addEventListener('click', () => performProjectsSearch());
    document.getElementById('searchPersonalBtn').addEventListener('click', () => performPersonalSearch());
    document.getElementById('printBtn').addEventListener('click', () => printReport());
    document.getElementById('excelBtn').addEventListener('click', () => exportAnalysisExcel());
    
    setTimeout(() => performAllSearch(), 100);
});

function analysisDataAttrs(t) {
    const fields = {
        amount: String(t.amount || '').replace(/,/g, ''),
        description: t.description || '',
        notes: t.notes || '',
        owner: t.account_owner || '',
        project: t.project_name || '',
        expense: t.expense_type || '',
        note: t.note_title || '',
        date: t.date || '',
        type: t.type_label || ''
    };
    return Object.keys(fields).map(function(key) {
        return 'data-' + key + '="' + escapeHtml(String(fields[key])) + '"';
    }).join(' ');
}

function analysisNumberAppearsWhole(text, numberText) {
    if (!text || !numberText) return false;
    const normalized = String(text).replace(/,/g, '');
    const escaped = String(numberText).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    return new RegExp('(^|[^0-9])' + escaped + '([^0-9]|$)').test(normalized);
}

function analysisRowMatches(row, rawQuery) {
    const q = (rawQuery || '').trim().toLowerCase();
    if (!q) return true;

    const amountQuery = q.replace(/[, ،٬]/g, '').replace(/٫/g, '.');
    const isExactAmount = /^\d+(\.\d{1,2})?$/.test(amountQuery);
    const fields = ['description', 'notes', 'owner', 'project', 'expense', 'note', 'date', 'type']
        .map(function(key) { return row.dataset[key] || ''; });

    if (isExactAmount) {
        const itemAmount = parseFloat(row.dataset.amount || '');
        const wanted = parseFloat(amountQuery);
        if (!isNaN(itemAmount) && !isNaN(wanted) && Math.abs(itemAmount - wanted) < 0.001) return true;
        return fields.some(function(field) { return analysisNumberAppearsWhole(field, amountQuery); });
    }

    return fields.some(function(field) { return field.toLowerCase().indexOf(q) !== -1; });
}

function applyAnalysisFilter(config) {
    const input = document.getElementById(config.inputId);
    const list = document.getElementById(config.listId);
    const count = document.getElementById(config.countId);
    const meta = document.getElementById(config.metaId);
    const empty = document.getElementById(config.emptyId);
    const clearBtn = document.getElementById(config.clearId);
    if (!input || !list) return;

    const query = input.value.trim();
    const rows = list.querySelectorAll('.analysis-row');
    let visible = 0;
    let total = 0;

    rows.forEach(function(row) {
        const match = analysisRowMatches(row, query);
        row.classList.toggle('hidden', !match);
        if (match) {
            visible += 1;
            const amount = parseFloat(row.dataset.amount || '');
            if (!isNaN(amount)) total += amount;
        }
    });

    if (count && rows.length) {
        count.textContent = query ? (visible + ' / ' + rows.length) : String(rows.length);
    }
    if (clearBtn) {
        clearBtn.classList.toggle('hidden', !query);
        clearBtn.classList.toggle('flex', !!query);
    }
    if (meta) {
        if (query && rows.length) {
            meta.classList.remove('hidden');
            meta.textContent = 'نتائج البحث: ' + visible + ' من ' + rows.length + ' | الإجمالي: ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } else {
            meta.classList.add('hidden');
            meta.textContent = '';
        }
    }
    if (empty) {
        empty.classList.toggle('hidden', !(query && rows.length > 0 && visible === 0));
    }
}

function clearAnalysisFilter(inputId) {
    const input = document.getElementById(inputId);
    if (input) input.value = '';
}

// ============================================
// دالة البحث لكل المصروفات
// ============================================
async function performAllSearch() {
    clearAnalysisFilter('allQuickSearch');
    let dateFromMonth = document.getElementById('allDateFrom').value;
    let dateToMonth = document.getElementById('allDateTo').value;
    
    if (!dateFromMonth || !dateToMonth) {
        showMessage('⚠️ الرجاء اختيار الشهر', 'warning');
        return;
    }
    
    const fromRange = monthToDateRange(dateFromMonth);
    const toRange = monthToDateRange(dateToMonth);
    const dateFrom = fromRange.from;
    const dateTo = toRange.to;
    
    if (dateFrom > dateTo) {
        showMessage('⚠️ تاريخ البداية لا يمكن أن يكون أكبر من تاريخ النهاية', 'error');
        return;
    }
    
    const rangeText = dateFromMonth === dateToMonth ? getMonthName(dateFromMonth) : `${getMonthName(dateFromMonth)} إلى ${getMonthName(dateToMonth)}`;
    document.getElementById('allDateRangeInfo').innerHTML = `📅 الشهر: ${rangeText}`;
    document.getElementById('loadingIndicator').classList.remove('hidden');
    
    try {
        const response = await fetch(`${API_ALL_DATA_URL}?date_from=${dateFrom}&date_to=${dateTo}`, {
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        });
        const data = await response.json();
        
        document.getElementById('allTotalAmount').innerHTML = data.total_amount;
        document.getElementById('allTransactionCount').innerHTML = data.transaction_count;
        document.getElementById('allProjectsCount').innerHTML = data.projects_count || 0;
        document.getElementById('allPersonalCount').innerHTML = data.personal_count || 0;
        document.getElementById('allTotalByTypeAmount').innerHTML = data.personal_total || '0';
        document.getElementById('allTotalByProjectAmount').innerHTML = data.projects_total || '0';
        document.getElementById('allStatsSection').classList.remove('hidden');
        
        currentAllPrintData = {
            type: 'all',
            total_amount: data.total_amount,
            transaction_count: data.transaction_count,
            transactions: data.transactions,
            date_from_month: dateFromMonth,
            date_to_month: dateToMonth,
            projects_count: data.projects_count,
            personal_count: data.personal_count,
            total_by_type: data.total_by_type,
            total_by_project: data.total_by_project
        };
        
        if (data.transactions.length === 0) {
            document.getElementById('allTransactionsList').innerHTML = `<div class="text-center py-12 text-gray-400"><div class="text-5xl mb-3">📭</div><p>لا توجد معاملات للشهر المحدد</p></div>`;
            document.getElementById('allItemsCount').innerHTML = '0';
        } else {
            let html = '';
            data.transactions.forEach(t => {
                const noteUrl = NOTES_SHOW_BASE + '/' + t.note_id;
                let amountColor = 'text-indigo-600';
                let badgeClass = t.badge_class || 'bg-gray-100 text-gray-600';
                let typeIcon = t.type_icon || '📌';
                let typeLabel = t.type_label || '';
                
                if (t.item_type === 'project') {
                    amountColor = 'text-blue-600';
                } else if (t.item_type === 'personal') {
                    amountColor = 'text-purple-600';
                }
                
                html += `<div class="analysis-row p-3 md:p-4 border-b border-gray-100 hover:bg-gray-50 transition-all cursor-pointer" ${analysisDataAttrs(t)} onclick="window.location.href='${noteUrl}'">
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between items-start flex-wrap gap-2">
                            <span class="font-bold text-lg md:text-xl ${amountColor}">${t.amount}</span>
                            <span class="text-xs ${badgeClass} px-2 py-1 rounded-full">${typeIcon} ${escapeHtml(typeLabel)}</span>
                        </div>
                        ${t.account_owner ? `<div class="flex items-center gap-2 mt-1">
                            <span class="text-xs bg-green-50 text-green-700 px-2 py-1 rounded-full">👤 ${escapeHtml(t.account_owner)}</span>
                        </div>` : ''}
                        <p class="text-gray-800 text-sm font-bold">${escapeHtml(t.description)}</p>
                        <div class="flex justify-between items-center text-xs text-gray-400">
                            <span>📅 ${t.date}</span>
                            <span>📄 ${escapeHtml(t.note_title)}</span>
                        </div>
                        ${t.notes ? `<div class="text-xs text-gray-500 bg-gray-50 p-2 rounded-lg mt-1">📌 ${escapeHtml(t.notes)}</div>` : ''}
                        ${t.first_image_url ? `<button onclick="event.stopPropagation(); showImage('${t.first_image_url}')" class="text-indigo-500 text-sm mt-1 text-left">🖼️ عرض الصورة</button>` : ''}
                    </div>
                </div>`;
            });
            document.getElementById('allTransactionsList').innerHTML = html;
            document.getElementById('allItemsCount').innerHTML = data.transaction_count;
        }
        document.getElementById('allTransactionsSection').classList.remove('hidden');
        
        if (data.total_by_type && data.total_by_type.length > 0) {
            let typeHtml = '';
            data.total_by_type.forEach(item => {
                typeHtml += `<div class="flex justify-between items-center p-2 bg-gray-50 rounded-lg">
                    <span class="text-sm">🏷️ ${item.expense_type}</span>
                    <span class="font-bold text-indigo-600">${parseFloat(item.total).toFixed(2)}</span>
                </div>`;
            });
            document.getElementById('allStatsByType').innerHTML = typeHtml;
        } else {
            document.getElementById('allStatsByType').innerHTML = '<div class="text-center text-gray-400 text-sm">لا توجد بيانات</div>';
        }
        
        if (data.total_by_project && data.total_by_project.length > 0) {
            let projectHtml = '';
            data.total_by_project.forEach(item => {
                projectHtml += `<div class="flex justify-between items-center p-2 bg-gray-50 rounded-lg">
                    <span class="text-sm">🏗️ ${escapeHtml(item.project_name)}</span>
                    <span class="font-bold text-indigo-600">${parseFloat(item.total).toFixed(2)} (${item.count})</span>
                </div>`;
            });
            document.getElementById('allStatsByProject').innerHTML = projectHtml;
        } else {
            document.getElementById('allStatsByProject').innerHTML = '<div class="text-center text-gray-400 text-sm">لا توجد بيانات</div>';
        }
        document.getElementById('allExtraStatsSection').classList.remove('hidden');
        applyAnalysisFilter({ inputId: 'allQuickSearch', clearId: 'allQuickClear', listId: 'allTransactionsList', countId: 'allItemsCount', metaId: 'allQuickMeta', emptyId: 'allQuickEmpty' });
        
    } catch (error) {
        console.error(error);
        showMessage('حدث خطأ في جلب البيانات', 'error');
    } finally {
        document.getElementById('loadingIndicator').classList.add('hidden');
    }
}

// ============================================
// دالة البحث للمشاريع
// ============================================
async function performProjectsSearch() {
    clearAnalysisFilter('projectsQuickSearch');
    if (selectedProjects.length === 0) {
        showMessage('⚠️ الرجاء اختيار مشروع واحد على الأقل', 'warning');
        return;
    }
    
    let dateFromMonth = document.getElementById('projectsDateFrom').value;
    let dateToMonth = document.getElementById('projectsDateTo').value;
    
    if (!dateFromMonth || !dateToMonth) {
        showMessage('⚠️ الرجاء اختيار الشهر', 'warning');
        return;
    }
    
    const fromRange = monthToDateRange(dateFromMonth);
    const toRange = monthToDateRange(dateToMonth);
    const dateFrom = fromRange.from;
    const dateTo = toRange.to;
    
    const rangeText = dateFromMonth === dateToMonth ? getMonthName(dateFromMonth) : `${getMonthName(dateFromMonth)} إلى ${getMonthName(dateToMonth)}`;
    document.getElementById('projectsDateRangeInfo').innerHTML = `📅 الشهر: ${rangeText}`;
    document.getElementById('loadingIndicator').classList.remove('hidden');
    
    let params = new URLSearchParams();
    selectedProjects.forEach(id => params.append('project_ids[]', id));
    params.append('date_from', dateFrom);
    params.append('date_to', dateTo);
    
    try {
        const response = await fetch(API_PROJECTS_DATA_URL + '?' + params.toString(), {
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        });
        const data = await response.json();
        
        document.getElementById('projectsTotalAmount').innerHTML = data.total_amount;
        document.getElementById('projectsTransactionCount').innerHTML = data.transaction_count;
        document.getElementById('projectsStatsSection').classList.remove('hidden');
        
        currentProjectsPrintData = {
            type: 'projects',
            total_amount: data.total_amount,
            transaction_count: data.transaction_count,
            transactions: data.transactions,
            date_from_month: dateFromMonth,
            date_to_month: dateToMonth,
            selected_projects_names: selectedProjects.map(id => projectsData.find(p => p.id == id)?.name || '')
        };
        
        if (data.transactions.length === 0) {
            document.getElementById('projectsTransactionsList').innerHTML = `<div class="text-center py-12 text-gray-400"><div class="text-5xl mb-3">📭</div><p>لا توجد بنود للمشاريع المحددة</p></div>`;
            document.getElementById('projectsItemsCount').innerHTML = '0';
        } else {
            let html = '';
            data.transactions.forEach(t => {
                const noteUrl = NOTES_SHOW_BASE + '/' + t.note_id;
                html += `<div class="analysis-row p-3 md:p-4 border-b border-gray-100 hover:bg-gray-50 transition-all cursor-pointer" ${analysisDataAttrs(t)} onclick="window.location.href='${noteUrl}'">
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between items-start">
                            <span class="font-bold text-lg md:text-xl text-blue-600">${t.amount}</span>
                            <span class="text-xs bg-blue-50 text-blue-600 px-2 py-1 rounded-full">📁 ${escapeHtml(t.project_name)}</span>
                        </div>
                        ${t.account_owner ? `<div class="text-xs bg-green-50 text-green-700 px-2 py-1 rounded-full inline-block mt-1">👤 ${escapeHtml(t.account_owner)}</div>` : ''}
                        <p class="text-gray-800 text-sm font-bold">${escapeHtml(t.description)}</p>
                        <div class="flex justify-between items-center text-xs text-gray-400">
                            <span>📅 ${t.date}</span>
                            <span>📄 ${escapeHtml(t.note_title)}</span>
                        </div>
                        ${t.notes ? `<div class="text-xs text-gray-500 bg-gray-50 p-2 rounded-lg mt-1">📌 ${escapeHtml(t.notes)}</div>` : ''}
                        ${t.image_url ? `<button onclick="event.stopPropagation(); showImage('${t.image_url}')" class="text-blue-500 text-sm mt-1">🖼️ عرض الصورة</button>` : ''}
                    </div>
                </div>`;
            });
            document.getElementById('projectsTransactionsList').innerHTML = html;
            document.getElementById('projectsItemsCount').innerHTML = data.transaction_count;
        }
        document.getElementById('projectsTransactionsSection').classList.remove('hidden');
        applyAnalysisFilter({ inputId: 'projectsQuickSearch', clearId: 'projectsQuickClear', listId: 'projectsTransactionsList', countId: 'projectsItemsCount', metaId: 'projectsQuickMeta', emptyId: 'projectsQuickEmpty' });
    } catch (error) {
        showMessage('حدث خطأ في جلب البيانات', 'error');
    } finally {
        document.getElementById('loadingIndicator').classList.add('hidden');
    }
}

// ============================================
// دالة البحث للمصروفات الشخصية
// ============================================
async function performPersonalSearch() {
    clearAnalysisFilter('personalQuickSearch');
    const expenseTypeId = document.getElementById('expenseTypeSelect').value;
    let dateFromMonth = document.getElementById('personalDateFrom').value;
    let dateToMonth = document.getElementById('personalDateTo').value;
    
    if (!dateFromMonth || !dateToMonth) {
        showMessage('⚠️ الرجاء اختيار الشهر', 'warning');
        return;
    }
    
    const fromRange = monthToDateRange(dateFromMonth);
    const toRange = monthToDateRange(dateToMonth);
    const dateFrom = fromRange.from;
    const dateTo = toRange.to;
    
    if (dateFrom > dateTo) {
        showMessage('⚠️ تاريخ البداية لا يمكن أن يكون أكبر من تاريخ النهاية', 'error');
        return;
    }
    
    const rangeText = dateFromMonth === dateToMonth ? getMonthName(dateFromMonth) : `${getMonthName(dateFromMonth)} إلى ${getMonthName(dateToMonth)}`;
    document.getElementById('personalDateRangeInfo').innerHTML = `📅 الشهر: ${rangeText}`;
    
    const selectedOption = document.getElementById('expenseTypeSelect').options[document.getElementById('expenseTypeSelect').selectedIndex];
    document.getElementById('personalExpenseTypeLabel').innerHTML = selectedOption ? selectedOption.text : 'الكل';
    document.getElementById('loadingIndicator').classList.remove('hidden');
    
    try {
        let url = `${API_PERSONAL_DATA_URL}?date_from=${dateFrom}&date_to=${dateTo}`;
        if (expenseTypeId) {
            url += `&expense_type_id=${encodeURIComponent(expenseTypeId)}`;
        }
        
        const response = await fetch(url, {
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        });
        const data = await response.json();
        
        document.getElementById('personalTotalAmount').innerHTML = data.total_amount;
        document.getElementById('personalTransactionCount').innerHTML = data.transaction_count;
        document.getElementById('personalStatsSection').classList.remove('hidden');
        
        currentPersonalPrintData = {
            type: 'personal',
            total_amount: data.total_amount,
            transaction_count: data.transaction_count,
            transactions: data.transactions,
            date_from_month: dateFromMonth,
            date_to_month: dateToMonth,
            expense_type_label: selectedOption ? selectedOption.text : 'الكل'
        };
        
        const listContainer = document.getElementById('personalTransactionsList');
        const countSpan = document.getElementById('personalItemsCount');
        
        if (data.transactions.length === 0) {
            listContainer.innerHTML = `<div class="text-center py-12 text-gray-400"><div class="text-5xl mb-3">📭</div><p>لا توجد مصروفات شخصية</p></div>`;
            countSpan.textContent = '0';
        } else {
            let html = '';
            data.transactions.forEach(t => {
                const noteUrl = NOTES_SHOW_BASE + '/' + t.note_id;
                const color = t.expense_color || '#177864';
                const icon = t.expense_icon || '👤';
                const expenseName = t.expense_type || 'غير محدد';
                
                html += `<div class="analysis-row p-3 md:p-4 border-b border-gray-100 hover:bg-gray-50 transition-all cursor-pointer" ${analysisDataAttrs(t)} onclick="window.location.href='${noteUrl}'">
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between items-start">
                            <span class="font-bold text-lg md:text-xl text-purple-600">${t.amount}</span>
                            <span class="text-xs px-2 py-1 rounded-full" style="background-color: ${color}20; color: ${color}; border: 1px solid ${color}40;">${icon} ${escapeHtml(expenseName)}</span>
                        </div>
                        ${t.account_owner ? `<div class="text-xs bg-green-50 text-green-700 px-2 py-1 rounded-full inline-block mt-1">👤 ${escapeHtml(t.account_owner)}</div>` : ''}
                        <p class="text-gray-800 text-sm font-bold">${escapeHtml(t.description)}</p>
                        <div class="flex justify-between items-center text-xs text-gray-400">
                            <span>📅 ${t.date}</span>
                            <span>📄 ${escapeHtml(t.note_title)}</span>
                        </div>
                        ${t.notes ? `<div class="text-xs text-gray-500 bg-gray-50 p-2 rounded-lg mt-1">📌 ${escapeHtml(t.notes)}</div>` : ''}
                        ${t.image_url ? `<button onclick="event.stopPropagation(); showImage('${t.image_url}')" class="text-purple-500 text-sm mt-1">🖼️ عرض الصورة</button>` : ''}
                    </div>
                </div>`;
            });
            listContainer.innerHTML = html;
            countSpan.textContent = data.transaction_count;
        }
        document.getElementById('personalTransactionsSection').classList.remove('hidden');
        applyAnalysisFilter({ inputId: 'personalQuickSearch', clearId: 'personalQuickClear', listId: 'personalTransactionsList', countId: 'personalItemsCount', metaId: 'personalQuickMeta', emptyId: 'personalQuickEmpty' });
        
    } catch (error) {
        console.error('Error:', error);
        showMessage('حدث خطأ في جلب البيانات', 'error');
    } finally {
        document.getElementById('loadingIndicator').classList.add('hidden');
    }
}

function getActiveAnalysisReport() {
    if (currentActiveTab === 'all') return currentAllPrintData;
    if (currentActiveTab === 'projects') return currentProjectsPrintData;
    return currentPersonalPrintData;
}

function exportAnalysisExcel() {
    const printData = getActiveAnalysisReport();
    if (!printData || !printData.transactions || printData.transactions.length === 0) {
        showMessage('الرجاء إجراء بحث أولاً', 'warning');
        return;
    }

    if (typeof XLSX === 'undefined') {
        showMessage('جاري تحميل مكتبة Excel...', 'info');
        const script = document.createElement('script');
        script.src = 'https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js';
        script.onload = function() { exportAnalysisExcel(); };
        script.onerror = function() { showMessage('فشل تحميل مكتبة Excel.', 'error'); };
        document.head.appendChild(script);
        return;
    }

    const isAll = printData.type === 'all';
    const isProjects = printData.type === 'projects';
    const isPersonal = printData.type === 'personal';
    const title = isAll ? 'تقرير جميع المصروفات' : (isProjects ? 'تقرير المشاريع' : 'تقرير المصروفات الشخصية');
    const rangeText = printData.date_from_month === printData.date_to_month
        ? getMonthName(printData.date_from_month)
        : getMonthName(printData.date_from_month) + ' إلى ' + getMonthName(printData.date_to_month);

    const rows = printData.transactions.map(function(t, i) {
        let typeLabel = t.type_label || '';
        if (t.item_type === 'project') typeLabel = t.project_name || 'مشروع';
        else if (t.item_type === 'personal') typeLabel = t.expense_type || 'شخصي';
        else if (t.item_type === 'unclassified') typeLabel = 'غير مصنف';

        const row = { '#': i + 1, 'المبلغ': t.amount || '' };
        if (isAll) row['النوع'] = typeLabel;
        if (isAll || isProjects) row['المشروع'] = t.project_name || '';
        if (isAll || isPersonal) row['نوع المصروف'] = t.expense_type || '';
        row['البيان'] = t.description || '';
        row['الملاحظات'] = t.notes || '';
        row['صاحب الحساب'] = t.account_owner || '';
        row['الصفحة'] = t.note_title || '';
        row['التاريخ'] = t.date || '';
        return row;
    });

    const total = printData.transactions.reduce(function(sum, t) {
        return sum + parseFloat(String(t.amount || '0').replace(/,/g, ''));
    }, 0);

    const totalRow = { '#': '', 'المبلغ': total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) };
    if (isAll) totalRow['النوع'] = printData.transactions.length + ' بند';
    if (isAll || isProjects) totalRow['المشروع'] = '';
    if (isAll || isPersonal) totalRow['نوع المصروف'] = '';
    totalRow['البيان'] = 'الإجمالي';
    totalRow['الملاحظات'] = '';
    totalRow['صاحب الحساب'] = '';
    totalRow['الصفحة'] = '';
    totalRow['التاريخ'] = '';
    rows.push(totalRow);

    const ws = XLSX.utils.json_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'التقرير');
    const fileName = title.replace(/ /g, '_') + '_' + rangeText.replace(/ /g, '_') + '_' + new Date().toISOString().slice(0, 10) + '.xlsx';
    XLSX.writeFile(wb, fileName);
    showMessage('✅ تم تصدير ' + printData.transactions.length + ' بند إلى Excel', 'success');
}

// ============================================
// دالة الطباعة - تنسيق عرض مثل تقرير المالك
// ============================================
function printReport() {
    let printData = null;
    if (currentActiveTab === 'all') printData = currentAllPrintData;
    else if (currentActiveTab === 'projects') printData = currentProjectsPrintData;
    else printData = currentPersonalPrintData;
    
    if (!printData) {
        showMessage('الرجاء إجراء بحث أولاً', 'warning');
        return;
    }
    
    const isAll = printData.type === 'all';
    const isProjects = printData.type === 'projects';
    const isPersonal = printData.type === 'personal';
    
    const title = isAll ? 'تقرير جميع المصروفات' : (isProjects ? 'تقرير المشاريع' : 'تقرير المصروفات الشخصية');
    const headerColor = isAll ? '#1d4a78' : (isProjects ? '#2563eb' : '#177864');
    
    const rangeText = printData.date_from_month === printData.date_to_month ? 
        getMonthName(printData.date_from_month) : `${getMonthName(printData.date_from_month)} إلى ${getMonthName(printData.date_to_month)}`;
    
    let filterInfo = '';
    if (isProjects && printData.selected_projects_names && printData.selected_projects_names.length > 0) {
        filterInfo = `<p style="margin-top:5px;font-size:14px;">📁 المشاريع المختارة: ${printData.selected_projects_names.join('، ')}</p>`;
    } else if (isPersonal && printData.expense_type_label && printData.expense_type_label !== 'الكل') {
        filterInfo = `<p style="margin-top:5px;font-size:14px;">🏷️ نوع المصروف: ${printData.expense_type_label}</p>`;
    }
    
    const printDate = new Date().toLocaleDateString('ar-EG', { year: 'numeric', month: 'long', day: 'numeric' });
    const printTime = new Date().toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
    
    const total = printData.transactions.reduce((sum, t) => sum + parseFloat(t.amount.replace(/,/g, '')), 0);
    const fileName = `تقرير_${title.replace(/ /g, '_')}_${new Date().toISOString().slice(0,10)}`;
    
    const printHtml = `<!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>${title}</title>
        <style>
            *{margin:0;padding:0;box-sizing:border-box}
            body{font-family:'Segoe UI',Tahoma,Arial,sans-serif;padding:15px;background:white;font-size:13px;line-height:1.6;-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
            @media print{@page{size:A4 landscape;margin:8mm 10mm}body{padding:0}.no-print{display:none!important}}
            
            .print-header{background:linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);border-radius:12px;padding:18px 22px;margin-bottom:18px;color:white;position:relative;overflow:hidden}
            .print-header-content{display:flex;justify-content:space-between;align-items:center;position:relative;z-index:1;flex-wrap:wrap;gap:10px}
            .print-header-right{display:flex;align-items:center;gap:12px}
            .print-logo{font-size:30px;background:rgba(255,255,255,0.15);width:50px;height:50px;border-radius:10px;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,0.2)}
            .print-title h1{font-size:20px;font-weight:800}
            .print-title .subtitle{font-size:12px;opacity:0.9}
            .print-header-left{text-align:left;font-size:11px;opacity:0.9;background:rgba(255,255,255,0.1);padding:8px 14px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);line-height:1.7}
            .print-filter-info{margin-top:8px;padding:6px 12px;background:rgba(255,255,255,0.08);border-radius:6px;border:1px dashed rgba(255,255,255,0.2);display:inline-block;font-size:11px}
            .print-range-info{margin-top:6px;font-size:13px;opacity:0.95}
            
            .print-total-summary{background:linear-gradient(135deg,#10b981,#059669);color:white;padding:10px 18px;border-radius:8px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;font-size:15px;font-weight:600}
            .print-total-summary span:last-child{font-size:20px;font-weight:800}
            
            .print-table-wrapper{background:white;border-radius:8px;overflow-x:auto;border:1px solid #e8edf5}
            .print-table{width:100%;border-collapse:collapse;font-size:12px;min-width:650px}
            .print-table thead{background:#f1f5f9}
            .print-table th{padding:10px 12px;text-align:center;font-weight:700;font-size:11px;color:#334155;text-transform:uppercase;border-bottom:2px solid #cbd5e1;white-space:nowrap}
            .print-table td{padding:8px 10px;border-bottom:1px solid #f1f5f9;vertical-align:middle;text-align:right;font-size:12px}
            .print-table tbody tr:nth-child(even){background:#fafcff}
            .col-amount{font-weight:700;color:#1e40af;text-align:center;white-space:nowrap;font-size:14px}
            .col-date{text-align:center;white-space:nowrap}
            .col-notes{font-size:11px;color:#4b5563}
            .col-type{text-align:center;white-space:nowrap}
            .col-account{text-align:center;white-space:nowrap}
            
            .print-footer{margin-top:20px;padding-top:14px;border-top:2px solid #e8edf5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;font-size:11px}
            .print-footer .footer-left{color:#94a3b8}
            .print-footer .footer-right{display:flex;gap:14px;color:#94a3b8}
            
            .print-button{display:block;margin:16px auto 0;padding:10px 24px;background:#2f6093;color:white;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600}
        </style>
    </head>
    <body>
        <div class="print-header">
            <div class="print-header-content">
                <div class="print-header-right">
                    <div class="print-logo">📒</div>
                    <div class="print-title">
                        <h1>${COMPANY_NAME}</h1>
                        <div class="subtitle">${title}</div>
                    </div>
                </div>
                <div class="print-header-left">
                    <div>📅 <strong>التاريخ:</strong> ${printDate}</div>
                    <div>⏰ <strong>الوقت:</strong> ${printTime}</div>
                    <div>📋 <strong>رقم التقرير:</strong> RPT-${String(Date.now()).slice(-6)}</div>
                </div>
            </div>
            <div class="print-range-info">📅 الفترة: <strong>${rangeText}</strong></div>
            ${filterInfo}
        </div>
        
        <div class="print-total-summary">
            <span>📊 إجمالي البنود المعروضة</span>
            <span>💰 ${total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span>
        </div>
        
        <div class="print-table-wrapper">
            <table class="print-table">
                <thead>
                    <tr>
                        <th style="width:5%">#</th>
                        <th style="width:10%">المبلغ</th>
                        ${isAll ? `<th style="width:12%">النوع</th>` : ''}
                        <th style="width:${isAll ? '25%' : '30%'}">البيان</th>
                        <th style="width:${isAll ? '18%' : '20%'}">الملاحظات</th>
                        <th style="width:${isAll ? '15%' : '17%'}">صاحب الحساب</th>
                        <th style="width:10%">التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    ${printData.transactions.map((t, i) => {
                        let typeLabel = '';
                        let typeIcon = '';
                        if (t.item_type === 'project') {
                            typeLabel = t.project_name || 'مشروع';
                            typeIcon = '🏗️';
                        } else if (t.item_type === 'personal') {
                            typeLabel = t.expense_type || 'شخصي';
                            typeIcon = '👤';
                        } else {
                            typeLabel = 'غير مصنف';
                            typeIcon = '⚠️';
                        }
                        return `<tr>
                            <td style="text-align:center">${i+1}</td>
                            <td class="col-amount">${t.amount}</td>
                            ${isAll ? `<td class="col-type">${typeIcon} ${escapeHtml(typeLabel)}</td>` : ''}
                            <td>${escapeHtml(t.description)}</td>
                            <td class="col-notes">${t.notes ? escapeHtml(t.notes) : '—'}</td>
                            <td class="col-account">${t.account_owner ? escapeHtml(t.account_owner) : '—'}</td>
                            <td class="col-date">${t.date}</td>
                        </tr>`;
                    }).join('')}
                </tbody>
            </table>
        </div>
        
        <div class="print-footer">
            <div class="footer-left">
                <strong>${COMPANY_NAME}</strong> - منظومة إنجاز الماليـة<br>
                © ${new Date().getFullYear()} - جميع الحقوق محفوظة
            </div>
            <div class="footer-right">
                <span>📄 ${printData.transaction_count} بند</span>
                <span>💰 ${total.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2})}</span>
            </div>
        </div>
        
        <button class="print-button no-print" onclick="window.print()">🖨️ اضغط للطباعة</button>
        
        <script>
            document.title='${fileName}';
            setTimeout(function() {
                window.print();
                setTimeout(function() {
                    window.close();
                }, 500);
            }, 300);
        <\/script>
    </body>
    </html>`;
    
    const printWindow = window.open('', '_blank', 'width=1100,height=800');
    if (!printWindow) {
        showMessage('تم منع النافذة المنبثقة. الرجاء السماح بها.', 'warning');
        return;
    }
    
    printWindow.document.write(printHtml);
    printWindow.document.close();
    printWindow.focus();
}

// ============================================
// وظائف مساعدة
// ============================================
function showMessage(message, type = 'info') {
    const bgColor = type === 'error' ? 'bg-red-500' : (type === 'success' ? 'bg-green-500' : (type === 'warning' ? 'bg-orange-500' : 'bg-blue-500'));
    const msgDiv = document.createElement('div');
    msgDiv.className = `fixed top-20 left-1/2 transform -translate-x-1/2 ${bgColor} text-white px-4 py-2 rounded-xl shadow-lg z-[200] text-sm animate-fadeIn`;
    msgDiv.style.minWidth = '200px';
    msgDiv.style.textAlign = 'center';
    msgDiv.innerHTML = message;
    document.body.appendChild(msgDiv);
    setTimeout(() => { msgDiv.style.opacity = '0'; setTimeout(() => msgDiv.remove(), 300); }, 2500);
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showImage(url) {
    currentImageUrlForDownload = url;
    document.getElementById('modalImage').src = url;
    document.getElementById('imageModal').classList.remove('hidden'); 
    document.body.style.overflow = 'hidden';
}

function downloadImage() {
    if (currentImageUrlForDownload) {
        const link = document.createElement('a');
        link.href = currentImageUrlForDownload;
        link.download = 'image_' + Date.now() + '.jpg';
        link.click();
    }
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeImageModal(); });
</script>
@endsection