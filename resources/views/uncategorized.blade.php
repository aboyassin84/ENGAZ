@extends('layouts.app')

@section('title', '⚠️ القيود غير المصنفة')

@section('content')
<style>
    /* ===== بطاقات القيود ===== */
    .uncat-card {
        background: white;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-right: 5px solid #f59e0b;
        transition: box-shadow 0.3s ease, border-color 0.3s ease, background 0.3s ease;
        position: relative;
        z-index: 1;
    }
    .uncat-card:hover { box-shadow: 0 6px 20px rgba(245,158,11,0.15); }
    .uncat-card.active-dropdown {
        z-index: 50;
        box-shadow: 0 15px 40px rgba(245,158,11,0.3);
    }
    .uncat-card.saved {
        border-right-color: #10b981;
        background: linear-gradient(135deg, #f0fdf4, #ffffff);
    }
    .uncat-card::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 100%; height: 3px;
        background: linear-gradient(90deg, #f59e0b, #f97316, #fb923c);
        border-radius: 16px 16px 0 0;
        opacity: 0.7;
    }
    .uncat-card.saved::before {
        background: linear-gradient(90deg, #10b981, #059669);
    }
    .uncat-index {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 999px;
        background: linear-gradient(135deg, #f59e0b, #ea580c);
        color: #fff;
        font-weight: 800;
        font-size: 16px;
        box-shadow: 0 4px 10px rgba(234, 88, 12, 0.25);
    }

    /* ===== Searchable Select ===== */
    .search-select {
        position: relative;
        min-width: 200px;
        flex: 1;
    }
    .search-select input.search-display {
        width: 100%;
        padding: 10px 36px 10px 14px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13px;
        transition: all 0.2s ease;
        background: #f8fafc;
        cursor: pointer;
        font-weight: 500;
    }
    .search-select input.search-display:hover { border-color: #cbd5e1; background: white; }
    .search-select input.search-display:focus {
        border-color: #f59e0b;
        background: white;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.15);
        outline: none;
    }
    .search-select.has-value input.search-display {
        background: white;
        border-color: #f59e0b;
        color: #92400e;
        font-weight: 600;
    }
    .search-select .dropdown {
        position: absolute;
        top: calc(100% + 6px);
        left: 0; right: 0;
        background: white;
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        max-height: 260px;
        overflow-y: auto;
        z-index: 100;
        display: none;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        animation: dropdownSlide 0.18s ease-out;
    }
    @keyframes dropdownSlide {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .search-select .dropdown.open { display: block; }
    .search-select .dropdown .search-wrap {
        padding: 10px;
        position: sticky;
        top: 0;
        background: white;
        z-index: 2;
        border-bottom: 1px solid #f1f5f9;
    }
    .search-select .dropdown .search-input {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12px;
        transition: all 0.2s ease;
    }
    .search-select .dropdown .search-input:focus {
        border-color: #f59e0b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(245,158,11,0.1);
    }
    .search-select .dropdown .option {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.15s ease;
        border-bottom: 1px solid #f8fafc;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
        color: #334155;
    }
    .search-select .dropdown .option:last-child { border-bottom: none; }
    .search-select .dropdown .option:hover,
    .search-select .dropdown .option.selected {
        background: linear-gradient(90deg, #fef3c7, #fffbeb);
        color: #92400e;
        padding-right: 20px;
    }
    .search-select .dropdown .option.selected { font-weight: 700; }
    .search-select .dropdown .option.selected::after {
        content: '✓';
        margin-right: auto;
        color: #f59e0b;
        font-weight: 700;
    }
    .search-select .dropdown .no-results {
        padding: 16px;
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
    }
    .search-select .clear-btn {
        position: absolute;
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 700;
    }
    .search-select .clear-btn:hover {
        background: #fecaca;
        color: #dc2626;
        transform: translateY(-50%) scale(1.1);
    }
    .search-select.has-value .clear-btn { display: flex; }

    /* ===== زر الحفظ ===== */
    .save-btn {
        padding: 10px 22px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 4px 12px rgba(16,185,129,0.35);
        min-height: 42px;
        letter-spacing: 0.2px;
    }
    .save-btn:hover:not(:disabled) {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16,185,129,0.5);
    }
    .save-btn:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
    .save-btn.saved {
        background: linear-gradient(135deg, #2f6093, #1d4a78);
        box-shadow: 0 4px 12px rgba(47,96,147,0.35);
    }

    /* ===== زر الملاحظات ===== */
    .notes-btn {
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid #e2e8f0;
        background: white;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 42px;
    }
    .notes-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #334155;
        transform: translateY(-1px);
    }
    .notes-btn.has-notes {
        border-color: #46b397;
        background: #f5f3ff;
        color: #6d28d9;
    }

    /* ===== شارات ===== */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.2px;
    }
    .badge-user { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af; }
    .badge-date { background: linear-gradient(135deg, #f1f5f9, #e2e8f0); color: #475569; }
    .badge-note { background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: #6b21a5; }
    .badge-owner { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; }

    /* شارة صغيرة للتصنيف */
    .mini-tag {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2px 8px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.2px;
    }
    .mini-tag.tag-project {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border: 1px solid #93c5fd;
    }
    .mini-tag.tag-expense {
        background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
        color: #6b21a5;
        border: 1px solid #d8b4fe;
    }
    .mini-tag.tag-notes {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    /* ===== عدّاد بنفسجي ===== */
    .count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #23967b, #6d28d9);
        color: white;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 10px;
        min-width: 26px;
        box-shadow: 0 2px 6px rgba(139,92,246,0.35);
        letter-spacing: 0.3px;
    }
    .count-badge.zero { background: #e2e8f0; color: #94a3b8; box-shadow: none; }

    /* ===== Custom Select ===== */
    .custom-select { position: relative; width: 100%; }
    .custom-select.disabled { opacity: 0.6; pointer-events: none; }
    .custom-select-trigger {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: white;
        font-size: 13px;
        min-height: 42px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #1e293b;
        font-weight: 500;
    }
    .custom-select-trigger:hover { border-color: #cbd5e1; background: #f8fafc; }
    .custom-select.open .custom-select-trigger {
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.15);
        background: white;
    }
    .custom-select-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1;
        text-align: right;
    }
    .custom-select-arrow {
        flex-shrink: 0;
        color: #94a3b8;
        transition: transform 0.2s ease;
        margin-right: 8px;
    }
    .custom-select.open .custom-select-arrow { transform: rotate(180deg); color: #f59e0b; }
    .custom-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0; right: 0;
        background: white;
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        z-index: 200;
        display: none;
        max-height: 340px;
        overflow: hidden;
        flex-direction: column;
        animation: dropdownSlide 0.18s ease-out;
    }
    .custom-select.open .custom-select-menu { display: flex; }
    .custom-select-search {
        padding: 10px;
        border-bottom: 1px solid #f1f5f9;
        background: white;
    }
    .custom-select-search input {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12px;
        transition: all 0.2s ease;
    }
    .custom-select-search input:focus {
        border-color: #f59e0b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(245,158,11,0.1);
    }
    .custom-select-options { overflow-y: auto; max-height: 280px; }
    .custom-select-option {
        padding: 10px 16px;
        cursor: pointer;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        transition: all 0.15s ease;
        border-bottom: 1px solid #f8fafc;
        font-weight: 500;
        color: #334155;
    }
    .custom-select-option:hover {
        background: linear-gradient(90deg, #fef3c7, #fffbeb);
        color: #92400e;
        padding-right: 20px;
    }
    .custom-select-option.selected {
        background: linear-gradient(90deg, #fef3c7, #fffbeb);
        font-weight: 700;
        color: #92400e;
    }
    .custom-select-option .option-label {
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .custom-select-option .count-badge { flex-shrink: 0; }
    .custom-select-option.hidden { display: none; }

    /* ===== إحصائيات ===== */
    .stat-card-mini {
        background: white;
        border-radius: 16px;
        padding: 16px 20px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.3s ease;
        border-right: 5px solid;
        position: relative;
        overflow: hidden;
    }
    .stat-card-mini:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
    .stat-card-mini.amber { border-color: #f59e0b; }
    .stat-card-mini.emerald { border-color: #10b981; }
    .stat-card-mini .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }
    .stat-card-mini.amber .stat-icon { background: linear-gradient(135deg, #fef3c7, #fde68a); }
    .stat-card-mini.emerald .stat-icon { background: linear-gradient(135deg, #d1fae5, #a7f3d0); }
    .stat-card-mini .stat-label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .stat-card-mini .stat-value {
        font-size: 24px;
        font-weight: 800;
        margin-top: 2px;
        line-height: 1.1;
    }
    .stat-card-mini.amber .stat-value { color: #d97706; }
    .stat-card-mini.emerald .stat-value { color: #059669; }

    /* ===== التبويبات ===== */
    .main-tab-btn {
        background: transparent;
        color: #6b7280;
        border: none;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        position: relative;
        transition: all 0.3s ease;
        padding: 14px 20px;
        font-size: 14px;
        font-weight: 600;
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        touch-action: manipulation;
        white-space: nowrap;
    }
    .main-tab-btn:hover { background: #f9fafb; color: #374151; }
    .main-tab-btn.active { color: #f59e0b; font-weight: 700; }
    .main-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0; width: 100%; height: 3px;
        background: linear-gradient(90deg, #f59e0b, #f97316);
        border-radius: 3px;
        animation: tabSlide 0.3s ease;
    }
    @keyframes tabSlide {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }

    /* ===== سجل العمليات ===== */
    .history-item {
        background: white;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 12px;
        border-right: 4px solid;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.2s ease;
        animation: slideInRight 0.3s ease;
    }
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .history-item:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.1); transform: translateX(-3px); }
    .history-item.type-project { border-color: #3b82f6; }
    .history-item.type-expense { border-color: #23967b; }
    .history-item.type-notes { border-color: #f59e0b; }

    .history-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .history-item.type-project .history-icon { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }
    .history-item.type-expense .history-icon { background: linear-gradient(135deg, #ede9fe, #ddd6fe); }
    .history-item.type-notes .history-icon { background: linear-gradient(135deg, #fef3c7, #fde68a); }

    .history-time {
        font-size: 14px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .history-main-title {
        font-size: 18px;
        font-weight: 800;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .history-main-title .title-project { color: #1e40af; }
    .history-main-title .title-expense { color: #6b21a5; }
    .history-main-title .title-description { color: #334155; }

    .history-sub-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
    }

    .history-detail-box {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        margin-top: 10px;
        font-size: 15px;
        color: #475569;
        line-height: 1.8;
    }
    .history-detail-box .detail-row {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        padding: 3px 0;
    }
    .history-detail-box .detail-label {
        color: #94a3b8;
        font-weight: 600;
        min-width: 90px;
        flex-shrink: 0;
    }
    .history-detail-box .detail-value {
        color: #1e293b;
        font-weight: 500;
        word-break: break-word;
        flex: 1;
    }

    .notes-compare {
        display: grid;
        grid-template-columns: 1fr;
        gap: 6px;
        margin-top: 8px;
    }
    .notes-compare .old {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 15px;
    }
    .notes-compare .new {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 15px;
    }
    .notes-compare .label {
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .notes-compare .old .label { color: #991b1b; }
    .notes-compare .new .label { color: #166534; }

    .animate-spin { animation: spin 0.8s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }

    .dropdown::-webkit-scrollbar,
    .custom-select-options::-webkit-scrollbar,
    #historyList::-webkit-scrollbar { width: 6px; }
    .dropdown::-webkit-scrollbar-track,
    .custom-select-options::-webkit-scrollbar-track,
    #historyList::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    .dropdown::-webkit-scrollbar-thumb,
    .custom-select-options::-webkit-scrollbar-thumb,
    #historyList::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        border-radius: 10px;
    }

    @media (max-width: 768px) {
        .uncat-card { padding: 14px; }
        .search-select { min-width: 100%; }
        .stat-card-mini .stat-value { font-size: 20px; }
        .history-detail-box .detail-label { min-width: 70px; font-size: 11px; }
    }
</style>

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-gray-50 to-amber-50/30">
    <div class="container mx-auto px-3 py-4 max-w-7xl">

        {{-- رأس الصفحة --}}
        <div class="relative mb-5">
            <div class="absolute inset-0 bg-gradient-to-r from-amber-500/10 to-orange-500/10 rounded-2xl blur-2xl"></div>
            <div class="relative flex items-center justify-between gap-3 flex-wrap">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/40 transition-transform hover:scale-105">
                        <span class="text-3xl">⚠️</span>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
                            القيود غير المصنفة
                        </h1>
                        <p class="text-xs text-gray-500 flex items-center gap-2 mt-0.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            صنّف القيود بسرعة عبر اختيار مشروع أو نوع مصروف
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- التبويبات --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100/80 overflow-hidden mb-4">
            <div class="flex border-b border-gray-200 bg-gray-50/60">
                <button onclick="switchMainTab('filter')" id="tabFilter" class="main-tab-btn active flex-1 md:flex-none">
                    🔍 الفلترة والتصنيف
                </button>
                <button onclick="switchMainTab('history')" id="tabHistory" class="main-tab-btn flex-1 md:flex-none">
                    📜 آخر العمليات
                    <span id="historyCount" class="count-badge zero" style="margin-right:6px;">0</span>
                </button>
            </div>
        </div>

        {{-- قسم الفلترة --}}
        <div id="filterTabContent">

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100/80 p-5 mb-4">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-100 to-blue-100 flex items-center justify-center text-base">🔎</div>
                    <h2 class="font-bold text-gray-700 text-sm">الفلاتر</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">👤 المستخدم</label>
                        <div class="custom-select" id="userDropdown">
                            <button type="button" class="custom-select-trigger" onclick="toggleCustomSelect('userDropdown')">
                                <svg class="custom-select-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                                <span class="custom-select-label">كل المستخدمين</span>
                            </button>
                            <div class="custom-select-menu">
                                <div class="custom-select-search">
                                    <input type="text" placeholder="🔍 بحث..." oninput="filterCustomSelect('userDropdown', this.value)">
                                </div>
                                <div class="custom-select-options" id="userDropdownOptions">
                                    <div class="custom-select-option selected" data-value="">
                                        <span class="option-label">كل المستخدمين</span>
                                    </div>
                                    @foreach($users as $user)
                                        <div class="custom-select-option" data-value="{{ $user->id }}">
                                            <span class="option-label">{{ $user->name_ar }}</span>
                                            <span class="count-badge zero" data-count-badge>0</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">📄 الصفحة</label>
                        <div class="custom-select disabled" id="noteDropdown">
                            <button type="button" class="custom-select-trigger" onclick="toggleCustomSelect('noteDropdown')">
                                <svg class="custom-select-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
                                <span class="custom-select-label">كل الصفحات</span>
                            </button>
                            <div class="custom-select-menu">
                                <div class="custom-select-search">
                                    <input type="text" placeholder="🔍 بحث..." oninput="filterCustomSelect('noteDropdown', this.value)">
                                </div>
                                <div class="custom-select-options" id="noteDropdownOptions">
                                    <div class="custom-select-option selected" data-value="">
                                        <span class="option-label">كل الصفحات</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">📆 من تاريخ</label>
                        <input type="date" id="filterDateFrom" class="w-full p-2.5 rounded-xl border-2 border-gray-200 focus:border-amber-400 focus:ring-4 focus:ring-amber-200/50 transition text-sm min-h-[42px] font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">📆 إلى تاريخ</label>
                        <input type="date" id="filterDateTo" class="w-full p-2.5 rounded-xl border-2 border-gray-200 focus:border-amber-400 focus:ring-4 focus:ring-amber-200/50 transition text-sm min-h-[42px] font-medium">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 mt-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <input type="text" id="filterSearch" placeholder="🔍 بحث في الوصف أو صاحب الحساب أو اسم الصفحة..." class="w-full p-2.5 pr-10 rounded-xl border-2 border-gray-200 focus:border-amber-400 focus:ring-4 focus:ring-amber-200/50 transition text-sm min-h-[42px] font-medium">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
                    </div>
                    <button onclick="loadData()" class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl font-bold shadow-lg shadow-amber-500/30 transition active:scale-95 text-sm">
                        🔍 عرض
                    </button>
                    <button onclick="resetFilters()" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-semibold transition active:scale-95 text-sm">
                        🔄 إعادة تعيين
                    </button>
                </div>
            </div>

            <div id="statsSection" class="hidden mb-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="stat-card-mini amber">
                        <div class="stat-icon">📋</div>
                        <div>
                            <div class="stat-label">عدد القيود</div>
                            <div class="stat-value" id="statCount">0</div>
                        </div>
                    </div>
                    <div class="stat-card-mini emerald">
                        <div class="stat-icon">💰</div>
                        <div>
                            <div class="stat-label">إجمالي المبلغ</div>
                            <div class="stat-value" id="statTotal">0</div>
                        </div>
                    </div>
                </div>
                <div id="printUncatWrap" class="hidden mt-3 flex justify-end">
                    <button type="button" onclick="printUncategorizedResults()" class="px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 text-white rounded-xl font-bold shadow-lg shadow-indigo-500/25 transition active:scale-95 text-sm flex items-center gap-2">
                        🖨️ طباعة التقرير
                    </button>
                </div>
            </div>

            <div id="listSection" class="hidden">
                <div id="transactionsList"></div>
            </div>

            <div id="emptyState" class="hidden text-center py-16 text-gray-400">
                <div class="text-6xl mb-3 opacity-30">📭</div>
                <p class="text-lg font-medium">لا توجد قيود غير مصنفة</p>
                <p class="text-sm mt-1">جرب تغيير الفلاتر أو البحث</p>
            </div>
        </div>

        {{-- قسم سجل العمليات --}}
        <div id="historyTabContent" class="hidden">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100/80 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-indigo-50/50 to-transparent flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                            <span class="text-xl">📜</span>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800 text-base">سجل العمليات</h2>
                            <p class="text-xs text-gray-400">جميع التصنيفات التي قمت بها في هذه الجلسة</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="text" id="historySearch" oninput="renderHistory()" placeholder="🔍 بحث في آخر العمليات..." class="w-full sm:w-64 p-2 rounded-xl border-2 border-indigo-100 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 transition text-sm min-h-[38px]">
                        <button onclick="exportHistory()" class="px-3 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg font-semibold text-xs transition shadow-md active:scale-95 flex items-center gap-1">
                            📊 Excel
                        </button>
                        <button onclick="clearHistory()" class="px-3 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg font-semibold text-xs transition active:scale-95 flex items-center gap-1">
                            🗑️ مسح السجل
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 p-4 bg-gray-50/50 border-b border-gray-100">
                    <div class="text-center p-3 bg-white rounded-xl shadow-sm">
                        <div class="text-xs text-gray-400 font-semibold mb-1">إجمالي العمليات</div>
                        <div class="text-xl font-bold text-indigo-600" id="histTotalCount">0</div>
                    </div>
                    <div class="text-center p-3 bg-white rounded-xl shadow-sm">
                        <div class="text-xs text-gray-400 font-semibold mb-1">تصنيف كمشروع</div>
                        <div class="text-xl font-bold text-blue-600" id="histProjectCount">0</div>
                    </div>
                    <div class="text-center p-3 bg-white rounded-xl shadow-sm">
                        <div class="text-xs text-gray-400 font-semibold mb-1">تصنيف كمصروف</div>
                        <div class="text-xl font-bold text-purple-600" id="histExpenseCount">0</div>
                    </div>
                    <div class="text-center p-3 bg-white rounded-xl shadow-sm">
                        <div class="text-xs text-gray-400 font-semibold mb-1">إجمالي المبلغ</div>
                        <div class="text-xl font-bold text-emerald-600" id="histTotalAmount">0</div>
                    </div>
                </div>

                <div id="historyList" class="p-4 max-h-[70vh] overflow-y-auto"></div>

                <div id="historyEmpty" class="hidden text-center py-16 text-gray-400">
                    <div class="text-6xl mb-3 opacity-30">📭</div>
                    <p class="text-lg font-medium" id="historyEmptyTitle">لا توجد عمليات بعد</p>
                    <p class="text-sm mt-1" id="historyEmptyHint">ابدأ بتصنيف القيود وستظهر هنا</p>
                </div>
            </div>
        </div>

        <div id="loadingIndicator" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[300]">
            <div class="bg-white rounded-2xl p-6 flex items-center gap-3 shadow-2xl">
                <div class="w-8 h-8 border-4 border-amber-500 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-gray-700 font-medium">جاري التحميل...</span>
            </div>
        </div>
    </div>
</div>

{{-- مودال الملاحظات --}}
<div id="notesModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-[400] p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">📝 تعديل الملاحظات</h3>
            <button onclick="closeNotesModal()" class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">✕</button>
        </div>
        <div class="p-4">
            <textarea id="notesTextarea" rows="4" class="w-full p-3 rounded-xl border-2 border-gray-200 focus:border-amber-400 focus:ring-4 focus:ring-amber-200/50 transition text-sm resize-none font-medium" placeholder="اكتب ملاحظاتك هنا..."></textarea>
        </div>
        <div class="p-4 border-t border-gray-100 flex gap-2 justify-end">
            <button onclick="closeNotesModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-semibold transition text-sm">إلغاء</button>
            <button onclick="saveNotes()" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl font-semibold transition text-sm shadow-lg shadow-amber-500/30">💾 حفظ</button>
        </div>
    </div>
</div>

<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
<script>
// ============================================
// الروابط
// ============================================
const ROUTES = {
    data: @json(route('admin.uncategorized.data')),
    counts: @json(route('admin.uncategorized.counts')),
    notes: @json(route('admin.uncategorized.notes')),
    assignProject: @json(route('admin.uncategorized.assign-project', ['transaction' => '__ID__'])),
    assignExpense: @json(route('admin.uncategorized.assign-expense', ['transaction' => '__ID__'])),
    updateNotes: @json(route('admin.uncategorized.update-notes', ['transaction' => '__ID__'])),
};

function routeWithId(template, id) {
    return template.replace('__ID__', id);
}

const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

// ============================================
// المتغيرات
// ============================================
const PROJECTS = @json($projects);
const EXPENSE_TYPES = @json($expenseTypes);
let currentData = [];
let notesModalTransactionId = null;
let currentMainTab = 'filter';

// ============================================
// إدارة سجل العمليات
// ============================================
const HISTORY_KEY = 'uncategorized_history_v1';
const HISTORY_MAX = 500;
let operationHistory = [];

function loadHistoryFromStorage() {
    try {
        const stored = localStorage.getItem(HISTORY_KEY);
        operationHistory = stored ? JSON.parse(stored) : [];
    } catch (e) {
        operationHistory = [];
    }
}

function saveHistoryToStorage() {
    try {
        if (operationHistory.length > HISTORY_MAX) {
            operationHistory = operationHistory.slice(0, HISTORY_MAX);
        }
        localStorage.setItem(HISTORY_KEY, JSON.stringify(operationHistory));
    } catch (e) {
        console.error('Error saving history:', e);
    }
}

function addHistoryEntry(entry) {
    const fullEntry = {
        id: 'op_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9),
        timestamp: Date.now(),
        ...entry
    };
    operationHistory.unshift(fullEntry);
    saveHistoryToStorage();
    updateHistoryBadge();
}

function updateHistoryBadge() {
    const badge = document.getElementById('historyCount');
    if (!badge) return;
    const count = operationHistory.length;
    badge.textContent = count;
    badge.classList.toggle('zero', count === 0);
}

// ============================================
// التبويبات
// ============================================
function switchMainTab(tab) {
    currentMainTab = tab;
    const tabFilter = document.getElementById('tabFilter');
    const tabHistory = document.getElementById('tabHistory');
    const filterContent = document.getElementById('filterTabContent');
    const historyContent = document.getElementById('historyTabContent');

    if (tab === 'filter') {
        tabFilter.classList.add('active');
        tabHistory.classList.remove('active');
        filterContent.classList.remove('hidden');
        historyContent.classList.add('hidden');
    } else {
        tabFilter.classList.remove('active');
        tabHistory.classList.add('active');
        filterContent.classList.add('hidden');
        historyContent.classList.remove('hidden');
        renderHistory();
    }
}

// ============================================
// عرض سجل العمليات
// ============================================
function renderHistory() {
    const list = document.getElementById('historyList');
    const empty = document.getElementById('historyEmpty');

    const projectCount = operationHistory.filter(h => h.type === 'project').length;
    const expenseCount = operationHistory.filter(h => h.type === 'expense').length;
    const totalAmount = operationHistory
        .filter(h => h.type === 'project' || h.type === 'expense')
        .reduce((sum, h) => sum + (parseFloat(h.amount_raw) || 0), 0);

    document.getElementById('histTotalCount').textContent = operationHistory.length;
    document.getElementById('histProjectCount').textContent = projectCount;
    document.getElementById('histExpenseCount').textContent = expenseCount;
    document.getElementById('histTotalAmount').textContent = totalAmount.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    const searchBox = document.getElementById('historySearch');
    const query = (searchBox?.value || '').trim().toLowerCase();
    const filteredHistory = query
        ? operationHistory.filter(op => historyMatches(op, query))
        : operationHistory;

    if (operationHistory.length === 0) {
        list.innerHTML = '';
        document.getElementById('historyEmptyTitle').textContent = 'لا توجد عمليات بعد';
        document.getElementById('historyEmptyHint').textContent = 'ابدأ بتصنيف القيود وستظهر هنا';
        empty.classList.remove('hidden');
        return;
    }

    if (filteredHistory.length === 0) {
        list.innerHTML = '';
        document.getElementById('historyEmptyTitle').textContent = 'لا توجد عمليات مطابقة';
        document.getElementById('historyEmptyHint').textContent = 'جرّب كلمة أو رقماً مختلفاً';
        empty.classList.remove('hidden');
        return;
    }

    empty.classList.add('hidden');
    list.innerHTML = '';

    const fragment = document.createDocumentFragment();
    filteredHistory.forEach(op => {
        fragment.appendChild(createHistoryItem(op));
    });
    list.appendChild(fragment);
}

function historyMatches(op, query) {
    const cleanQuery = query.replace(/,/g, '');
    const fields = [
        op.target_name,
        op.description,
        op.user_name,
        op.note_title,
        op.account_owner,
        op.current_notes,
        op.old_notes,
        op.new_notes,
        op.amount,
        op.transaction_id
    ];

    return fields.some(field => {
        const text = String(field || '').toLowerCase();
        return text.includes(query) || text.replace(/,/g, '').includes(cleanQuery);
    });
}

function createHistoryItem(op) {
    const el = document.createElement('div');
    el.className = `history-item type-${op.type}`;

    const date = new Date(op.timestamp);
    const timeStr = formatRelativeTime(date);
    const fullTime = date.toLocaleString('en-EG', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });

    // شارة التصنيف الصغيرة
    let miniTag = '';
    let icon = '📝';

    if (op.type === 'project') {
        miniTag = `<span class="mini-tag tag-project">🏗️ تصنيف كمشروع</span>`;
        icon = '🏗️';
    } else if (op.type === 'expense') {
        miniTag = `<span class="mini-tag tag-expense">🏷️ تصنيف كمصروف</span>`;
        icon = '🏷️';
    } else if (op.type === 'notes') {
        miniTag = `<span class="mini-tag tag-notes">📝 تعديل ملاحظات</span>`;
        icon = '📝';
    }

    // ✅ العنوان الأساسي = المشروع/المصروف
    let mainTitle = '';
    if (op.type === 'project' || op.type === 'expense') {
        if (op.target_name) {
            const titleClass = op.type === 'project' ? 'title-project' : 'title-expense';
            const titleIcon = op.type === 'project' ? '🏗️' : '🏷️';
            mainTitle = `<span class="${titleClass}">${titleIcon} ${escapeHtml(op.target_name)}</span>`;
        } else {
            mainTitle = `<span class="title-description">📝 ${escapeHtml(op.description || 'بدون وصف')}</span>`;
        }
    } else if (op.type === 'notes') {
        mainTitle = `<span class="title-description">📝 ملاحظات قيد #${op.transaction_id || '—'}</span>`;
    }

    // ✅ صندوق التفاصيل (بدون تكرار المشروع لأنه فوق في العنوان)
    let detailBox = '';

    if (op.type === 'project' || op.type === 'expense') {
        detailBox = `
            <div class="history-detail-box">
                <div class="detail-row">
                    <span class="detail-label">💰 المبلغ:</span>
                    <span class="detail-value font-bold text-amber-600">${op.amount || '—'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">👤 المستخدم:</span>
                    <span class="detail-value">${escapeHtml(op.user_name || '—')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">📄 الصفحة:</span>
                    <span class="detail-value">${escapeHtml(op.note_title || '—')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">📝 الوصف:</span>
                    <span class="detail-value">${escapeHtml(op.description || '—')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">👤 صاحب الحساب:</span>
                    <span class="detail-value">${escapeHtml(op.account_owner || '—')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">📌 ملاحظات القيد:</span>
                    <span class="detail-value text-gray-600">${escapeHtml(op.current_notes || '—')}</span>
                </div>
            </div>
        `;
    } else if (op.type === 'notes') {
        detailBox = `
            <div class="history-detail-box">
                <div class="detail-row">
                    <span class="detail-label">💰 المبلغ:</span>
                    <span class="detail-value font-bold text-amber-600">${op.amount || '—'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">👤 المستخدم:</span>
                    <span class="detail-value">${escapeHtml(op.user_name || '—')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">📄 الصفحة:</span>
                    <span class="detail-value">${escapeHtml(op.note_title || '—')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">📝 الوصف:</span>
                    <span class="detail-value">${escapeHtml(op.description || '—')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">👤 صاحب الحساب:</span>
                    <span class="detail-value">${escapeHtml(op.account_owner || '—')}</span>
                </div>
                <div class="notes-compare">
                    <div class="old">
                        <div class="label">📌 الملاحظات القديمة</div>
                        <div>${escapeHtml(op.old_notes || '(فارغة)')}</div>
                    </div>
                    <div class="new">
                        <div class="label">✅ الملاحظات الجديدة</div>
                        <div>${escapeHtml(op.new_notes || '(فارغة)')}</div>
                    </div>
                </div>
            </div>
        `;
    }

    el.innerHTML = `
        <div class="flex items-start gap-3">
            <div class="history-icon">${icon}</div>
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="history-main-title">${mainTitle}</div>
                    <div class="history-time" title="${fullTime}">🕒 ${timeStr}</div>
                </div>

                <div class="history-sub-row">
                    ${miniTag}
                    <span class="badge badge-user">👤 ${escapeHtml(op.user_name || '—')}</span>
                    <span class="badge badge-note">📄 ${escapeHtml(op.note_title || '—')}</span>
                    <span class="text-sm text-gray-400">•</span>
                    <span class="text-sm text-gray-500">قيد #${op.transaction_id || '—'}</span>
                </div>

                ${detailBox}
            </div>
        </div>
    `;

    return el;
}

function formatRelativeTime(date) {
    const diff = Date.now() - date.getTime();
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (seconds < 60) return 'الآن';
    if (minutes < 60) return `منذ ${minutes} دقيقة`;
    if (hours < 24) return `منذ ${hours} ساعة`;
    if (days < 30) return `منذ ${days} يوم`;
    return date.toLocaleDateString('en-EG');
}

function clearHistory() {
    if (!confirm('هل أنت متأكد من مسح سجل العمليات؟ لا يمكن التراجع.')) return;
    operationHistory = [];
    saveHistoryToStorage();
    updateHistoryBadge();
    renderHistory();
    showMessage('✅ تم مسح السجل', 'success');
}

function exportHistory() {
    if (operationHistory.length === 0) {
        showMessage('لا توجد عمليات للتصدير', 'warning');
        return;
    }

    if (typeof XLSX === 'undefined') {
        showMessage('جاري تحميل مكتبة Excel...', 'info');
        const script = document.createElement('script');
        script.src = 'https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js';
        script.onload = () => exportHistory();
        document.head.appendChild(script);
        return;
    }

    const data = operationHistory.map((op, i) => ({
        '#': i + 1,
        'نوع العملية': op.type === 'project' ? 'تصنيف كمشروع'
                    : op.type === 'expense' ? 'تصنيف كمصروف'
                    : op.type === 'notes' ? 'تعديل ملاحظات'
                    : 'غير معروف',
        'رقم القيد': op.transaction_id || '',
        'المشروع/المصروف': op.target_name || '',
        'المبلغ': op.amount || '',
        'المستخدم': op.user_name || '',
        'الصفحة': op.note_title || '',
        'صاحب الحساب': op.account_owner || '',
        'الوصف': op.description || '',
        'الملاحظات القديمة': op.old_notes || '',
        'الملاحظات الجديدة': op.new_notes || '',
        'ملاحظات القيد': op.current_notes || '',
        'التاريخ': new Date(op.timestamp).toLocaleString('en-EG'),
    }));

    const ws = XLSX.utils.json_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'سجل العمليات');

    const dateStr = new Date().toISOString().split('T')[0];
    XLSX.writeFile(wb, `سجل_العمليات_${dateStr}.xlsx`);
    showMessage('✅ تم تصدير السجل', 'success');
}

// ============================================
// Searchable Select
// ============================================
const activeDropdowns = new Set();

document.addEventListener('click', (e) => {
    activeDropdowns.forEach(dd => {
        if (!dd.wrapper.contains(e.target)) {
            dd.dropdown.classList.remove('open');
            if (dd.parentCard) dd.parentCard.classList.remove('active-dropdown');
            activeDropdowns.delete(dd);
        }
    });
});

function closeAllDropdowns(except = null) {
    activeDropdowns.forEach(dd => {
        if (dd !== except) {
            dd.dropdown.classList.remove('open');
            if (dd.parentCard) dd.parentCard.classList.remove('active-dropdown');
            activeDropdowns.delete(dd);
        }
    });
}

function createSearchSelect(container, options, placeholder, onSelect) {
    const wrapper = document.createElement('div');
    wrapper.className = 'search-select';
    wrapper.innerHTML = `
        <input type="text" class="search-display" placeholder="${placeholder}" readonly>
        <span class="clear-btn">✕</span>
        <div class="dropdown">
            <div class="search-wrap">
                <input type="text" class="search-input" placeholder="🔍 بحث...">
            </div>
            <div class="options-list"></div>
        </div>
    `;
    container.appendChild(wrapper);

    const input = wrapper.querySelector('.search-display');
    const dropdown = wrapper.querySelector('.dropdown');
    const searchInput = wrapper.querySelector('.search-input');
    const optionsList = wrapper.querySelector('.options-list');
    const clearBtn = wrapper.querySelector('.clear-btn');

    const parentCard = wrapper.closest('.uncat-card');
    let selectedValue = null;
    const ddRef = { wrapper, dropdown, parentCard };

    function renderOptions(filter = '') {
        const lowerFilter = filter.toLowerCase();
        const filtered = filter
            ? options.filter(o => o.label.toLowerCase().includes(lowerFilter))
            : options;

        optionsList.innerHTML = '';

        if (filtered.length === 0) {
            const noRes = document.createElement('div');
            noRes.className = 'no-results';
            noRes.textContent = 'لا توجد نتائج';
            optionsList.appendChild(noRes);
            return;
        }

        const fragment = document.createDocumentFragment();
        filtered.forEach(o => {
            const div = document.createElement('div');
            div.className = 'option' + (selectedValue == o.value ? ' selected' : '');
            div.dataset.value = o.value;
            div.innerHTML = `${o.icon ? `<span>${o.icon}</span>` : ''}<span>${o.label}</span>`;
            fragment.appendChild(div);
        });
        optionsList.appendChild(fragment);
    }

    optionsList.addEventListener('click', (e) => {
        const opt = e.target.closest('.option');
        if (!opt) return;
        selectedValue = opt.dataset.value;
        input.value = opt.textContent.trim();
        wrapper.classList.add('has-value');
        dropdown.classList.remove('open');
        if (parentCard) parentCard.classList.remove('active-dropdown');
        activeDropdowns.delete(ddRef);
        if (onSelect) onSelect(selectedValue, opt.textContent.trim());
    });

    input.addEventListener('focus', () => {
        closeAllDropdowns(ddRef);
        activeDropdowns.add(ddRef);
        dropdown.classList.add('open');
        if (parentCard) parentCard.classList.add('active-dropdown');
        searchInput.value = '';
        renderOptions('');
        setTimeout(() => searchInput.focus(), 50);
    });

    searchInput.addEventListener('input', (e) => renderOptions(e.target.value));

    clearBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        selectedValue = null;
        input.value = '';
        wrapper.classList.remove('has-value');
        if (parentCard) parentCard.classList.remove('active-dropdown');
        if (onSelect) onSelect(null, '');
    });

    renderOptions('');

    return {
        getValue: () => selectedValue,
        reset: () => {
            selectedValue = null;
            input.value = '';
            wrapper.classList.remove('has-value');
        }
    };
}

// ============================================
// Custom Select للفلاتر
// ============================================
const openCustomSelects = new Set();

document.addEventListener('click', (e) => {
    openCustomSelects.forEach(dd => {
        if (!dd.contains(e.target)) {
            dd.classList.remove('open');
            openCustomSelects.delete(dd);
        }
    });
});

function toggleCustomSelect(id) {
    const el = document.getElementById(id);
    if (el.classList.contains('disabled')) return;

    const isOpen = el.classList.contains('open');
    openCustomSelects.forEach(dd => dd.classList.remove('open'));
    openCustomSelects.clear();

    if (!isOpen) {
        el.classList.add('open');
        openCustomSelects.add(el);
        const searchInput = el.querySelector('.custom-select-search input');
        if (searchInput) {
            searchInput.value = '';
            filterCustomSelect(id, '');
            setTimeout(() => searchInput.focus(), 50);
        }
    }
}

function filterCustomSelect(id, query) {
    const el = document.getElementById(id);
    const options = el.querySelectorAll('.custom-select-option');
    const q = query.toLowerCase().trim();

    options.forEach(opt => {
        const label = opt.querySelector('.option-label')?.textContent.toLowerCase() || '';
        opt.classList.toggle('hidden', q && !label.includes(q));
    });
}

function selectCustomOption(id, value, label) {
    const el = document.getElementById(id);
    el.querySelector('.custom-select-label').textContent = label;

    el.querySelectorAll('.custom-select-option').forEach(opt => {
        opt.classList.toggle('selected', opt.dataset.value === String(value));
    });

    el.dataset.value = value;
    el.classList.remove('open');
    openCustomSelects.delete(el);

    el.dispatchEvent(new CustomEvent('custom:change', { detail: { value } }));
}

document.querySelectorAll('#userDropdown .custom-select-option').forEach(opt => {
    opt.addEventListener('click', () => {
        selectCustomOption('userDropdown', opt.dataset.value, opt.querySelector('.option-label').textContent);
    });
});

document.getElementById('userDropdown').addEventListener('custom:change', function(e) {
    loadNotesForUser(e.detail.value);
});

// ============================================
// تحميل العدّادات
// ============================================
function loadCounts() {
    fetch(ROUTES.counts, {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
    })
    .then(async (res) => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        document.querySelectorAll('#userDropdownOptions .custom-select-option').forEach(opt => {
            const userId = opt.dataset.value;
            if (!userId) return;
            const count = data.user_counts[userId] || 0;
            const badge = opt.querySelector('[data-count-badge]');
            if (badge) {
                badge.textContent = count;
                badge.classList.toggle('zero', count === 0);
            }
        });
    })
    .catch(err => console.error('Error loading counts:', err));
}

// ============================================
// تحميل الصفحات
// ============================================
function loadNotesForUser(userId) {
    const noteDropdown = document.getElementById('noteDropdown');
    const noteOptions = document.getElementById('noteDropdownOptions');

    if (!userId) {
        noteDropdown.classList.add('disabled');
        noteOptions.innerHTML = `
            <div class="custom-select-option selected" data-value="">
                <span class="option-label">كل الصفحات</span>
            </div>
        `;
        noteDropdown.querySelector('.custom-select-label').textContent = 'كل الصفحات';
        noteDropdown.dataset.value = '';
        return;
    }

    fetch(`${ROUTES.notes}?user_id=${userId}`, {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
    })
    .then(async (res) => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        noteOptions.innerHTML = `
            <div class="custom-select-option selected" data-value="">
                <span class="option-label">كل الصفحات</span>
            </div>
        `;

        (data.notes || []).forEach(note => {
            const count = note.uncat_count || 0;
            const opt = document.createElement('div');
            opt.className = 'custom-select-option';
            opt.dataset.value = note.id;
            opt.innerHTML = `
                <span class="option-label">${note.serial_number} - ${note.title}</span>
                <span class="count-badge ${count === 0 ? 'zero' : ''}">${count}</span>
            `;
            opt.addEventListener('click', () => {
                selectCustomOption('noteDropdown', note.id, `${note.serial_number} - ${note.title}`);
            });
            noteOptions.appendChild(opt);
        });

        noteDropdown.classList.remove('disabled');
        noteDropdown.querySelector('.custom-select-label').textContent = 'كل الصفحات';
        noteDropdown.dataset.value = '';
    })
    .catch(err => {
        console.error('Error loading notes:', err);
        showMessage('حدث خطأ في تحميل الصفحات', 'error');
    });
}

// ============================================
// تحميل البيانات
// ============================================
function loadData() {
    const userId = document.getElementById('userDropdown').dataset.value || '';
    const noteId = document.getElementById('noteDropdown').dataset.value || '';
    const dateFrom = document.getElementById('filterDateFrom').value;
    const dateTo = document.getElementById('filterDateTo').value;
    const search = document.getElementById('filterSearch').value;

    const params = new URLSearchParams();
    if (userId) params.append('user_id', userId);
    if (noteId) params.append('note_id', noteId);
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    if (search) params.append('q', search);

    document.getElementById('loadingIndicator').classList.remove('hidden');

    fetch(ROUTES.data + '?' + params.toString(), {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
    })
    .then(async (res) => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        currentData = data.transactions;
        renderData(data);
        document.getElementById('loadingIndicator').classList.add('hidden');
    })
    .catch(err => {
        console.error(err);
        document.getElementById('loadingIndicator').classList.add('hidden');
        showMessage('حدث خطأ في تحميل البيانات: ' + err.message, 'error');
    });
}

// ============================================
// عرض البيانات
// ============================================
function renderData(data) {
    const statsSection = document.getElementById('statsSection');
    const listSection = document.getElementById('listSection');
    const emptyState = document.getElementById('emptyState');
    const list = document.getElementById('transactionsList');

    document.getElementById('statCount').textContent = data.count;
    document.getElementById('statTotal').textContent = data.total_amount;

    statsSection.classList.remove('hidden');
    const printWrap = document.getElementById('printUncatWrap');
    if (printWrap) {
        printWrap.classList.toggle('hidden', !data.transactions.length);
    }

    if (data.transactions.length === 0) {
        listSection.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
    }

    emptyState.classList.add('hidden');
    listSection.classList.remove('hidden');

    const fragment = document.createDocumentFragment();
    data.transactions.forEach((t, index) => {
        fragment.appendChild(createCard(t, index + 1));
    });
    list.innerHTML = '';
    list.appendChild(fragment);
}

// ============================================
// إنشاء بطاقة قيد
// ============================================
function createCard(t, index) {
    const card = document.createElement('div');
    card.className = 'uncat-card';
    card.id = `card-${t.id}`;
    card.dataset.amount = t.amount;
    card.dataset.userName = t.user_name || '';
    card.dataset.noteTitle = t.note_title || '';

    const safeNotes = (t.notes || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
    const hasNotes = t.notes && t.notes.trim().length > 0;

    card.innerHTML = `
        <div class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="uncat-index">${index}</span>
                    <span class="font-bold text-2xl text-amber-600">${t.amount}</span>
                    <span class="badge badge-user">👤 ${escapeHtml(t.user_name)}</span>
                    <span class="badge badge-date">📅 ${t.date}</span>
                    <span class="badge badge-note">📄 ${escapeHtml(t.note_title)}</span>
                </div>
                ${t.first_image_url ? `<button onclick="showImage('${t.first_image_url}')" class="text-gray-400 hover:text-amber-500 transition text-lg p-1 rounded-lg hover:bg-amber-50">🖼️</button>` : ''}
            </div>

            <p class="text-gray-800 text-base font-medium leading-relaxed">${escapeHtml(t.description)}</p>

            ${t.account_owner ? `<div class="badge badge-owner inline-block">👤 صاحب الحساب: ${escapeHtml(t.account_owner)}</div>` : ''}

            <div id="notes-display-${t.id}" class="text-sm text-gray-600 bg-gradient-to-r from-purple-50 to-white p-3 rounded-xl border border-purple-100 leading-relaxed ${hasNotes ? '' : 'hidden'}">
                📌 ${escapeHtml(t.notes || '')}
            </div>

            <div class="flex flex-wrap items-end gap-3 pt-3 border-t border-gray-100">
                <div class="search-select" id="project-select-${t.id}" style="min-width:220px;flex:1;"></div>
                <div class="search-select" id="expense-select-${t.id}" style="min-width:220px;flex:1;"></div>
                <button class="save-btn" id="save-btn-${t.id}" onclick="saveClassification(${t.id})">💾 حفظ</button>
                <button onclick="openNotesModal(${t.id}, '${safeNotes}')" class="notes-btn ${hasNotes ? 'has-notes' : ''}" id="notes-btn-${t.id}">📝 ملاحظات</button>
            </div>
        </div>
    `;

    const projectOptions = PROJECTS.map(p => ({ value: p.id, label: p.name, icon: '🏗️' }));
    const expenseOptions = EXPENSE_TYPES.map(e => ({ value: e.id, label: e.name, icon: e.icon || '🏷️' }));

    const projectSelect = createSearchSelect(
        card.querySelector(`#project-select-${t.id}`),
        projectOptions,
        '🏗️ اختر مشروع...',
        (val) => { if (val) expenseSelect.reset(); }
    );

    const expenseSelect = createSearchSelect(
        card.querySelector(`#expense-select-${t.id}`),
        expenseOptions,
        '🏷️ اختر مصروف...',
        (val) => { if (val) projectSelect.reset(); }
    );

    card._projectSelect = projectSelect;
    card._expenseSelect = expenseSelect;
    card._transactionData = t;

    return card;
}

// ============================================
// حفظ التصنيف
// ============================================
function saveClassification(transactionId) {
    const card = document.getElementById(`card-${transactionId}`);
    const projectId = card._projectSelect?.getValue();
    const expenseId = card._expenseSelect?.getValue();

    if (!projectId && !expenseId) {
        showMessage('⚠️ الرجاء اختيار مشروع أو نوع مصروف', 'warning');
        return;
    }

    const btn = document.getElementById(`save-btn-${transactionId}`);
    btn.disabled = true;
    btn.innerHTML = '<span class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full"></span> جاري الحفظ...';

    const url = projectId
        ? routeWithId(ROUTES.assignProject, transactionId)
        : routeWithId(ROUTES.assignExpense, transactionId);

    const body = projectId
        ? { project_id: projectId }
        : { expense_type_id: expenseId };

    const t = card._transactionData;

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF
        },
        body: JSON.stringify(body)
    })
    .then(async (res) => {
        if (!res.ok) {
            const text = await res.text();
            console.error('Server response:', res.status, text);
            throw new Error('HTTP ' + res.status);
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            showMessage('✅ ' + data.message, 'success');

            // إضافة سجل العملية مع كل التفاصيل
            if (projectId) {
                const project = PROJECTS.find(p => String(p.id) === String(projectId));
                addHistoryEntry({
                    type: 'project',
                    transaction_id: transactionId,
                    amount: t.amount,
                    amount_raw: t.amount_raw,
                    user_name: t.user_name || '',
                    note_title: t.note_title || '',
                    target_name: project?.name || '',
                    description: t.description || '',
                    account_owner: t.account_owner || '',
                    current_notes: t.notes || '',
                });
            } else {
                const expense = EXPENSE_TYPES.find(e => String(e.id) === String(expenseId));
                addHistoryEntry({
                    type: 'expense',
                    transaction_id: transactionId,
                    amount: t.amount,
                    amount_raw: t.amount_raw,
                    user_name: t.user_name || '',
                    note_title: t.note_title || '',
                    target_name: expense?.name || '',
                    description: t.description || '',
                    account_owner: t.account_owner || '',
                    current_notes: t.notes || '',
                });
            }

            card.classList.add('saved');
            btn.classList.add('saved');
            btn.innerHTML = '✅ تم الحفظ';

            setTimeout(() => {
                card.style.transition = 'all 0.4s ease';
                card.style.opacity = '0';
                card.style.transform = 'translateX(-30px)';
                setTimeout(() => {
                    card.remove();
                    updateStatsAfterRemoval();
                }, 400);
            }, 1200);
        } else {
            showMessage('❌ ' + data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '💾 حفظ';
        }
    })
    .catch(err => {
        console.error(err);
        showMessage('حدث خطأ في الحفظ: ' + err.message, 'error');
        btn.disabled = false;
        btn.innerHTML = '💾 حفظ';
    });
}

function updateStatsAfterRemoval() {
    const remaining = document.querySelectorAll('.uncat-card').length;
    document.getElementById('statCount').textContent = remaining;

    let total = 0;
    document.querySelectorAll('.uncat-card .text-amber-600').forEach(el => {
        total += parseFloat(el.textContent.replace(/,/g, '')) || 0;
    });
    document.getElementById('statTotal').textContent = total.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    document.querySelectorAll('#transactionsList .uncat-index').forEach((badge, i) => {
        badge.textContent = i + 1;
    });

    if (remaining === 0) {
        document.getElementById('listSection').classList.add('hidden');
        document.getElementById('emptyState').classList.remove('hidden');
    }

    loadCounts();
}

// ============================================
// الملاحظات
// ============================================
function openNotesModal(transactionId, currentNotes) {
    notesModalTransactionId = transactionId;
    document.getElementById('notesTextarea').value = currentNotes;
    document.getElementById('notesModal').classList.remove('hidden');
    document.getElementById('notesModal').classList.add('flex');
}

function closeNotesModal() {
    document.getElementById('notesModal').classList.add('hidden');
    document.getElementById('notesModal').classList.remove('flex');
    notesModalTransactionId = null;
}

function saveNotes() {
    if (!notesModalTransactionId) return;

    const transactionId = notesModalTransactionId;
    const notes = document.getElementById('notesTextarea').value;
    const url = routeWithId(ROUTES.updateNotes, transactionId);

    const card = document.getElementById(`card-${transactionId}`);
    const t = card?._transactionData || {};

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF
        },
        body: JSON.stringify({ notes: notes })
    })
    .then(async (res) => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        if (data.success) {
            showMessage('✅ تم حفظ الملاحظات', 'success');

            addHistoryEntry({
                type: 'notes',
                transaction_id: transactionId,
                amount: t.amount || '',
                amount_raw: t.amount_raw || 0,
                user_name: t.user_name || '',
                note_title: t.note_title || '',
                description: t.description || '',
                account_owner: t.account_owner || '',
                old_notes: data.old_notes || '',
                new_notes: data.new_notes || notes,
            });

            const notesDisplay = document.getElementById(`notes-display-${transactionId}`);
            const notesBtn = document.getElementById(`notes-btn-${transactionId}`);
            const hasNotes = notes && notes.trim().length > 0;

            if (notesDisplay) {
                notesDisplay.textContent = '📌 ' + notes;
                notesDisplay.classList.toggle('hidden', !hasNotes);
            }
            if (notesBtn) {
                notesBtn.classList.toggle('has-notes', hasNotes);
            }
            if (card && card._transactionData) {
                card._transactionData.notes = notes;
            }
            closeNotesModal();
        } else {
            showMessage('❌ ' + data.message, 'error');
        }
    })
    .catch(err => {
        console.error(err);
        showMessage('حدث خطأ: ' + err.message, 'error');
    });
}

// ============================================
// إعادة تعيين الفلاتر
// ============================================
function resetFilters() {
    selectCustomOption('userDropdown', '', 'كل المستخدمين');
    selectCustomOption('noteDropdown', '', 'كل الصفحات');
    document.getElementById('noteDropdown').classList.add('disabled');
    document.getElementById('noteDropdownOptions').innerHTML = `
        <div class="custom-select-option selected" data-value="">
            <span class="option-label">كل الصفحات</span>
        </div>
    `;

    document.getElementById('filterSearch').value = '';
    document.getElementById('statsSection').classList.add('hidden');
    document.getElementById('listSection').classList.add('hidden');
    document.getElementById('emptyState').classList.add('hidden');
    const printWrap = document.getElementById('printUncatWrap');
    if (printWrap) printWrap.classList.add('hidden');
}

function printUncategorizedResults() {
    if (!currentData || currentData.length === 0) {
        showMessage('لا توجد نتائج للطباعة. اعرض البيانات أولاً.', 'warning');
        return;
    }

    const COMPANY_NAME = 'شركة القمم العاليــة';
    const title = 'تقرير القيود غير المصنفة';
    const printDate = new Date().toLocaleDateString('ar-EG', { year: 'numeric', month: 'long', day: 'numeric' });
    const printTime = new Date().toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
    const search = (document.getElementById('filterSearch')?.value || '').trim();
    const dateFrom = document.getElementById('filterDateFrom')?.value || '';
    const dateTo = document.getElementById('filterDateTo')?.value || '';
    const userLabel = document.querySelector('#userDropdown .custom-select-label')?.textContent || 'كل المستخدمين';
    const noteLabel = document.querySelector('#noteDropdown .custom-select-label')?.textContent || 'كل الصفحات';
    const total = currentData.reduce(function(sum, t) {
        return sum + parseFloat(String(t.amount_raw != null ? t.amount_raw : t.amount).toString().replace(/,/g, '') || 0);
    }, 0);
    const formattedTotal = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fileName = 'تقرير_القيود_غير_المصنفة_' + new Date().toISOString().slice(0, 10);

    let filterInfo = '<div class="print-filter-info">👤 ' + escapeHtml(userLabel) + ' | 📄 ' + escapeHtml(noteLabel) + '</div>';
    if (search) {
        filterInfo += '<div class="print-filter-info">🔍 كلمة البحث: ' + escapeHtml(search) + '</div>';
    }

    function hasPrintValue(value) {
        return value != null && String(value).trim() !== '' && String(value).trim() !== '—';
    }
    const showDescription = currentData.some(function(t) { return hasPrintValue(t.description); });
    const showNotes = currentData.some(function(t) { return hasPrintValue(t.notes); });
    const showOwner = currentData.some(function(t) { return hasPrintValue(t.account_owner); });
    const showNoteTitle = currentData.some(function(t) { return hasPrintValue(t.note_title); });
    const showDate = currentData.some(function(t) { return hasPrintValue(t.date); });

    const printHtml = `<!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>${title}</title>
        <style>
            *{margin:0;padding:0;box-sizing:border-box}
            body{font-family:'Segoe UI',Tahoma,Arial,sans-serif;padding:15px;background:white;font-size:15px;line-height:1.65;-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
            @media print{@page{size:A4 landscape;margin:8mm 10mm}body{padding:0}.no-print{display:none!important}}
            .print-header{background:linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);border-radius:12px;padding:18px 22px;margin-bottom:18px;color:white}
            .print-header-content{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
            .print-header-right{display:flex;align-items:center;gap:12px}
            .print-logo{font-size:30px;background:rgba(255,255,255,0.15);width:50px;height:50px;border-radius:10px;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,0.2)}
            .print-title h1{font-size:22px;font-weight:800}
            .print-title .subtitle{font-size:14px;opacity:0.9}
            .print-header-left{text-align:left;font-size:13px;opacity:0.9;background:rgba(255,255,255,0.1);padding:8px 14px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);line-height:1.7}
            .print-filter-info{margin-top:8px;padding:6px 12px;background:rgba(255,255,255,0.08);border-radius:6px;border:1px dashed rgba(255,255,255,0.2);display:inline-block;font-size:13px;margin-left:6px}
            .print-range-info{margin-top:6px;font-size:15px;opacity:0.95}
            .print-total-summary{background:linear-gradient(135deg,#10b981,#059669);color:white;padding:10px 18px;border-radius:8px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;font-size:15px;font-weight:600}
            .print-total-summary span:last-child{font-size:20px;font-weight:800}
            .print-table-wrapper{background:white;border-radius:8px;overflow-x:auto;border:1px solid #e8edf5}
            .print-table{width:100%;border-collapse:collapse;font-size:14px;min-width:650px}
            .print-table thead{background:#f1f5f9}
            .print-table th{padding:11px 12px;text-align:center;font-weight:700;font-size:13px;color:#334155;text-transform:uppercase;border-bottom:2px solid #cbd5e1;white-space:nowrap}
            .print-table td{padding:9px 10px;border-bottom:1px solid #f1f5f9;vertical-align:middle;text-align:right;font-size:14px}
            .print-table tbody tr:nth-child(even){background:#fafcff}
            .col-amount{font-weight:700;color:#1e40af;text-align:center;white-space:nowrap;font-size:16px}
            .col-date{text-align:center;white-space:nowrap}
            .col-notes{font-size:13px;color:#4b5563}
            .print-footer{margin-top:20px;padding-top:14px;border-top:2px solid #e8edf5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;font-size:13px}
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
            <div class="print-range-info">📅 الفترة: <strong>${escapeHtml(dateFrom || '—')} إلى ${escapeHtml(dateTo || '—')}</strong></div>
            ${filterInfo}
        </div>
        <div class="print-total-summary">
            <span>📊 عدد القيود: ${currentData.length}</span>
            <span>💰 ${formattedTotal}</span>
        </div>
        <div class="print-table-wrapper">
            <table class="print-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المبلغ</th>
                        ${showDescription ? '<th>البيان</th>' : ''}
                        ${showNotes ? '<th>الملاحظات</th>' : ''}
                        ${showOwner ? '<th>صاحب الحساب</th>' : ''}
                        ${showNoteTitle ? '<th>الصفحة</th>' : ''}
                        ${showDate ? '<th>التاريخ</th>' : ''}
                    </tr>
                </thead>
                <tbody>
                    ${currentData.map(function(t, i) {
                        return '<tr>' +
                            '<td style="text-align:center">' + (i + 1) + '</td>' +
                            '<td class="col-amount">' + escapeHtml(t.amount) + '</td>' +
                            (showDescription ? '<td>' + escapeHtml(t.description || '—') + '</td>' : '') +
                            (showNotes ? '<td class="col-notes">' + escapeHtml(t.notes) + '</td>' : '') +
                            (showOwner ? '<td>' + escapeHtml(t.account_owner) + '</td>' : '') +
                            (showNoteTitle ? '<td>' + escapeHtml(t.note_title) + '</td>' : '') +
                            (showDate ? '<td class="col-date">' + (t.date || '—') + '</td>' : '') +
                        '</tr>';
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
                <span>📄 ${currentData.length} قيد</span>
                <span>💰 ${formattedTotal}</span>
            </div>
        </div>
        <button class="print-button no-print" onclick="window.print()">🖨️ اضغط للطباعة</button>
        <script>
            document.title='${fileName}';
            setTimeout(function() { window.print(); setTimeout(function() { window.close(); }, 500); }, 300);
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
// مساعدة
// ============================================
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showMessage(message, type) {
    const colors = {
        success: 'bg-gradient-to-r from-emerald-500 to-green-600',
        error: 'bg-gradient-to-r from-red-500 to-rose-600',
        warning: 'bg-gradient-to-r from-amber-500 to-orange-600',
        info: 'bg-gradient-to-r from-blue-500 to-indigo-600'
    };
    const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };

    const msg = document.createElement('div');
    msg.className = `fixed top-20 left-1/2 -translate-x-1/2 ${colors[type] || colors.info} text-white px-5 py-3 rounded-xl shadow-2xl z-[500] text-sm flex items-center gap-2 border border-white/20 backdrop-blur-sm font-semibold`;
    msg.innerHTML = `<span>${icons[type] || 'ℹ️'}</span><span>${message}</span>`;
    document.body.appendChild(msg);

    setTimeout(() => {
        msg.style.opacity = '0';
        msg.style.transform = 'translate(-50%, -20px)';
        msg.style.transition = 'all 0.3s ease';
        setTimeout(() => msg.remove(), 300);
    }, 2500);
}

function showImage(url) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black/90 backdrop-blur-2xl flex items-center justify-center z-[500] p-4';
    modal.innerHTML = `
        <div class="relative max-w-[95vw] max-h-[95vh]">
            <img src="${url}" class="max-w-[90vw] max-h-[85vh] object-contain rounded-xl shadow-2xl">
            <button onclick="this.closest('.fixed').remove()" class="absolute top-2 right-2 bg-black/60 hover:bg-red-500/80 text-white w-10 h-10 rounded-full transition-all text-xl flex items-center justify-center">✕</button>
        </div>
    `;
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.remove();
    });
    document.body.appendChild(modal);
}

document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const threeYearsAgo = new Date(today);
    threeYearsAgo.setFullYear(today.getFullYear() - 3);

    document.getElementById('filterDateFrom').value = threeYearsAgo.toISOString().split('T')[0];
    document.getElementById('filterDateTo').value = today.toISOString().split('T')[0];

    loadHistoryFromStorage();
    updateHistoryBadge();
    loadCounts();
    loadData();
});
</script>
@endsection