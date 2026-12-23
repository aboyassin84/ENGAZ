@extends('layouts.app')

@section('title', '📊 تقرير المالك')

<style>
    .tab-btn {
        background: transparent;
        color: #6b7280;
        border: none;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        position: relative;
        transition: all 0.3s ease;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 500;
        min-height: 44px;
        touch-action: manipulation;
        white-space: nowrap;
    }
    .tab-btn.active {
        color: #1d4a78;
        font-weight: 600;
    }
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #2f6093, #23967b);
        border-radius: 3px;
    }
    
    .tab-panel {
        display: none;
        padding: 14px 16px;
    }
    .tab-panel.active {
        display: block;
    }
    
    #transactionsList::-webkit-scrollbar { width: 6px; }
    #transactionsList::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    #transactionsList::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #6189b0, #46b397); border-radius: 10px; }
    
    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 14px 12px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border-right: 4px solid;
        min-height: 80px;
        overflow: hidden;
    }
    .stat-card:hover, .stat-card:active {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    .stat-card .icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }
    .stat-card:hover .icon {
        transform: scale(1.08) rotate(-4deg);
    }
    .stat-card .label {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .stat-card .value {
        font-size: 18px;
        font-weight: 700;
        margin-top: 2px;
        transition: all 0.3s ease;
        line-height: 1.2;
        word-break: break-word;
    }
    .stat-card.border-indigo { border-color: #2f6093; }
    .stat-card.border-blue { border-color: #3b82f6; }
    .stat-card.border-emerald { border-color: #10b981; }
    .stat-card.border-purple { border-color: #23967b; }
    .stat-card.border-amber { border-color: #d97706; }
    .stat-card.border-green { border-color: #059669; }
    .stat-card .icon-indigo { background: #f1f6fa; color: #2f6093; }
    .stat-card .icon-blue { background: #dbeafe; color: #3b82f6; }
    .stat-card .icon-emerald { background: #d1fae5; color: #10b981; }
    .stat-card .icon-purple { background: #ede9fe; color: #23967b; }
    
    .filter-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        min-height: 48px;
        align-items: center;
        transition: all 0.3s ease;
        cursor: pointer;
        touch-action: manipulation;
    }
    .filter-tags:hover, .filter-tags:active {
        border-color: #2f6093;
        background: #f1f4ff;
        box-shadow: 0 0 0 4px rgba(47,96,147,0.1);
    }
    .filter-tags .placeholder {
        color: #94a3b8;
        font-size: 14px;
    }
    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f1f6fa;
        color: #1d4a78;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s ease;
        border: 1px solid #c3d5e6;
        min-height: 32px;
    }
    .filter-tag .remove {
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        opacity: 0.65;
        transition: all 0.2s ease;
        margin-right: 2px;
        padding: 2px;
        min-width: 20px;
        min-height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    .filter-tag .remove:hover, .filter-tag .remove:active {
        opacity: 1;
        color: #dc2626;
        background: rgba(220,38,38,0.1);
        transform: scale(1.15);
    }
    .filter-tag.project { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
    .filter-tag.expense { background: #f3e8ff; color: #6b21a5; border-color: #d8b4fe; }
    
    .filter-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
        backdrop-filter: blur(6px);
        z-index: 500;
        align-items: center;
        justify-content: center;
        padding: 12px;
        overflow-y: auto;
    }
    .filter-modal.active {
        display: flex;
    }
    .filter-modal-content {
        background: white;
        border-radius: 18px;
        max-width: 750px;
        width: 100%;
        max-height: 85vh;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(0,0,0,0.28);
        display: flex;
        flex-direction: column;
        margin: auto;
    }
    .filter-modal-header {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        flex-shrink: 0;
        min-height: 52px;
    }
    .filter-modal-header h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
    }
    .filter-modal-header .close {
        cursor: pointer;
        font-size: 22px;
        color: #94a3b8;
        transition: all 0.2s ease;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        touch-action: manipulation;
        flex-shrink: 0;
    }
    .filter-modal-header .close:hover, .filter-modal-header .close:active {
        background: #f1f5f9;
        color: #1e293b;
        transform: rotate(90deg);
    }
    .filter-modal-body {
        padding: 14px 18px;
        overflow-y: auto;
        flex: 1;
        min-height: 0;
        max-height: calc(85vh - 120px);
    }
    .filter-modal-body .search-box {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
        min-height: 42px;
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .filter-modal-body .search-box:focus {
        border-color: #2f6093;
        outline: none;
        box-shadow: 0 0 0 4px rgba(47,96,147,0.15), 0 4px 12px rgba(47,96,147,0.15);
    }
    .filter-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        padding-bottom: 6px;
    }
    .filter-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 13px;
        color: #334155;
        min-height: 42px;
        touch-action: manipulation;
        background: white;
        border: 1px solid #f1f5f9;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .filter-option:hover, .filter-option:active {
        background: #f1f5f9;
        transform: translateX(3px);
        border-color: #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .filter-option input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #2f6093;
        cursor: pointer;
        flex-shrink: 0;
    }
    .filter-option .count {
        font-size: 11px;
        color: #94a3b8;
        margin-right: auto;
        background: #f1f5f9;
        padding: 2px 7px;
        border-radius: 8px;
        flex-shrink: 0;
    }
    .filter-option .total-amount {
        font-size: 11px;
        font-weight: 700;
        color: #10b981;
        margin-right: 4px;
        background: #d1fae5;
        padding: 2px 8px;
        border-radius: 8px;
        flex-shrink: 0;
    }
    .filter-modal-footer {
        padding: 12px 18px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        background: #f8fafc;
        flex-shrink: 0;
        min-height: 56px;
        position: sticky;
        bottom: 0;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
    }
    .filter-modal-footer button {
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        min-height: 40px;
        touch-action: manipulation;
        flex: 1;
        max-width: 180px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .filter-modal-footer button:hover, .filter-modal-footer button:active {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        transform: translateY(-1px);
    }
    .filter-modal-footer .btn-clear {
        background: white;
        border: 1.5px solid #e2e8f0;
        color: #64748b;
    }
    .filter-modal-footer .btn-clear:hover, .filter-modal-footer .btn-clear:active {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .filter-modal-footer .btn-apply {
        background: #2f6093;
        border: none;
        color: white;
        box-shadow: 0 3px 10px rgba(47,96,147,0.35);
    }
    .filter-modal-footer .btn-apply:hover, .filter-modal-footer .btn-apply:active {
        background: #1d4a78;
        box-shadow: 0 5px 16px rgba(47,96,147,0.45);
    }
    .filter-modal-footer .btn-print-modal {
        background: #10b981;
        border: none;
        color: white;
        box-shadow: 0 3px 10px rgba(16,185,129,0.35);
    }
    .filter-modal-footer .btn-print-modal:hover, .filter-modal-footer .btn-print-modal:active {
        background: #059669;
        box-shadow: 0 5px 16px rgba(16,185,129,0.45);
    }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 12px;
    }
    .stats-cards .stat-card-sm {
        background: #b4a6f6;
        border-radius: 12px;
        padding: 10px 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        border-right: 4px solid;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        min-height: 60px;
    }
    .stats-cards .stat-card-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .stats-cards .stat-card-sm .icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .stats-cards .stat-card-sm .label {
        font-size: 14px;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .stats-cards .stat-card-sm .value {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.2;
    }
    .stats-cards .stat-card-sm.border-emerald { border-color: #10b981; }
    .stats-cards .stat-card-sm.border-indigo { border-color: #2f6093; }
    .stats-cards .stat-card-sm.border-purple { border-color: #23967b; }
    .stats-cards .stat-card-sm .icon-emerald { background: #d1fae5; color: #10b981; }
    .stats-cards .stat-card-sm .icon-indigo { background: #f1f6fa; color: #2f6093; }
    .stats-cards .stat-card-sm .icon-purple { background: #ede9fe; color: #23967b; }
    
    .filter-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 12px;
        padding: 8px 4px 12px 4px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 10px;
        font-size: 12px;
        color: #64748b;
    }
    .filter-stats .stat-badge {
        background: #f8fafc;
        padding: 3px 12px;
        border-radius: 16px;
        border: 1px solid #e8edf5;
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .filter-stats .stat-badge .num {
        font-weight: 700;
        color: #1e293b;
    }
    .filter-stats .stat-badge .amt {
        font-weight: 700;
        color: #10b981;
    }
    
    .total-badge {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 6px 14px;
        border-radius: 24px;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 3px 10px rgba(16, 185, 129, 0.3);
        transition: all 0.3s ease;
        min-height: 36px;
    }
    .total-badge span {
        font-size: 15px;
    }
    
    .search-wrapper {
        position: relative;
        flex: 1;
        max-width: 300px;
        min-width: 150px;
    }
    .search-wrapper .search-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
        transition: all 0.3s ease;
        pointer-events: none;
    }
    .search-wrapper input {
        width: 100%;
        padding: 10px 40px 10px 14px;
        border-radius: 24px;
        border: 2px solid #e2e8f0;
        font-size: 14px;
        background: #f8fafc;
        transition: all 0.3s ease;
        color: #1e293b;
        min-height: 42px;
    }
    .search-wrapper input:focus {
        border-color: #2f6093;
        background: white;
        box-shadow: 0 0 0 4px rgba(47,96,147,0.12);
        outline: none;
    }
    .search-wrapper input:focus ~ .search-icon {
        color: #2f6093;
        transform: translateY(-50%) scale(1.1);
    }
    .search-wrapper .search-clear {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #94a3b8;
        font-size: 16px;
        opacity: 0;
        transition: all 0.3s ease;
        display: none;
        width: 28px;
        height: 28px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        touch-action: manipulation;
    }
    .search-wrapper .search-clear.visible {
        opacity: 0.7;
        display: flex;
    }
    .search-wrapper .search-clear.visible:hover, .search-wrapper .search-clear.visible:active {
        opacity: 1;
        color: #dc2626;
        background: rgba(220,38,38,0.1);
        transform: translateY(-50%) scale(1.1);
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .animate-spin { animation: spin 0.8s linear infinite; }
    
    .transaction-item {
        transition: all 0.25s ease;
        cursor: default;
        touch-action: manipulation;
    }
    .transaction-item:active {
        background: #f8fafc;
    }
    
    .pulse-dot {
        animation: pulseDot 2s ease-in-out infinite;
    }
    @keyframes pulseDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
    }
    
    input[type="date"] {
        -webkit-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%236366f1' stroke-width='2'%3E%3Crect x='3' y='4' width='18' height='18' rx='2'%3E%3C/rect%3E%3Cpath d='M16 2v4M8 2v4M3 10h18'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: left 8px center;
        padding-left: 34px !important;
    }
    
    .touch-btn {
        min-height: 42px;
        touch-action: manipulation;
        user-select: none;
        -webkit-tap-highlight-color: transparent;
    }
    
    .print-buttons-group {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .print-buttons-group button {
        min-height: 36px;
        padding: 6px 14px;
        font-size: 11px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        touch-action: manipulation;
        border: none;
        display: flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .print-buttons-group button:hover, .print-buttons-group button:active {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .print-buttons-group .btn-detailed {
        background: linear-gradient(135deg, #2f6093, #23967b);
        color: white;
    }
    .print-buttons-group .btn-detailed:hover {
        background: linear-gradient(135deg, #1d4a78, #177864);
    }
    .print-buttons-group .btn-summary {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }
    .print-buttons-group .btn-summary:hover {
        background: linear-gradient(135deg, #059669, #047857);
    }
    .print-buttons-group .btn-excel {
        background: linear-gradient(135deg, #217346, #25a35c);
        color: white;
    }
    .print-buttons-group .btn-excel:hover, .print-buttons-group .btn-excel:active {
        background: linear-gradient(135deg, #1a5c38, #1e8a4a);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(33, 115, 70, 0.35);
    }
    .print-buttons-group .btn-excel svg {
        fill: currentColor;
        flex-shrink: 0;
    }
    
    @media (max-width: 1024px) {
        .container { padding-left: 8px; padding-right: 8px; }
        .stat-card { padding: 12px 10px; min-height: 75px; }
        .stat-card .value { font-size: 16px; }
        .stat-card .icon { width: 38px; height: 38px; font-size: 20px; }
        .tab-btn { padding: 8px 14px; font-size: 13px; min-height: 42px; }
        .search-wrapper { max-width: 220px; }
        .filter-options { grid-template-columns: 1fr; }
        .filter-modal-content { max-width: 88vw; }
        #userStatsSection .grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .users-dates-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 12px !important;
        }
        .users-dates-grid .border-t {
            border-top: none !important;
            padding-top: 0 !important;
        }
        input[type="date"] {
            font-size: 13px !important;
            padding: 8px 10px 8px 30px !important;
            min-height: 42px !important;
            background-size: 16px;
        }
        .stats-cards { grid-template-columns: repeat(2, 1fr); gap: 8px; }
        .stats-cards .stat-card-sm .value { font-size: 18px; }
        .print-buttons-group button { font-size: 10px; padding: 5px 10px; min-height: 32px; }
        .print-buttons-group .btn-excel { font-size: 10px; padding: 5px 10px; min-height: 32px; }
        .print-buttons-group .btn-excel svg { width: 14px; height: 14px; }
    }
    
    @media (max-width: 768px) {
        .container { padding-left: 6px; padding-right: 6px; }
        .tab-btn { padding: 8px 10px; font-size: 12px; min-height: 40px; }
        .stat-card { padding: 10px 8px; min-height: 70px; }
        .stat-card .value { font-size: 15px; }
        .stat-card .icon { width: 34px; height: 34px; font-size: 18px; }
        .total-badge { font-size: 12px; padding: 5px 10px; }
        .total-badge span { font-size: 13px; }
        .search-wrapper { max-width: 100%; min-width: 120px; }
        .search-wrapper input { font-size: 13px; padding: 8px 34px 8px 10px; min-height: 38px; }
        .filter-modal-footer { flex-direction: row !important; }
        .filter-modal-footer button { width: auto; flex: 1; font-size: 13px; padding: 8px 16px; }
        #userStatsSection .grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .users-dates-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 10px !important;
        }
        .users-dates-grid .border-t {
            border-top: none !important;
            padding-top: 0 !important;
        }
        .users-dates-grid h2 { font-size: 14px !important; }
        .users-dates-grid .text-xs { font-size: 10px !important; }
        input[type="date"] {
            font-size: 12px !important;
            padding: 7px 8px 7px 28px !important;
            min-height: 38px !important;
            background-size: 14px;
            background-position: left 6px center;
        }
        label.block.text-sm { font-size: 11px !important; margin-bottom: 4px !important; }
        .filter-option .total-amount { font-size: 10px; padding: 1px 6px; }
        .stats-cards { grid-template-columns: repeat(2, 1fr); gap: 6px; }
        .stats-cards .stat-card-sm { padding: 8px 10px; min-height: 50px; gap: 8px; }
        .stats-cards .stat-card-sm .icon { width: 30px; height: 30px; font-size: 14px; }
        .stats-cards .stat-card-sm .value { font-size: 16px; }
        .stats-cards .stat-card-sm .label { font-size: 12px; }
        .filter-stats { gap: 4px 8px; }
        .filter-stats .stat-badge { font-size: 10px; padding: 2px 8px; }
        .print-buttons-group { gap: 4px; }
        .print-buttons-group button { font-size: 9px; padding: 4px 8px; min-height: 28px; }
        .print-buttons-group .btn-excel { font-size: 9px; padding: 4px 8px; min-height: 28px; }
        .print-buttons-group .btn-excel svg { width: 12px; height: 12px; }
    }
    
    @media (max-width: 480px) {
        #userStatsSection .grid {
            grid-template-columns: 1fr;
            gap: 6px;
        }
        .stat-card { min-height: 65px; padding: 10px 8px; }
        .stat-card .value { font-size: 14px; }
        .stat-card .icon { width: 32px; height: 32px; font-size: 16px; }
        .users-dates-grid {
            grid-template-columns: 1fr !important;
            gap: 8px !important;
        }
        .users-dates-grid .border-t {
            border-top: 1px solid #e2e8f0 !important;
            padding-top: 10px !important;
        }
        .users-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 6px !important;
        }
        .users-grid label {
            padding: 6px 8px !important;
            min-height: 38px !important;
            gap: 6px !important;
        }
        .users-grid label span {
            font-size: 11px !important;
        }
        .users-grid label input[type="checkbox"] {
            width: 16px !important;
            height: 16px !important;
        }
        .stats-cards { grid-template-columns: 1fr 1fr; gap: 4px; }
        .stats-cards .stat-card-sm { padding: 6px 8px; min-height: 44px; gap: 6px; }
        .stats-cards .stat-card-sm .icon { width: 26px; height: 26px; font-size: 12px; }
        .stats-cards .stat-card-sm .value { font-size: 16px; }
        .stats-cards .stat-card-sm .label { font-size: 12px; }
        .filter-options { grid-template-columns: 1fr; }
        .print-buttons-group { flex-direction: row; width: 100%; }
        .print-buttons-group button { flex: 1; justify-content: center; font-size: 9px; padding: 4px 6px; }
        .print-buttons-group .btn-excel { font-size: 9px; padding: 4px 6px; min-height: 28px; }
        .print-buttons-group .btn-excel svg { width: 12px; height: 12px; }
    }
    
    @media (hover: none) and (pointer: coarse) {
        .tab-btn:active { background: #f1f5f9; }
        .stat-card:active { transform: scale(0.98); }
        .filter-option:active { background: #e0eaf3; }
        button:active { transform: scale(0.97); }
        .stats-cards .stat-card-sm:active { transform: scale(0.97); }
    }
</style>

@section('content')
@php
    $projectDataArray = $projects->map(function($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'transactions_count' => 0,
            'total_amount' => 0
        ];
    })->values()->toArray();
@endphp

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-gray-50 to-blue-50/30">
    <div class="container mx-auto px-3 py-4 max-w-7xl">
        
        {{-- ===== رأس الصفحة ===== --}}
        <div class="relative mb-4">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600/10 to-purple-600/10 rounded-2xl blur-2xl"></div>
            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 transition-all hover:scale-105 active:scale-95 duration-300">
                        <span class="text-2xl">📊</span>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
                            تقرير المالك
                        </h1>
                        <p class="text-xs text-gray-500 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-green-500 pulse-dot"></span>
                            تحليل شامل لبيانات جميع المستخدمين
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 px-3 py-2 bg-white/80 backdrop-blur-sm rounded-xl shadow-sm border border-gray-200/50">
                    <span class="text-xs text-gray-500">🔐 صلاحيات المالك</span>
                    <span class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-xs text-indigo-600">👤</span>
                </div>
            </div>
        </div>

        {{-- ===== اختيار المستخدمين والتاريخ ===== --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100/80 p-4 md:p-5 mb-4">
            <div class="grid users-dates-grid grid-cols-1 lg:grid-cols-2 gap-4">
                
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-lg">👥</span>
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-bold text-gray-800 text-base">المستخدمين</h2>
                            <p class="text-xs text-gray-400">اختر مستخدم واحد أو أكثر</p>
                        </div>
                        <span id="selectedUsersCount" class="mr-auto text-xs bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-full font-bold flex-shrink-0">0</span>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 mb-3">
                        <button onclick="selectAllUsers()" class="touch-btn px-4 py-2 bg-indigo-500 hover:bg-indigo-600 active:bg-indigo-700 text-white rounded-lg text-xs font-medium transition shadow-md active:scale-95 flex items-center gap-1.5">
                            ☑️ الكل
                        </button>
                        <button onclick="clearAllUsers()" class="touch-btn px-4 py-2 bg-gray-100 hover:bg-gray-200 active:bg-gray-300 text-gray-700 rounded-lg text-xs font-medium transition active:scale-95 flex items-center gap-1.5">
                            🔄 إلغاء الكل
                        </button>
                    </div>
                    
                    <div class="grid users-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 max-h-48 overflow-y-auto p-1">
                        @foreach($users as $user)
                        <label class="flex items-center gap-2 p-2.5 rounded-lg hover:bg-indigo-50/60 active:bg-indigo-100 cursor-pointer transition border-2 border-transparent hover:border-indigo-200 min-h-[40px] touch-action-manipulation">
                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" 
                                   class="user-checkbox w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-500 flex-shrink-0"
                                   onchange="updateSelectedCount()">
                            <span class="text-xs text-gray-700 font-medium break-words leading-tight">{{ $user->name_ar }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                
                <div class="border-t lg:border-t-0 lg:border-r border-gray-200 pt-4 lg:pt-0 lg:pr-5">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-100 to-cyan-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-lg">📅</span>
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-bold text-gray-800 text-base">الفترة الزمنية</h2>
                            <p class="text-xs text-gray-400">اختر نطاق التواريخ</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 mb-1.5">📆 من تاريخ</label>
                            <input type="date" id="dateFrom" class="w-full p-2.5 rounded-lg border-2 border-gray-200 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200/50 transition text-xs min-h-[40px]">
                        </div>
                        <div class="min-w-0">
                            <label class="block text-xs font-medium text-gray-600 mb-1.5">📆 إلى تاريخ</label>
                            <input type="date" id="dateTo" class="w-full p-2.5 rounded-lg border-2 border-gray-200 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200/50 transition text-xs min-h-[40px]">
                        </div>
                    </div>
                </div>
            </div>
            
            <button onclick="loadReport()" class="touch-btn w-full mt-4 bg-gradient-to-r from-indigo-500 to-indigo-700 hover:from-indigo-600 hover:to-indigo-800 active:from-indigo-700 active:to-indigo-900 text-white py-3 rounded-xl font-bold shadow-lg shadow-indigo-500/30 transition-all duration-300 flex items-center justify-center gap-2 active:scale-[0.98] group text-sm">
                <svg class="w-5 h-5 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <span>📊 عرض التقرير</span>
            </button>
        </div>

        {{-- ===== إحصائيات المستخدم ===== --}}
        <div id="userStatsSection" class="hidden mb-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="stat-card border-indigo">
                    <div class="flex items-center gap-2.5">
                        <div class="icon icon-indigo">📄</div>
                        <div class="min-w-0 flex-1">
                            <div class="label">عدد الصفحات</div>
                            <div class="value text-indigo" id="userTotalNotes">0</div>
                        </div>
                    </div>
                </div>
                <div class="stat-card border-blue">
                    <div class="flex items-center gap-2.5">
                        <div class="icon icon-blue">💰</div>
                        <div class="min-w-0 flex-1">
                            <div class="label">المبلغ الأصلي</div>
                            <div class="value text-blue" id="userTotalOriginal">0</div>
                        </div>
                    </div>
                </div>
                <div class="stat-card border-emerald">
                    <div class="flex items-center gap-2.5">
                        <div class="icon icon-emerald">💸</div>
                        <div class="min-w-0 flex-1">
                            <div class="label">إجمالي المصروفات</div>
                            <div class="value text-emerald" id="userTotalExpenses">0</div>
                        </div>
                    </div>
                </div>
                <div class="stat-card border-purple">
                    <div class="flex items-center gap-2.5">
                        <div class="icon icon-purple">⏳</div>
                        <div class="min-w-0 flex-1">
                            <div class="label">المتبقي</div>
                            <div class="value text-purple" id="userTotalRemaining">0</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div id="currencyStatsSection" class="hidden mt-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div id="euroStatCard" class="stat-card border-amber" style="display:none;">
                        <div class="flex items-center gap-2.5">
                            <div class="icon" style="background:#fef3c7;color:#d97706;">💶</div>
                            <div class="min-w-0 flex-1">
                                <div class="label">إجمالي اليورو (من الملاحظات)</div>
                                <div class="value" style="color:#d97706;" id="userTotalEuro">0</div>
                            </div>
                        </div>
                    </div>
                    <div id="dollarStatCard" class="stat-card border-green" style="display:none;">
                        <div class="flex items-center gap-2.5">
                            <div class="icon" style="background:#d1fae5;color:#059669;">💵</div>
                            <div class="min-w-0 flex-1">
                                <div class="label">إجمالي الدولار (من الملاحظات)</div>
                                <div class="value" style="color:#059669;" id="userTotalDollar">0</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== التبويبات ===== --}}
        <div id="tabsSection" class="hidden mb-4">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100/80 overflow-hidden">
                <div class="flex border-b border-gray-200 overflow-x-auto bg-gray-50/60">
                    <button onclick="switchTab('all')" id="tabAll" class="tab-btn active touch-btn flex-shrink-0">📊 كل البنود</button>
                    <button onclick="switchTab('projects')" id="tabProjects" class="tab-btn touch-btn flex-shrink-0">🏗️ المشاريع</button>
                    <button onclick="switchTab('personal')" id="tabPersonal" class="tab-btn touch-btn flex-shrink-0">👤 المصروفات الشخصية</button>
                    <button onclick="switchTab('uncategorized')" id="tabUncategorized" class="tab-btn touch-btn flex-shrink-0">⚠️ غير مصنف</button>
                </div>
                
                <div>
                    <div id="panelAll" class="tab-panel active">
                        <div class="text-xs text-gray-400 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-500 pulse-dot"></span>
                            عرض جميع البنود مع اسم المستخدم
                        </div>
                    </div>
                    
                    <div id="panelProjects" class="tab-panel">
                        <div class="mb-1">
                            <label class="block text-xs font-medium text-gray-700 mb-2">📁 اختر المشاريع</label>
                            <div class="filter-tags" id="projectFilterTags" onclick="openProjectModal()">
                                <span class="placeholder" id="projectPlaceholder">📁 اختر المشاريع...</span>
                                <div id="projectTagsContainer" style="display:flex;flex-wrap:wrap;gap:5px;"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div id="panelPersonal" class="tab-panel">
                        <div class="mb-1">
                            <label class="block text-xs font-medium text-gray-700 mb-2">🏷️ اختر أنواع المصروفات</label>
                            <div class="filter-tags" id="expenseFilterTags" onclick="openExpenseModal()">
                                <span class="placeholder" id="expensePlaceholder">🏷️ اختر أنواع المصروفات...</span>
                                <div id="expenseTagsContainer" style="display:flex;flex-wrap:wrap;gap:5px;"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div id="panelUncategorized" class="tab-panel">
                        <div class="text-xs text-amber-600 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500 pulse-dot"></span>
                            عرض البنود التي ليس لها مشروع ولا مصروف
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="text-xs text-gray-500">📊 عدد البنود غير المصنفة:</span>
                            <span id="uncategorizedCount" class="text-sm font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">0</span>
                            <span class="text-xs text-gray-500">💰 إجمالي المبلغ:</span>
                            <span id="uncategorizedTotal" class="text-sm font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== قائمة المعاملات ===== --}}
        <div id="transactionsSection" class="hidden">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100/80 overflow-hidden">
                <div class="px-3 md:px-5 py-3 border-b border-gray-100 bg-gradient-to-r from-indigo-50/50 to-transparent">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                <span class="text-lg">📋</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-800 text-base">قائمة البنود</h2>
                                <p class="text-xs text-gray-400">مرتبة حسب الأحدث أولاً</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-2 flex-wrap">
                            <div class="search-wrapper flex-1 sm:flex-none">
                                <input type="text" id="global-search-admin" 
                                       placeholder="🔍 بحث... (افصل بـ | للبحث المتعدد)" 
                                       oninput="handleSearch(this.value)">
                                <span class="search-icon">🔍</span>
                                <span class="search-clear" id="searchClear" onclick="clearSearch()">✕</span>
                            </div>
                            
                            <div class="print-buttons-group">
                                <button onclick="exportExcel()" class="btn-excel" title="تحميل Excel">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                                        <path d="M2.9 21.5L1.5 19.1L7.4 12L1.5 4.9L2.9 2.5L12 12L2.9 21.5ZM21 19H11V16H21V19ZM21 13H11V10H21V13ZM21 7H11V4H21V7Z"/>
                                    </svg>
                                    Excel
                                </button>
                                <button onclick="printDetailed()" class="btn-detailed">🖨️ تفصيلي</button>
                                <button onclick="printSummary()" class="btn-summary">📊 إجمالي</button>
                            </div>
                        </div>
                    </div>
                    
                    <div id="searchTermsIndicator" class="hidden flex flex-wrap items-center gap-1.5 mt-2 p-2 bg-indigo-50 rounded-lg border border-indigo-100 w-full" style="font-size:11px;"></div>
                    
                    <div class="stats-cards mt-3">
                        <div class="stat-card-sm border-emerald">
                            <div class="icon icon-emerald">💰</div>
                            <div>
                                <div class="label">إجمالي المبلغ</div>
                                <div class="value text-emerald-600" id="filteredTotal">0</div>
                            </div>
                        </div>
                        <div class="stat-card-sm border-indigo">
                            <div class="icon icon-indigo">📋</div>
                            <div>
                                <div class="label">عدد البنود</div>
                                <div class="value text-indigo-600" id="itemsCount">0</div>
                            </div>
                        </div>
                        <div class="stat-card-sm border-purple" id="filterTypeStat" style="display:none;">
                            <div class="icon icon-purple">🏷️</div>
                            <div>
                                <div class="label">نوع الفلتر</div>
                                <div class="value text-purple-600" id="filterTypeLabel" style="font-size:13px;">-</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="transactionsList" class="divide-y divide-gray-100 max-h-[60vh] overflow-y-auto">
                    <div class="text-center py-12 text-gray-400">
                        <div class="text-6xl mb-3 opacity-30">📭</div>
                        <p class="text-base font-medium">لا توجد بيانات</p>
                        <p class="text-xs mt-1">اختر المستخدمين ثم اضغط عرض التقرير</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="loadingIndicator" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[300]">
            <div class="bg-white rounded-2xl p-6 flex items-center gap-3 shadow-2xl">
                <div class="w-10 h-10 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-gray-700 font-medium text-base">جاري تحميل البيانات...</span>
            </div>
        </div>
    </div>
</div>

{{-- ===== مودال الفلاتر (المشاريع) ===== --}}
<div id="projectModal" class="filter-modal">
    <div class="filter-modal-content">
        <div class="filter-modal-header">
            <h3>📁 اختيار المشاريع</h3>
            <div class="flex items-center gap-2">
                <button onclick="printProjectModal()" class="touch-btn bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition shadow-md active:scale-95 flex items-center gap-1">
                    🖨️ طباعة
                </button>
                <span class="close" onclick="closeProjectModal()">✕</span>
            </div>
        </div>
        <div class="filter-modal-body">
            <input type="text" class="search-box" id="projectSearch" placeholder="🔍 بحث عن مشروع..." oninput="filterProjectOptions()">
            
            <div class="filter-stats" id="projectFilterStats">
                <span class="stat-badge">📊 عدد المشاريع: <span class="num" id="projectTotalCount">0</span></span>
                <span class="stat-badge">📋 إجمالي البنود: <span class="num" id="projectTotalTransactions">0</span></span>
                <span class="stat-badge">💰 إجمالي المبلغ: <span class="amt" id="projectTotalAmount">0</span></span>
            </div>
            
            <div class="filter-options" id="projectOptions">
                @foreach($projectDataArray as $project)
                <label class="filter-option" data-name="{{ $project['name'] }}" data-id="{{ $project['id'] }}">
                    <input type="checkbox" value="{{ $project['id'] }}" data-name="{{ $project['name'] }}">
                    {{ $project['name'] }}
                    <span class="count">📋 0</span>
                    <span class="total-amount">💰 0</span>
                </label>
                @endforeach
            </div>
        </div>
        <div class="filter-modal-footer">
            <button class="btn-clear" onclick="clearProjectSelection()">🗑️ إلغاء الكل</button>
            <button class="btn-apply" onclick="applyProjectSelection()">✅ تطبيق</button>
        </div>
    </div>
</div>

{{-- ===== مودال الفلاتر (المصروفات) ===== --}}
<div id="expenseModal" class="filter-modal">
    <div class="filter-modal-content">
        <div class="filter-modal-header">
            <h3>🏷️ اختيار أنواع المصروفات</h3>
            <div class="flex items-center gap-2">
                <button onclick="printExpenseModal()" class="touch-btn bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition shadow-md active:scale-95 flex items-center gap-1">
                    🖨️ طباعة
                </button>
                <span class="close" onclick="closeExpenseModal()">✕</span>
            </div>
        </div>
        <div class="filter-modal-body">
            <input type="text" class="search-box" id="expenseSearch" placeholder="🔍 بحث عن نوع مصروف..." oninput="filterExpenseOptions()">
            
            <div class="filter-stats" id="expenseFilterStats">
                <span class="stat-badge">📊 عدد الأنواع: <span class="num">{{ $expenseTypes->count() }}</span></span>
                <span class="stat-badge">📋 إجمالي البنود: <span class="num" id="expenseTotalTransactions">0</span></span>
                <span class="stat-badge">💰 إجمالي المبلغ: <span class="amt" id="expenseTotalAmount">0</span></span>
            </div>
            
            <div class="filter-options" id="expenseOptions">
                @foreach($expenseTypes as $type)
                <label class="filter-option" data-name="{{ $type->name }}" data-id="{{ $type->id }}">
                    <input type="checkbox" value="{{ $type->id }}" data-name="{{ $type->name }}">
                    <span style="color: {{ $type->color }}">{{ $type->icon }}</span>
                    {{ $type->name }}
                    <span class="count" id="expenseCount_{{ $type->id }}">📋 0</span>
                    <span class="total-amount" id="expenseAmount_{{ $type->id }}">💰 0</span>
                </label>
                @endforeach
            </div>
        </div>
        <div class="filter-modal-footer">
            <button class="btn-clear" onclick="clearExpenseSelection()">🗑️ إلغاء الكل</button>
            <button class="btn-apply" onclick="applyExpenseSelection()">✅ تطبيق</button>
        </div>
    </div>
</div>

{{-- ===== مودال الصور ===== --}}
<div id="imageModal" class="fixed inset-0 bg-black/90 backdrop-blur-2xl flex items-center justify-center z-[400] hidden p-4">
    <div class="relative max-w-[95vw] max-h-[95vh]">
        <div class="relative bg-white/10 backdrop-blur-xl rounded-2xl p-2 shadow-2xl border border-white/20">
            <img id="modalImage" src="" alt="الصورة" class="max-w-[90vw] max-h-[80vh] object-contain rounded-xl shadow-2xl">
            <button onclick="closeImageModal()" class="absolute top-2 right-2 bg-black/60 hover:bg-red-500/80 active:bg-red-600 text-white w-10 h-10 rounded-full transition-all duration-300 text-xl active:scale-95 flex items-center justify-center">✕</button>
        </div>
    </div>
</div>

<!-- ===== مكتبة SheetJS لتصدير Excel ===== -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>

<script>
// ============================================
// بيانات المشاريع من الـ Blade
// ============================================
const projectData = @json($projectDataArray);
const expenseTypesData = @json($expenseTypes);

// ============================================
// المتغيرات العامة
// ============================================
let currentTransactions = [];
let currentTab = 'all';
let adminSearchTimeout = null;
let currentAllData = null;
let selectedProjects = [];
let selectedExpenses = [];
let selectedUsersNames = [];
let selectedUserIds = [];
var COMPANY_NAME = "منظومة إنجاز الماليــة";

// ============================================
// ✅ دالة مساعدة: أسماء المستخدمين الفعليين من البنود المفلترة
// ============================================
function getFilteredUserNames() {
    var names = [];
    var seen = {};
    currentTransactions.forEach(function(t) {
        if (t.user_name && !seen[t.user_id]) {
            seen[t.user_id] = true;
            names.push(t.user_name);
        }
    });
    return names;
}

// ============================================
// ✅ دالة محسّنة: تحليل الأعمدة لإخفاء المكرر
// - تخفي العمود إذا كانت كل القيم متطابقة (حتى لو "بدون")
// - لا تخفيه إذا كان هناك تنوع (حتى لو كان بعضها "بدون")
// ============================================
function analyzeFilteredColumns(transactions) {
    var uniqueProjects = {};
    var uniqueExpenses = {};
    var uniqueUsers = {};
    var projectNames = {};
    var expenseNames = {};
    var userNames = {};
    
    transactions.forEach(function(t) {
        var pKey = (t.project_id && t.project_name) ? String(t.project_id) : '__none__';
        if (!uniqueProjects[pKey]) {
            uniqueProjects[pKey] = 0;
            projectNames[pKey] = t.project_name || '';
        }
        uniqueProjects[pKey]++;
        
        var eKey = (t.expense_type_id && t.expense_type) ? String(t.expense_type_id) : '__none__';
        if (!uniqueExpenses[eKey]) {
            uniqueExpenses[eKey] = 0;
            expenseNames[eKey] = t.expense_type || '';
        }
        uniqueExpenses[eKey]++;
        
        var uKey = t.user_id ? String(t.user_id) : '__none__';
        if (!uniqueUsers[uKey]) {
            uniqueUsers[uKey] = 0;
            userNames[uKey] = t.user_name || '';
        }
        uniqueUsers[uKey]++;
    });
    
    var projectKeys = Object.keys(uniqueProjects);
    var expenseKeys = Object.keys(uniqueExpenses);
    var userKeys = Object.keys(uniqueUsers);
    
    // ✅ إخفاء العمود إذا كانت كل القيم متطابقة (قيمة واحدة فريدة)
    var hideProjectColumn = projectKeys.length === 1;
    var hideExpenseColumn = expenseKeys.length === 1;
    var hideUserColumn = userKeys.length === 1;
    
    // اسم المشروع/المصروف الوحيد (فقط لو مش "بدون")
    var singleProjectName = null;
    if (projectKeys.length === 1 && projectKeys[0] !== '__none__') {
        singleProjectName = projectNames[projectKeys[0]];
    }
    var singleExpenseName = null;
    if (expenseKeys.length === 1 && expenseKeys[0] !== '__none__') {
        singleExpenseName = expenseNames[expenseKeys[0]];
    }
    var singleUserName = null;
    if (userKeys.length === 1 && userKeys[0] !== '__none__') {
        singleUserName = userNames[userKeys[0]];
    }
    
    return {
        projectCount: projectKeys.length,
        expenseCount: expenseKeys.length,
        userCount: userKeys.length,
        hideProjectColumn: hideProjectColumn,
        hideExpenseColumn: hideExpenseColumn,
        hideUserColumn: hideUserColumn,
        singleProjectName: singleProjectName,
        singleExpenseName: singleExpenseName,
        singleUserName: singleUserName
    };
}

// ============================================
// استخراج العملات من الملاحظات
// ============================================
function extractCurrenciesFromNotes(notes) {
    if (!notes) return { euro: 0, dollar: 0, hasEuro: false, hasDollar: false };
    
    var euro = 0;
    var dollar = 0;
    var hasEuro = false;
    var hasDollar = false;
    
    var euroPatterns = [
        /(?:مبلغ|المبلغ)\s*[\(\（]?\s*([\d,]+(?:\.\d+)?)\s*[\)\）]?\s*(?:يورو|يورو|EURO|Euro|eur)/gi,
        /(?:بال?يورو|يورو)\s*[\(\（]?\s*([\d,]+(?:\.\d+)?)\s*[\)\）]?/gi,
        /([\d,]+(?:\.\d+)?)\s*(?:يورو|EURO|Euro|eur)/gi
    ];
    
    var dollarPatterns = [
        /(?:مبلغ|المبلغ)\s*[\(\（]?\s*([\d,]+(?:\.\d+)?)\s*[\)\）]?\s*(?:دولار|DOLLAR|Dollar|usd)/gi,
        /(?:بال?دولار|دولار)\s*[\(\（]?\s*([\d,]+(?:\.\d+)?)\s*[\)\）]?/gi,
        /([\d,]+(?:\.\d+)?)\s*(?:دولار|DOLLAR|Dollar|usd)/gi
    ];
    
    euroPatterns.forEach(function(pattern) {
        var match;
        while ((match = pattern.exec(notes)) !== null) {
            var amount = parseFloat(match[1].replace(/,/g, ''));
            if (!isNaN(amount) && amount > 0) {
                euro += amount;
                hasEuro = true;
            }
        }
    });
    
    dollarPatterns.forEach(function(pattern) {
        var match;
        while ((match = pattern.exec(notes)) !== null) {
            var amount = parseFloat(match[1].replace(/,/g, ''));
            if (!isNaN(amount) && amount > 0) {
                dollar += amount;
                hasDollar = true;
            }
        }
    });
    
    return { euro: euro, dollar: dollar, hasEuro: hasEuro, hasDollar: hasDollar };
}

// ============================================
// تقسيم البحث المتعدد
// ============================================
function parseSearchTerms(query) {
    if (!query) return [];
    return query.split(/\s*[|+،,]\s*/)
        .map(function(term) { return term.trim(); })
        .filter(function(term) { return term.length >= 2; });
}

// ============================================
// فحص مطابقة البند لمصطلح واحد
// ============================================
function numberAppearsWhole(text, numberText) {
    if (!text || !numberText) return false;
    var normalized = String(text).replace(/,/g, '');
    var escaped = numberText.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    return new RegExp('(^|[^0-9])' + escaped + '([^0-9]|$)').test(normalized);
}

function matchesSearchTerm(t, term) {
    var q = term.toLowerCase().trim();
    var cleanQuery = q.replace(/,/g, '').replace(/\s/g, '');
    var numericQuery = parseFloat(cleanQuery);
    var isNumeric = !isNaN(numericQuery) && /^[\d.]+$/.test(cleanQuery);

    if (isNumeric) {
        var amountStr = String(t.amount || '').replace(/,/g, '');
        var tAmount = parseFloat(amountStr);
        if (!isNaN(tAmount) && Math.abs(tAmount - numericQuery) < 0.001) return true;

        return [t.description, t.account_owner, t.notes, t.user_name, t.project_name, t.expense_type, t.note_title]
            .some(function(field) { return numberAppearsWhole(field, cleanQuery); });
    }

    return (t.description && t.description.toLowerCase().includes(q)) ||
        (t.account_owner && t.account_owner.toLowerCase().includes(q)) ||
        (t.notes && t.notes.toLowerCase().includes(q)) ||
        (t.user_name && t.user_name.toLowerCase().includes(q)) ||
        (t.project_name && t.project_name.toLowerCase().includes(q)) ||
        (t.expense_type && t.expense_type.toLowerCase().includes(q)) ||
        (t.note_title && t.note_title.toLowerCase().includes(q));
}

// ============================================
// مؤشر مصطلحات البحث
// ============================================
function updateSearchTermsIndicator(terms) {
    var indicator = document.getElementById('searchTermsIndicator');
    if (!indicator) return;
    
    if (!terms || terms.length === 0) {
        indicator.classList.add('hidden');
        indicator.innerHTML = '';
        return;
    }
    
    indicator.classList.remove('hidden');
    var html = '<span class="text-indigo-600 font-bold">🔍 مصطلحات البحث (' + terms.length + '):</span>';
    terms.forEach(function(term) {
        html += '<span class="bg-white text-indigo-700 px-2 py-0.5 rounded-full border border-indigo-200 font-medium">' + escapeHtml(term) + '</span>';
    });
    html += '<span class="text-gray-500 text-xs mr-auto">💡 النتائج تطابق أي مصطلح (OR)</span>';
    indicator.innerHTML = html;
}

// ============================================
// دوال المستخدمين
// ============================================
function updateSelectedCount() {
    var count = document.querySelectorAll('.user-checkbox:checked').length;
    document.getElementById('selectedUsersCount').textContent = count;
    
    selectedUsersNames = [];
    selectedUserIds = [];
    document.querySelectorAll('.user-checkbox:checked').forEach(function(cb) {
        selectedUserIds.push(cb.value);
        var label = cb.closest('label');
        var name = label ? label.querySelector('span')?.textContent.trim() : '';
        if (name) selectedUsersNames.push(name);
    });
}

function selectAllUsers() {
    document.querySelectorAll('.user-checkbox').forEach(function(cb) { cb.checked = true; });
    updateSelectedCount();
}

function clearAllUsers() {
    document.querySelectorAll('.user-checkbox').forEach(function(cb) { cb.checked = false; });
    updateSelectedCount();
}

// ============================================
// دوال البحث
// ============================================
function handleSearch(value) {
    var clearBtn = document.getElementById('searchClear');
    if (value.length > 0) {
        clearBtn.classList.add('visible');
    } else {
        clearBtn.classList.remove('visible');
        updateSearchTermsIndicator([]);
    }
    
    clearTimeout(adminSearchTimeout);
    var q = value.trim();
    if (q.length < 1) {
        updateSearchTermsIndicator([]);
        if (currentAllData) applyFilters();
        return;
    }
    
    adminSearchTimeout = setTimeout(function() {
        if (document.querySelectorAll('.user-checkbox:checked').length > 0) {
            if (currentAllData) {
                applyFilters();
            } else {
                loadReport();
            }
        }
    }, 400);
}

function clearSearch() {
    document.getElementById('global-search-admin').value = '';
    document.getElementById('searchClear').classList.remove('visible');
    updateSearchTermsIndicator([]);
    
    if (document.querySelectorAll('.user-checkbox:checked').length > 0) {
        if (currentAllData) {
            applyFilters();
        } else {
            loadReport();
        }
    }
}

// ============================================
// دوال مودال المشاريع
// ============================================
function openProjectModal() {
    document.getElementById('projectModal').classList.add('active');
    document.querySelectorAll('#projectOptions input[type="checkbox"]').forEach(function(cb) {
        cb.checked = selectedProjects.includes(cb.value);
    });
    updateProjectStats();
}

function closeProjectModal() {
    document.getElementById('projectModal').classList.remove('active');
}

function filterProjectOptions() {
    var search = document.getElementById('projectSearch').value.toLowerCase();
    document.querySelectorAll('#projectOptions .filter-option').forEach(function(opt) {
        var name = opt.getAttribute('data-name') || opt.textContent;
        opt.style.display = name.toLowerCase().includes(search) ? 'flex' : 'none';
    });
}

function clearProjectSelection() {
    document.querySelectorAll('#projectOptions input[type="checkbox"]').forEach(function(cb) { cb.checked = false; });
}

function applyProjectSelection() {
    selectedProjects = [];
    document.querySelectorAll('#projectOptions input[type="checkbox"]:checked').forEach(function(cb) {
        selectedProjects.push(cb.value);
    });
    updateProjectTags();
    closeProjectModal();
    if (document.querySelectorAll('.user-checkbox:checked').length > 0) {
        applyFilters();
    }
}

function updateProjectTags() {
    var container = document.getElementById('projectTagsContainer');
    var placeholder = document.getElementById('projectPlaceholder');
    container.innerHTML = '';
    if (selectedProjects.length === 0) {
        placeholder.style.display = 'inline';
        return;
    }
    placeholder.style.display = 'none';
    
    var allProjects = projectData.map(function(p) { return String(p.id); });
    var isAllSelected = selectedProjects.length === allProjects.length;
    
    if (isAllSelected) {
        var tag = document.createElement('span');
        tag.className = 'filter-tag project';
        tag.innerHTML = '📁 كل المشاريع';
        container.appendChild(tag);
    } else {
        selectedProjects.forEach(function(id) {
            var opt = document.querySelector('#projectOptions input[value="' + id + '"]');
            var name = opt ? opt.closest('.filter-option').getAttribute('data-name') || opt.closest('.filter-option').textContent.trim() : id;
            var tag = document.createElement('span');
            tag.className = 'filter-tag project';
            tag.innerHTML = '📁 ' + name + ' <span class="remove" onclick="event.stopPropagation(); removeProject(\'' + id + '\')">✕</span>';
            container.appendChild(tag);
        });
    }
}

function removeProject(id) {
    selectedProjects = selectedProjects.filter(function(p) { return p !== id; });
    updateProjectTags();
    if (document.querySelectorAll('.user-checkbox:checked').length > 0) {
        applyFilters();
    }
}

function normalizeOptionName(value) {
    return String(value || '').replace(/\s+/g, ' ').trim();
}

function findProjectOption(projectName) {
    var wanted = normalizeOptionName(projectName);
    var found = null;
    document.querySelectorAll('#projectOptions input[data-name]').forEach(function(input) {
        if (!found && normalizeOptionName(input.getAttribute('data-name')) === wanted) {
            found = input;
        }
    });
    return found;
}

function updateProjectStats() {
    if (!currentAllData) return;
    
    var totalCount = document.querySelectorAll('#projectOptions .filter-option').length;
    document.getElementById('projectTotalCount').textContent = totalCount;
    
    var totalTransactions = 0;
    var totalAmount = 0;
    
    if (currentAllData.total_by_project_full) {
        currentAllData.total_by_project_full.forEach(function(p) {
            totalTransactions += p.count || 0;
            totalAmount += parseFloat(p.total) || 0;
            
            var opt = findProjectOption(p.project_name);
            if (opt) {
                var label = opt.closest('.filter-option');
                var countEl = label.querySelector('.count');
                var amtEl = label.querySelector('.total-amount');
                if (countEl) countEl.textContent = '📋 ' + (p.count || 0);
                if (amtEl) amtEl.textContent = '💰 ' + (parseFloat(p.total) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        });
    }
    
    document.getElementById('projectTotalTransactions').textContent = totalTransactions;
    document.getElementById('projectTotalAmount').textContent = totalAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// ============================================
// دوال مودال المصروفات
// ============================================
function openExpenseModal() {
    document.getElementById('expenseModal').classList.add('active');
    document.querySelectorAll('#expenseOptions input[type="checkbox"]').forEach(function(cb) {
        cb.checked = selectedExpenses.includes(cb.value);
    });
    updateExpenseStatsFromData();
}

function closeExpenseModal() {
    document.getElementById('expenseModal').classList.remove('active');
}

function filterExpenseOptions() {
    var search = document.getElementById('expenseSearch').value.toLowerCase();
    document.querySelectorAll('#expenseOptions .filter-option').forEach(function(opt) {
        var name = opt.getAttribute('data-name') || opt.textContent;
        opt.style.display = name.toLowerCase().includes(search) ? 'flex' : 'none';
    });
}

function clearExpenseSelection() {
    document.querySelectorAll('#expenseOptions input[type="checkbox"]').forEach(function(cb) { cb.checked = false; });
}

function applyExpenseSelection() {
    selectedExpenses = [];
    document.querySelectorAll('#expenseOptions input[type="checkbox"]:checked').forEach(function(cb) {
        selectedExpenses.push(cb.value);
    });
    updateExpenseTags();
    closeExpenseModal();
    if (document.querySelectorAll('.user-checkbox:checked').length > 0) {
        applyFilters();
    }
}

function updateExpenseTags() {
    var container = document.getElementById('expenseTagsContainer');
    var placeholder = document.getElementById('expensePlaceholder');
    container.innerHTML = '';
    if (selectedExpenses.length === 0) {
        placeholder.style.display = 'inline';
        return;
    }
    placeholder.style.display = 'none';
    
    var allExpenses = [];
    document.querySelectorAll('#expenseOptions input[type="checkbox"]').forEach(function(cb) {
        allExpenses.push(cb.value);
    });
    var isAllSelected = selectedExpenses.length === allExpenses.length;
    
    if (isAllSelected) {
        var tag = document.createElement('span');
        tag.className = 'filter-tag expense';
        tag.innerHTML = '🏷️ كل المصروفات';
        container.appendChild(tag);
    } else {
        selectedExpenses.forEach(function(value) {
            var opt = document.querySelector('#expenseOptions input[value="' + value + '"]');
            var name = opt ? opt.closest('.filter-option').getAttribute('data-name') || opt.closest('.filter-option').textContent.trim() : value;
            var tag = document.createElement('span');
            tag.className = 'filter-tag expense';
            tag.innerHTML = '🏷️ ' + name + ' <span class="remove" onclick="event.stopPropagation(); removeExpense(\'' + value + '\')">✕</span>';
            container.appendChild(tag);
        });
    }
}

function removeExpense(value) {
    selectedExpenses = selectedExpenses.filter(function(e) { return e !== value; });
    updateExpenseTags();
    if (document.querySelectorAll('.user-checkbox:checked').length > 0) {
        applyFilters();
    }
}

function updateExpenseStatsFromData() {
    if (!currentAllData) return;
    
    var totalTrans = 0;
    var totalAmt = 0;
    
    if (currentAllData.total_by_expense_type_full) {
        currentAllData.total_by_expense_type_full.forEach(function(e) {
            totalTrans += e.count || 0;
            totalAmt += parseFloat(e.total) || 0;
            
            var countEl = document.getElementById('expenseCount_' + e.expense_type_id);
            var amtEl = document.getElementById('expenseAmount_' + e.expense_type_id);
            if (countEl) countEl.textContent = '📋 ' + (e.count || 0);
            if (amtEl) amtEl.textContent = '💰 ' + (parseFloat(e.total) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });
    }
    
    document.getElementById('expenseTotalTransactions').textContent = totalTrans;
    document.getElementById('expenseTotalAmount').textContent = totalAmt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// ============================================
// تحديث إحصائيات المودال
// ============================================
function updateModalStats(data) {
    if (data.total_by_project_full) {
        var totalTrans = 0;
        var totalAmt = 0;
        data.total_by_project_full.forEach(function(p) {
            totalTrans += p.count || 0;
            totalAmt += parseFloat(p.total) || 0;
            
            var opt = findProjectOption(p.project_name);
            if (opt) {
                var label = opt.closest('.filter-option');
                var countEl = label.querySelector('.count');
                var amtEl = label.querySelector('.total-amount');
                if (countEl) countEl.textContent = '📋 ' + (p.count || 0);
                if (amtEl) amtEl.textContent = '💰 ' + (parseFloat(p.total) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        });
        document.getElementById('projectTotalTransactions').textContent = totalTrans;
        document.getElementById('projectTotalAmount').textContent = totalAmt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('projectTotalCount').textContent = data.total_by_project_full.length || 0;
    }
    
    if (data.total_by_expense_type_full) {
        var totalTrans = 0;
        var totalAmt = 0;
        data.total_by_expense_type_full.forEach(function(e) {
            totalTrans += e.count || 0;
            totalAmt += parseFloat(e.total) || 0;
            
            var countEl = document.getElementById('expenseCount_' + e.expense_type_id);
            var amtEl = document.getElementById('expenseAmount_' + e.expense_type_id);
            if (countEl) countEl.textContent = '📋 ' + (e.count || 0);
            if (amtEl) amtEl.textContent = '💰 ' + (parseFloat(e.total) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });
        document.getElementById('expenseTotalTransactions').textContent = totalTrans;
        document.getElementById('expenseTotalAmount').textContent = totalAmt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
}

// ============================================
// تطبيق الفلاتر
// ============================================
function applyFilters() {
    if (!currentAllData) return;
    
    var query = document.getElementById('global-search-admin')?.value || '';
    var filtered = currentAllData.transactions.slice();
    
    if (currentTab === 'projects' && selectedProjects.length > 0) {
        filtered = filtered.filter(function(t) { 
            return t.project_id && selectedProjects.includes(String(t.project_id)); 
        });
    }
    
    if (currentTab === 'personal' && selectedExpenses.length > 0) {
        filtered = filtered.filter(function(t) { 
            return t.expense_type_id && selectedExpenses.includes(String(t.expense_type_id)); 
        });
    }
    
    if (currentTab === 'uncategorized') {
        filtered = filtered.filter(function(t) {
            var hasProject = t.project_id && t.project_name;
            var hasExpense = t.expense_type_id && t.expense_type;
            return !hasProject && !hasExpense;
        });
        
        var uncatTotal = filtered.reduce(function(sum, t) { 
            return sum + parseFloat(t.amount.replace(/,/g, '')); 
        }, 0);
        document.getElementById('uncategorizedCount').textContent = filtered.length;
        document.getElementById('uncategorizedTotal').textContent = uncatTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    
    var searchTerms = [];
    if (query && query.length >= 1) {
        searchTerms = parseSearchTerms(query);
        if (searchTerms.length > 0) {
            filtered = filtered.filter(function(t) {
                return searchTerms.some(function(term) {
                    return matchesSearchTerm(t, term);
                });
            });
        }
    }
    updateSearchTermsIndicator(searchTerms);
    
    var totalEuro = 0;
    var totalDollar = 0;
    var hasAnyEuro = false;
    var hasAnyDollar = false;
    
    filtered.forEach(function(t) {
        var currencies = extractCurrenciesFromNotes(t.notes);
        if (currencies.hasEuro) {
            totalEuro += currencies.euro;
            hasAnyEuro = true;
        }
        if (currencies.hasDollar) {
            totalDollar += currencies.dollar;
            hasAnyDollar = true;
        }
    });
    
    var currencySection = document.getElementById('currencyStatsSection');
    var euroCard = document.getElementById('euroStatCard');
    var dollarCard = document.getElementById('dollarStatCard');
    
    if (currencySection) {
        if (hasAnyEuro || hasAnyDollar) {
            currencySection.classList.remove('hidden');
        } else {
            currencySection.classList.add('hidden');
        }
    }
    
    if (euroCard) {
        if (hasAnyEuro) {
            euroCard.style.display = 'block';
            document.getElementById('userTotalEuro').textContent = totalEuro.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } else {
            euroCard.style.display = 'none';
        }
    }
    
    if (dollarCard) {
        if (hasAnyDollar) {
            dollarCard.style.display = 'block';
            document.getElementById('userTotalDollar').textContent = totalDollar.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } else {
            dollarCard.style.display = 'none';
        }
    }
    
    currentTransactions = filtered;
    
    var total = filtered.reduce(function(sum, t) { 
        return sum + parseFloat(t.amount.replace(/,/g, '')); 
    }, 0);
    
    document.getElementById('filteredTotal').textContent = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('itemsCount').textContent = filtered.length;
    
    renderTransactions(currentTab);
}

// ============================================
// تحميل التقرير
// ============================================
function loadReport() {
    var selectedUsers = [];
    document.querySelectorAll('.user-checkbox:checked').forEach(function(cb) {
        selectedUsers.push(cb.value);
    });
    
    if (selectedUsers.length === 0) {
        showMessage('⚠️ الرجاء اختيار مستخدم واحد على الأقل', 'warning');
        return;
    }
    
    updateSelectedCount();
    
    var dateFrom = document.getElementById('dateFrom')?.value || '';
    var dateTo = document.getElementById('dateTo')?.value || '';
    
    var params = new URLSearchParams();
    selectedUsers.forEach(function(id) {
        params.append('user_ids[]', id);
    });
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    
    var url = "{{ route('admin.users-data') }}?" + params.toString();
    
    document.getElementById('loadingIndicator').classList.remove('hidden');
    
    fetch(url, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Accept': 'application/json'
        }
    })
    .then(function(response) {
        if (!response.ok) throw new Error('HTTP error! status: ' + response.status);
        return response.json();
    })
    .then(function(data) {
        currentAllData = data;
        
        document.getElementById('userStatsSection')?.classList.remove('hidden');
        document.getElementById('tabsSection')?.classList.remove('hidden');
        document.getElementById('transactionsSection')?.classList.remove('hidden');
        
        document.getElementById('userTotalNotes').textContent = data.notes_count || 0;
        document.getElementById('userTotalOriginal').textContent = data.total_original || '0';
        document.getElementById('userTotalExpenses').textContent = data.total_amount_all || '0';
        document.getElementById('userTotalRemaining').textContent = data.user_remaining || '0';
        
        updateModalStats(data);
        updateProjectStats();
        updateExpenseStatsFromData();
        
        applyFilters();
        
        document.getElementById('loadingIndicator').classList.add('hidden');
    })
    .catch(function(error) {
        console.error('Error:', error);
        showMessage('حدث خطأ في جلب البيانات: ' + error.message, 'error');
        document.getElementById('loadingIndicator').classList.add('hidden');
    });
}

// ============================================
// عرض المعاملات
// ============================================
function renderTransactions(tab) {
    var list = document.getElementById('transactionsList');
    var filtered = currentTransactions.slice();
    
    if (filtered.length === 0) {
        var message = 'لا توجد بنود';
        if (tab === 'uncategorized') message = '🎉 لا توجد بنود غير مصنفة';
        list.innerHTML = '<div class="text-center py-12 text-gray-400"><div class="text-6xl mb-3 opacity-30">📭</div><p class="text-base font-medium">' + message + '</p></div>';
        return;
    }
    
    var html = '';
    filtered.forEach(function(t) {
        var userColors = ['blue', 'green', 'purple', 'orange', 'pink', 'indigo', 'teal', 'rose'];
        var userColor = userColors[t.user_id % 8] || 'gray';
        var amountColor = 'text-indigo-600';
        if (t.project_name) amountColor = 'text-blue-600';
        else if (t.expense_type) amountColor = 'text-purple-600';
        
        var hasProject = t.project_id && t.project_name;
        var hasExpense = t.expense_type_id && t.expense_type;
        var isUncategorized = !hasProject && !hasExpense;
        
        var currencies = extractCurrenciesFromNotes(t.notes);
        
        var bgClass = '';
        var borderClass = '';
        var badgeHtml = '';
        
        if (isUncategorized) {
            bgClass = 'bg-amber-50/70 hover:bg-amber-100/80';
            borderClass = 'border-r-4 border-r-amber-500';
            badgeHtml = '<span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full border border-amber-200">⚠️ غير مصنف</span>';
        }
        
        html += '<div class="transaction-item group p-3 md:p-4 hover:bg-gradient-to-r hover:from-indigo-50/40 hover:to-transparent transition border-b border-gray-100 last:border-0 ' + bgClass + ' ' + borderClass + '">';
        html += '<div class="flex flex-col gap-2">';
        html += '<div class="flex flex-wrap items-start justify-between gap-2">';
        html += '<div class="flex flex-wrap items-center gap-1.5">';
        html += '<span class="font-bold text-base md:text-lg ' + amountColor + '">' + t.amount + '</span>';
        
        if (currencies.hasEuro) {
            html += '<span class="text-xs font-bold px-2 py-0.5 rounded-full" style="background:#fef3c7;color:#d97706;border:1px solid #fcd34d;">💶 ' + currencies.euro.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' يورو</span>';
        }
        if (currencies.hasDollar) {
            html += '<span class="text-xs font-bold px-2 py-0.5 rounded-full" style="background:#d1fae5;color:#059669;border:1px solid #6ee7b7;">💵 ' + currencies.dollar.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' دولار</span>';
        }
        
        html += '<span class="text-xs bg-' + userColor + '-100 text-' + userColor + '-700 px-2 py-0.5 rounded-full flex items-center gap-1">👤 ' + escapeHtml(t.user_name) + '</span>';
        if (t.project_name) html += '<span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">📁 ' + escapeHtml(t.project_name) + '</span>';
        if (t.expense_type) {
            var color = t.expense_color || '#2f6093';
            var icon = t.expense_icon || '🏷️';
            html += '<span class="text-xs px-2 py-0.5 rounded-full" style="background-color: ' + color + '20; color: ' + color + '; border: 1px solid ' + color + '40;">' + icon + ' ' + escapeHtml(t.expense_type) + '</span>';
        }
        if (isUncategorized) html += badgeHtml;
        html += '</div>';
        if (t.first_image_url) html += '<button onclick="event.stopPropagation(); showImage(\'' + t.first_image_url + '\')" class="text-gray-400 hover:text-indigo-500 active:text-indigo-600 transition text-lg p-1 rounded-lg active:bg-indigo-50">🖼️</button>';
        html += '</div>';
        if (t.account_owner) html += '<div class="text-xs bg-green-50 text-green-700 px-2.5 py-1 rounded-full inline-block">👤 صاحب الحساب: ' + escapeHtml(t.account_owner) + '</div>';
        html += '<p class="text-gray-800 text-sm font-medium leading-relaxed">' + escapeHtml(t.description) + '</p>';
        html += '<div class="flex flex-wrap justify-between items-center text-xs text-gray-400 gap-2">';
        html += '<span>📅 ' + t.date + '</span>';
        html += '<span>📄 ' + escapeHtml(t.note_title) + '</span>';
        html += '</div>';
        if (t.notes) html += '<div class="text-xs text-gray-500 bg-gray-50/80 p-2.5 rounded-lg mt-0.5 border border-gray-100/50 leading-relaxed">📌 ' + escapeHtml(t.notes) + '</div>';
        html += '</div></div>';
    });
    
    list.innerHTML = html;
}

// ============================================
// التبويبات
// ============================================
function switchTab(tab) {
    var searchInput = document.getElementById('global-search-admin');
    if (searchInput) {
        searchInput.value = '';
        document.getElementById('searchClear')?.classList.remove('visible');
    }
    updateSearchTermsIndicator([]);
    
    document.querySelectorAll('.tab-btn').forEach(function(btn) { btn.classList.remove('active'); });
    document.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.remove('active'); });
    
    if (tab === 'all') {
        document.getElementById('tabAll')?.classList.add('active');
        document.getElementById('panelAll')?.classList.add('active');
        currentTab = 'all';
    } else if (tab === 'projects') {
        document.getElementById('tabProjects')?.classList.add('active');
        document.getElementById('panelProjects')?.classList.add('active');
        currentTab = 'projects';
    } else if (tab === 'personal') {
        document.getElementById('tabPersonal')?.classList.add('active');
        document.getElementById('panelPersonal')?.classList.add('active');
        currentTab = 'personal';
    } else if (tab === 'uncategorized') {
        document.getElementById('tabUncategorized')?.classList.add('active');
        document.getElementById('panelUncategorized')?.classList.add('active');
        currentTab = 'uncategorized';
    }
    
    if (currentAllData) applyFilters();
}

// ============================================
// تهيئة
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    var today = new Date();
    var todayString = today.toISOString().split('T')[0];
    var threeYearsAgo = new Date(today);
    threeYearsAgo.setFullYear(today.getFullYear() - 3);
    var threeYearsAgoString = threeYearsAgo.toISOString().split('T')[0];
    document.getElementById('dateFrom').value = threeYearsAgoString;
    document.getElementById('dateTo').value = todayString;
});

// ============================================
// الصور
// ============================================
function showImage(url) {
    document.getElementById('modalImage').src = url;
    document.getElementById('imageModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = '';
}

// ============================================
// رسائل
// ============================================
function showMessage(message, type) {
    type = type || 'info';
    var colors = {
        success: 'bg-gradient-to-r from-emerald-500 to-green-600',
        error: 'bg-gradient-to-r from-red-500 to-rose-600',
        warning: 'bg-gradient-to-r from-amber-500 to-orange-600',
        info: 'bg-gradient-to-r from-blue-500 to-indigo-600'
    };
    var bgColor = colors[type] || colors.info;
    var icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
    
    var msg = document.createElement('div');
    msg.className = 'fixed top-20 left-1/2 -translate-x-1/2 ' + bgColor + ' text-white px-5 py-3 rounded-xl shadow-2xl z-[500] text-sm flex items-center gap-2 border border-white/20 backdrop-blur-sm';
    msg.innerHTML = '<span>' + (icons[type] || 'ℹ️') + '</span><span>' + message + '</span>';
    document.body.appendChild(msg);
    setTimeout(function() { 
        msg.style.opacity = '0'; 
        msg.style.transform = 'translate(-50%, -20px)'; 
        msg.style.transition = 'all 0.3s ease'; 
        setTimeout(function() { msg.remove(); }, 300); 
    }, 2500);
}

function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ============================================
// تصدير Excel
// ============================================
function exportExcel() {
    if (currentTransactions.length === 0) {
        showMessage('لا توجد بيانات للتصدير', 'warning');
        return;
    }
    
    if (typeof XLSX === 'undefined') {
        showMessage('جاري تحميل مكتبة Excel...', 'info');
        var script = document.createElement('script');
        script.src = 'https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js';
        script.onload = function() { exportExcel(); };
        script.onerror = function() { showMessage('فشل تحميل مكتبة Excel.', 'error'); };
        document.head.appendChild(script);
        return;
    }
    
    var hasAnyEuro = false;
    var hasAnyDollar = false;
    currentTransactions.forEach(function(t) {
        var c = extractCurrenciesFromNotes(t.notes);
        if (c.hasEuro) hasAnyEuro = true;
        if (c.hasDollar) hasAnyDollar = true;
    });
    
    var data = currentTransactions.map(function(t, index) {
        var currencies = extractCurrenciesFromNotes(t.notes);
        var row = {
            '#': index + 1,
            'المبلغ (دينار)': t.amount,
            'المستخدم': t.user_name || '',
            'صاحب الحساب': t.account_owner || '',
            'الوصف': t.description || '',
            'المشروع': t.project_name || '',
            'نوع المصروف': t.expense_type || '',
            'التاريخ': t.date || '',
            'ملاحظات': t.notes || '',
            'حالة التصنيف': (t.project_name ? 'مشروع' : '') + (t.expense_type ? (t.project_name ? ' + مصروف' : 'مصروف') : '') || 'غير مصنف ⚠️'
        };
        if (hasAnyEuro) row['يورو'] = currencies.hasEuro ? currencies.euro.toFixed(2) : '';
        if (hasAnyDollar) row['دولار'] = currencies.hasDollar ? currencies.dollar.toFixed(2) : '';
        return row;
    });
    
    var total = currentTransactions.reduce(function(sum, t) {
        return sum + parseFloat(t.amount.replace(/,/g, ''));
    }, 0);
    
    var totalEuro = 0;
    var totalDollar = 0;
    currentTransactions.forEach(function(t) {
        var c = extractCurrenciesFromNotes(t.notes);
        totalEuro += c.euro;
        totalDollar += c.dollar;
    });
    
    var totalRow = {
        '#': '',
        'المبلغ (دينار)': total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
        'المستخدم': 'الإجمالي',
        'صاحب الحساب': '',
        'الوصف': '',
        'المشروع': '',
        'نوع المصروف': '',
        'التاريخ': '',
        'ملاحظات': '',
        'حالة التصنيف': ''
    };
    if (hasAnyEuro) totalRow['يورو'] = totalEuro > 0 ? totalEuro.toFixed(2) : '';
    if (hasAnyDollar) totalRow['دولار'] = totalDollar > 0 ? totalDollar.toFixed(2) : '';
    data.push(totalRow);
    
    var ws = XLSX.utils.json_to_sheet(data);
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'التقرير');
    
    var date = new Date();
    var dateStr = date.toISOString().split('T')[0];
    var fileName = getPrintFileName('Excel') || 'تقرير_المالك_' + dateStr;
    fileName = fileName.replace(/_+$/, '') + '.xlsx';
    
    XLSX.writeFile(wb, fileName);
    showMessage('✅ تم تصدير ' + (data.length - 1) + ' بند إلى Excel', 'success');
}

// ============================================
// ✅ الطباعة التفصيلية (محسّنة)
// - إخفاء الأعمدة المكررة (مشروع واحد / مصروف واحد / مستخدم واحد)
// - تكبير الخط ليكون واضحاً على الموبايل عند تحويل PDF
// - تكبير المبلغ بدرجتين إلى ثلاث درجات
// ============================================
function printDetailed() {
    if (currentTransactions.length === 0) {
        showMessage('لا توجد بيانات للطباعة', 'warning');
        return;
    }

    var printWindow = window.open('', '_blank', 'width=1100,height=800');
    if (!printWindow) {
        showMessage('تم حظر النافذة المنبثقة.', 'warning');
        return;
    }

    var COMPANY_NAME_LOCAL = "منظومة إنجاز الماليــة";
    
    // ✅ استخدام المستخدمين الفعليين من النتائج المفلترة
    var selectedUsers = getFilteredUserNames();
    
    // ✅ تحليل الأعمدة لإخفاء المكرر
    var colAnalysis = analyzeFilteredColumns(currentTransactions);

    var dateFrom = document.getElementById('dateFrom')?.value || '';
    var dateTo = document.getElementById('dateTo')?.value || '';
    var dateRange = '';
    if (dateFrom && dateTo) dateRange = 'من ' + dateFrom + ' إلى ' + dateTo;
    else if (dateFrom) dateRange = 'من ' + dateFrom;
    else if (dateTo) dateRange = 'إلى ' + dateTo;
    else dateRange = 'كل الفترات';

    var filterInfo = getFilterInfo();
    var printDate = new Date().toLocaleDateString('en-EG', { year: 'numeric', month: 'long', day: 'numeric' });
    var printTime = new Date().toLocaleTimeString('en-EG', { hour: '2-digit', minute: '2-digit' });

    var filtered = currentTransactions.slice();
    var total = filtered.reduce(function(sum, t) {
        return sum + parseFloat(t.amount.replace(/,/g, ''));
    }, 0);

    var totalEuro = 0;
    var hasAnyEuro = false;
    filtered.forEach(function(t) {
        var currencies = extractCurrenciesFromNotes(t.notes);
        if (currencies.hasEuro) { totalEuro += currencies.euro; hasAnyEuro = true; }
    });

    var fileName = getPrintFileName('تفصيلي');

    var scopeRows = '';
    if (colAnalysis.hideProjectColumn && colAnalysis.singleProjectName && filterInfo.indexOf(colAnalysis.singleProjectName) === -1) {
        scopeRows += '<div class="header-row"><span class="header-key">المشروع</span><span class="header-val">📁 ' + escapeHtml(colAnalysis.singleProjectName) + '</span></div>';
    }
    if (colAnalysis.hideExpenseColumn && colAnalysis.singleExpenseName && filterInfo.indexOf(colAnalysis.singleExpenseName) === -1) {
        scopeRows += '<div class="header-row"><span class="header-key">نوع المصروف</span><span class="header-val">🏷️ ' + escapeHtml(colAnalysis.singleExpenseName) + '</span></div>';
    }

    var html = '<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="UTF-8"><title>' + fileName + '</title><style>';
    html += '*{margin:0;padding:0;box-sizing:border-box}';
    html += 'body{font-family:"Segoe UI",Tahoma,Arial,sans-serif;padding:0;background:white;font-size:14px;line-height:1.55;-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}';
    html += '@page{size:A4 landscape;margin:8mm 8mm}';
    html += '@media print{body{padding:0}.no-print{display:none!important}tr{break-inside:avoid;page-break-inside:avoid}}';
    html += '.report-wrapper{width:100%;margin:0 auto;padding:10px 12px}';
    html += '.report-header{background:linear-gradient(135deg,#1e40af 0%,#3b82f6 50%,#60a5fa 100%);border-radius:12px;padding:16px 18px;margin-bottom:12px;color:white}';
    html += '.header-top{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid rgba(255,255,255,0.18)}';
    html += '.report-header h1{font-size:20px;font-weight:800;margin-bottom:4px}';
    html += '.report-header .subtitle{font-size:13px;opacity:0.9}';
    html += '.report-header .badge-print{background:rgba(255,255,255,0.2);padding:3px 12px;border-radius:999px;font-size:11px;display:inline-block;margin-top:6px}';
    html += '.info-area{text-align:left;font-size:12px;background:rgba(255,255,255,0.12);padding:8px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);line-height:1.7;min-width:190px;white-space:nowrap}';
    html += '.header-grid{display:grid;gap:6px}';
    html += '.header-row{display:grid;grid-template-columns:110px 1fr;align-items:start;gap:10px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.12);border-radius:8px;padding:7px 12px}';
    html += '.header-key{font-size:11px;opacity:0.8;font-weight:700;padding-top:1px}';
    html += '.header-val{font-size:13px;line-height:1.55;word-break:break-word}';
    html += '.report-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin-bottom:12px}';
    html += '.report-stats .stat-box{background:#f8fafc;border-radius:10px;padding:10px 14px;border-right:4px solid #3b82f6}';
    html += '.report-stats .stat-box .label{font-size:11px;color:#94a3b8;font-weight:600}';
    html += '.report-stats .stat-box .value{font-size:20px;font-weight:700;color:#1e293b;margin-top:2px}';
    html += '.report-stats .stat-box .value.amount{color:#10b981}';
    html += '.report-table-wrapper{background:white;border-radius:10px;overflow:visible;border:1px solid #e2e8f0}';
    html += '.report-table{width:100%;border-collapse:collapse;table-layout:fixed}';
    html += '.report-table thead{background:#f1f5f9}';
    html += '.report-table th{padding:8px 8px;text-align:center;font-weight:700;font-size:12px;color:#334155;border-bottom:2px solid #cbd5e1}';
    html += '.report-table td{padding:8px 8px;border-bottom:1px solid #f1f5f9;vertical-align:top;text-align:center;font-size:13px;word-wrap:break-word;overflow-wrap:anywhere}';
    html += '.report-table tbody tr:nth-child(even){background:#fafcff}';
    html += '.col-index{font-weight:600;color:#64748b;width:4%;font-size:12px}';
    html += '.col-amount{font-weight:800;color:#10b981;white-space:nowrap;font-size:16px;width:12%}';
    html += '.col-euro{font-weight:700;color:#d97706;white-space:nowrap;font-size:14px;width:9%}';
    html += '.col-user-account{text-align:right;width:16%;white-space:normal}';
    html += '.col-user-account .account-owner{font-size:13px;color:#059669;display:block;font-weight:600;line-height:1.4}';
    html += '.col-user-account .account-owner::before{content:"👤 ";font-size:11px;opacity:0.7}';
    html += '.col-user-account .user-name{font-weight:500;color:#94a3b8;display:block;font-size:11px;margin-top:3px}';
    html += '.col-desc{text-align:right;color:#1e293b;word-wrap:break-word;overflow-wrap:anywhere;line-height:1.65;font-size:15px;font-weight:600;width:38%}';
    html += '.col-project{color:#2563eb;font-size:12px;width:11%;font-weight:600;white-space:normal}';
    html += '.col-expense{color:#177864;font-size:12px;width:11%;font-weight:600;white-space:normal}';
    html += '.col-date{color:#64748b;white-space:nowrap;font-size:12px;width:10%}';
    html += '.col-note{color:#475569;font-size:12px;word-wrap:break-word;overflow-wrap:anywhere;text-align:right;width:16%;line-height:1.5}';
    html += '.report-footer{margin-top:14px;padding-top:10px;border-top:2px solid #e8edf5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;font-size:12px;color:#94a3b8}';
    html += '.report-footer .company{font-weight:700;color:#1e293b}';
    html += '.print-btn{display:block;margin:12px auto 0;padding:10px 28px;background:#2f6093;color:white;border:none;border-radius:6px;font-size:15px;cursor:pointer;font-weight:600}';
    html += '.print-btn:hover{background:#1d4a78}';
    html += '.total-row{background:#f1f6fa!important;font-weight:700;border-top:3px solid #2f6093}';
    html += '.total-row td{font-size:15px!important;padding:10px 8px!important;color:#1e293b!important;vertical-align:middle!important}';
    html += '.total-row .col-amount{font-size:18px!important;color:#059669!important}';
    html += '</style></head><body>';
    html += '<div class="report-wrapper">';

    html += '<div class="report-header">';
    html += '<div class="header-top">';
    html += '<div><h1>' + COMPANY_NAME_LOCAL + '</h1><div class="subtitle">تقرير تحليل المستخدمين</div><span class="badge-print">📋 تقرير تفصيلي</span></div>';
    html += '<div class="info-area"><div>📅 ' + printDate + '</div><div>⏰ ' + printTime + '</div><div>📋 RPT-' + String(Date.now()).slice(-6) + '</div></div>';
    html += '</div>';
    html += '<div class="header-grid">';
    html += '<div class="header-row"><span class="header-key">الفترة</span><span class="header-val">' + escapeHtml(dateRange) + '</span></div>';
    html += '<div class="header-row"><span class="header-key">المستخدمون</span><span class="header-val">' + escapeHtml(selectedUsers.join('، ')) + '</span></div>';
    html += '<div class="header-row"><span class="header-key">النطاق</span><span class="header-val">' + escapeHtml(filterInfo) + '</span></div>';
    html += scopeRows;
    html += '</div></div>';

    html += '<div class="report-stats">';
    html += '<div class="stat-box"><div class="label">💰 إجمالي المبلغ (دينار)</div><div class="value amount">' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</div></div>';
    html += '<div class="stat-box"><div class="label">📋 عدد البنود</div><div class="value">' + filtered.length + '</div></div>';
    html += '<div class="stat-box"><div class="label">👥 عدد المستخدمين</div><div class="value">' + selectedUsers.length + '</div></div>';
    if (hasAnyEuro) {
        html += '<div class="stat-box" style="border-right-color:#d97706;"><div class="label">💶 إجمالي اليورو</div><div class="value" style="color:#d97706;">' + totalEuro.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</div></div>';
    }
    html += '</div>';

    var totalCols = 6;
    if (hasAnyEuro) totalCols++;
    if (!colAnalysis.hideProjectColumn) totalCols++;
    if (!colAnalysis.hideExpenseColumn) totalCols++;

    html += '<div class="report-table-wrapper"><table class="report-table">';
    html += '<thead><tr>';
    html += '<th class="col-index">#</th>';
    html += '<th class="col-amount">المبلغ (دينار)</th>';
    if (hasAnyEuro) {
        html += '<th class="col-euro">💶 يورو</th>';
    }
    html += '<th class="col-desc">البيان</th>';
    html += '<th class="col-user-account">صاحب الحساب</th>';
    if (!colAnalysis.hideProjectColumn) {
        html += '<th class="col-project">المشروع</th>';
    }
    if (!colAnalysis.hideExpenseColumn) {
        html += '<th class="col-expense">نوع المصروف</th>';
    }
    html += '<th class="col-date">التاريخ</th>';
    html += '<th class="col-note">ملاحظات</th>';
    html += '</tr></thead><tbody>';

    filtered.forEach(function(t, i) {
        var hasProject = t.project_id && t.project_name;
        var hasExpense = t.expense_type_id && t.expense_type;
        var currencies = extractCurrenciesFromNotes(t.notes);

        html += '<tr>';
        html += '<td class="col-index">' + (i + 1) + '</td>';
        html += '<td class="col-amount">' + t.amount + '</td>';
        if (hasAnyEuro) {
            html += '<td class="col-euro">' + (currencies.hasEuro ? currencies.euro.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '-') + '</td>';
        }
        html += '<td class="col-desc">' + escapeHtml(t.description || '') + '</td>';
        html += '<td class="col-user-account">';
        if (t.account_owner) {
            html += '<span class="account-owner">' + escapeHtml(t.account_owner) + '</span>';
        } else {
            html += '<span class="account-owner" style="color:#cbd5e1;font-weight:400;">-</span>';
        }
        html += '<span class="user-name">' + escapeHtml(t.user_name || '') + '</span>';
        html += '</td>';
        // ✅ عرض المشروع فقط إذا لم يكن هناك مشروع واحد
        if (!colAnalysis.hideProjectColumn) {
            html += '<td class="col-project">' + (hasProject ? '📁 ' + escapeHtml(t.project_name) : '-') + '</td>';
        }
        // ✅ عرض المصروف فقط إذا لم يكن هناك نوع واحد
        if (!colAnalysis.hideExpenseColumn) {
            html += '<td class="col-expense">' + (hasExpense ? (t.expense_icon || '🏷️') + ' ' + escapeHtml(t.expense_type) : '-') + '</td>';
        }
        html += '<td class="col-date">' + (t.date || '-') + '</td>';
        html += '<td class="col-note">' + escapeHtml(t.notes || '-') + '</td>';
        html += '</tr>';
    });

    // ✅ صف الإجمالي بتصميم أوضح
    html += '<tr class="total-row">';
    html += '<td class="col-index">—</td>';
    html += '<td class="col-amount">' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td>';
    if (hasAnyEuro) {
        html += '<td class="col-euro">' + totalEuro.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td>';
    }
    var remainingCols = totalCols - 2;
    if (hasAnyEuro) remainingCols--;
    html += '<td colspan="' + remainingCols + '" style="text-align:right;color:#1e293b;padding-right:15px;">الإجمالي (' + filtered.length + ' بند)</td>';
    html += '</tr>';

    html += '</tbody></table></div>';

    html += '<div class="report-footer"><span><span class="company">' + COMPANY_NAME_LOCAL + '</span> - تقرير تفصيلي</span><span>© ' + new Date().getFullYear() + ' - جميع الحقوق محفوظة</span></div>';
    html += '<button class="print-btn no-print" onclick="window.print();setTimeout(function(){window.close();},500);">🖨️ طباعة التقرير</button>';
    html += '<script>document.title="' + fileName + '";setTimeout(function(){window.print();setTimeout(function(){window.close();},500);},400);<\/script>';
    html += '</div></body></html>';

    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
}

// ============================================
// الطباعة الإجمالية
// ============================================
function printSummary() {
    if (currentTransactions.length === 0) {
        showMessage('لا توجد بيانات للطباعة', 'warning');
        return;
    }
    
    if (!window.print) {
        showMessage('عذراً، الطباعة غير مدعومة في هذا المتصفح', 'error');
        return;
    }
    
    var COMPANY_NAME_LOCAL = "منظومة إنجاز الماليــة";
    
    // ✅ استخدام المستخدمين الفعليين من النتائج المفلترة
    var selectedUsers = getFilteredUserNames();
    
    var printDate = new Date().toLocaleDateString('en-EG', { year: 'numeric', month: 'long', day: 'numeric' });
    var printTime = new Date().toLocaleTimeString('en-EG', { hour: '2-digit', minute: '2-digit' });
    var filtered = currentTransactions.slice();
    var total = filtered.reduce(function(sum, t) { return sum + parseFloat(t.amount.replace(/,/g, '')); }, 0);
    
    var dateFrom = document.getElementById('dateFrom')?.value || '';
    var dateTo = document.getElementById('dateTo')?.value || '';
    var dateRange = '';
    if (dateFrom && dateTo) dateRange = 'من ' + dateFrom + ' إلى ' + dateTo;
    else if (dateFrom) dateRange = 'من ' + dateFrom;
    else if (dateTo) dateRange = 'إلى ' + dateTo;
    else dateRange = 'كل الفترات';
    
    var filterInfo = getFilterInfo();
    var fileName = getPrintFileName('إجمالي');
    
    var summaryData = buildSummaryData(filtered);
    
    var printHtml = buildSummaryPrintHtml(COMPANY_NAME_LOCAL, selectedUsers, printDate, printTime, summaryData, total, dateRange, filterInfo, fileName);
    
    openPrintWindow(printHtml, fileName);
}

// ============================================
// بناء البيانات الإجمالية
// ============================================
function buildSummaryData(transactions) {
    var result = {
        users: {},
        projects: {},
        expenses: {},
        total: 0,
        totalEuro: 0,
        totalDollar: 0,
        hasEuro: false,
        hasDollar: false
    };
    
    transactions.forEach(function(t) {
        var amount = parseFloat(t.amount.replace(/,/g, ''));
        result.total += amount;
        
        var currencies = extractCurrenciesFromNotes(t.notes);
        if (currencies.hasEuro) { result.totalEuro += currencies.euro; result.hasEuro = true; }
        if (currencies.hasDollar) { result.totalDollar += currencies.dollar; result.hasDollar = true; }
        
        var userId = t.user_id;
        var userName = t.user_name || 'مستخدم غير معروف';
        if (!result.users[userId]) {
            result.users[userId] = {
                name: userName,
                total: 0,
                totalEuro: 0,
                totalDollar: 0,
                hasEuro: false,
                hasDollar: false,
                count: 0,
                projects: {},
                expenses: {}
            };
        }
        result.users[userId].total += amount;
        result.users[userId].count += 1;
        
        if (currencies.hasEuro) { result.users[userId].totalEuro += currencies.euro; result.users[userId].hasEuro = true; }
        if (currencies.hasDollar) { result.users[userId].totalDollar += currencies.dollar; result.users[userId].hasDollar = true; }
        
        if (t.project_id && t.project_name) {
            var projectId = t.project_id;
            if (!result.users[userId].projects[projectId]) {
                result.users[userId].projects[projectId] = { name: t.project_name, total: 0, count: 0 };
            }
            result.users[userId].projects[projectId].total += amount;
            result.users[userId].projects[projectId].count += 1;
            
            if (!result.projects[projectId]) {
                result.projects[projectId] = { name: t.project_name, total: 0, count: 0 };
            }
            result.projects[projectId].total += amount;
            result.projects[projectId].count += 1;
        }
        
        if (t.expense_type_id && t.expense_type) {
            var expenseId = t.expense_type_id;
            if (!result.users[userId].expenses[expenseId]) {
                result.users[userId].expenses[expenseId] = { name: t.expense_type, total: 0, count: 0, icon: t.expense_icon || '🏷️' };
            }
            result.users[userId].expenses[expenseId].total += amount;
            result.users[userId].expenses[expenseId].count += 1;
            
            if (!result.expenses[expenseId]) {
                result.expenses[expenseId] = { name: t.expense_type, total: 0, count: 0, icon: t.expense_icon || '🏷️' };
            }
            result.expenses[expenseId].total += amount;
            result.expenses[expenseId].count += 1;
        }
    });
    
    return result;
}

// ============================================
// معلومات الفلتر
// ============================================
function getFilterInfo() {
    var query = document.getElementById('global-search-admin')?.value || '';
    var filterInfo = '';
    
    if (currentTab === 'projects' && selectedProjects.length > 0) {
        var allProjects = projectData.map(function(p) { return String(p.id); });
        var isAllSelected = selectedProjects.length === allProjects.length;
        if (isAllSelected) filterInfo += '📁 كل المشاريع';
        else {
            var names = selectedProjects.map(function(id) {
                var opt = document.querySelector('#projectOptions input[value="' + id + '"]');
                return opt ? opt.closest('.filter-option').getAttribute('data-name') || opt.closest('.filter-option').textContent.trim() : id;
            });
            filterInfo += '📁 المشاريع: ' + names.join('، ');
        }
        if (query && query.length >= 2) filterInfo += ' | 🔍 بحث: "' + query + '"';
    } else if (currentTab === 'personal' && selectedExpenses.length > 0) {
        var allExpenses = [];
        document.querySelectorAll('#expenseOptions input[type="checkbox"]').forEach(function(cb) { allExpenses.push(cb.value); });
        var isAllSelected = selectedExpenses.length === allExpenses.length;
        if (isAllSelected) filterInfo += '🏷️ كل المصروفات';
        else {
            var names = selectedExpenses.map(function(id) {
                var opt = document.querySelector('#expenseOptions input[value="' + id + '"]');
                return opt ? opt.closest('.filter-option').getAttribute('data-name') || opt.closest('.filter-option').textContent.trim() : id;
            });
            filterInfo += '🏷️ المصروفات: ' + names.join('، ');
        }
        if (query && query.length >= 2) filterInfo += ' | 🔍 بحث: "' + query + '"';
    } else if (currentTab === 'uncategorized') {
        filterInfo += '⚠️ غير مصنف (بدون مشروع أو مصروف)';
        if (query && query.length >= 2) filterInfo += ' | 🔍 بحث: "' + query + '"';
    } else if (currentTab === 'all') {
        if (query && query.length >= 2) filterInfo += '🔍 بحث: "' + query + '"';
        else filterInfo = '📊 كل البنود';
    }
    if (!filterInfo) filterInfo = '📊 كل البنود';
    
    return filterInfo;
}

// ============================================
// بناء HTML للطباعة الإجمالية
// ============================================
function buildSummaryPrintHtml(companyName, selectedUsers, printDate, printTime, summaryData, total, dateRange, filterInfo, fileName) {
    var html = '<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="UTF-8"><title>' + fileName + '</title><style>';
    html += '*{margin:0;padding:0;box-sizing:border-box}';
    html += 'body{font-family:"Segoe UI",Tahoma,Arial,sans-serif;padding:12px 15px;background:white;font-size:15px;line-height:1.8;-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}';
    html += '@media print{@page{size:A4 portrait;margin:8mm 10mm}body{padding:0;background:white}.no-print{display:none!important}}';
    html += '.summary-card{background:white;border-radius:12px;margin-bottom:16px;box-shadow:0 1px 8px rgba(0,0,0,0.06);overflow:hidden;border:1px solid #e8edf5}';
    html += '.report-wrapper{max-width:1000px;margin:0 auto}';
    html += '.report-header{background:linear-gradient(135deg,#059669 0%,#10b981 50%,#34d399 100%);border-radius:14px;padding:18px 26px;margin-bottom:18px;color:white;position:relative;overflow:hidden}';
    html += '.report-header::before{content:"📊";position:absolute;left:20px;bottom:-8px;font-size:80px;opacity:0.08}';
    html += '.report-header .header-content{display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:8px;position:relative;z-index:1}';
    html += '.report-header .title-area h1{font-size:24px;font-weight:800;margin-bottom:2px}';
    html += '.report-header .title-area .subtitle{font-size:15px;opacity:0.9}';
    html += '.report-header .title-area .badge-print{background:rgba(255,255,255,0.2);padding:3px 14px;border-radius:14px;font-size:12px;display:inline-block;margin-top:4px}';
    html += '.report-header .info-area{text-align:left;font-size:12px;opacity:0.9;background:rgba(255,255,255,0.12);padding:6px 14px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);line-height:1.6}';
    html += '.report-header .users-area{margin-top:8px;padding:6px 16px;background:rgba(255,255,255,0.1);border-radius:8px;border:1px solid rgba(255,255,255,0.1);display:inline-block;font-size:14px}';
    html += '.report-header .filter-area{margin-top:4px;padding:4px 12px;background:rgba(255,255,255,0.07);border-radius:6px;border:1px dashed rgba(255,255,255,0.2);display:inline-block;font-size:12px}';
    html += '.summary-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:18px}';
    html += '.summary-stats .stat-box{background:#f8fafc;border-radius:12px;padding:14px 20px;border-right:5px solid #10b981;box-shadow:0 1px 6px rgba(0,0,0,0.05)}';
    html += '.summary-stats .stat-box .label{font-size:13px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:0.3px}';
    html += '.summary-stats .stat-box .value{font-size:24px;font-weight:700;color:#1e293b;margin-top:2px}';
    html += '.summary-stats .stat-box .value.amount{color:#10b981}';
    html += '.summary-card .card-header{background:linear-gradient(135deg,#f8fafc,#f1f5f9);padding:14px 22px;border-bottom:2px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px}';
    html += '.summary-card .card-header .user-name{font-size:19px;font-weight:700;color:#1e293b}';
    html += '.summary-card .card-header .user-total{font-size:17px;font-weight:700;color:#10b981}';
    html += '.summary-card .card-body{padding:16px 22px}';
    html += '.summary-card .sub-section{margin-bottom:12px}';
    html += '.summary-card .sub-section:last-child{margin-bottom:0}';
    html += '.summary-card .sub-section .sub-title{font-size:14px;font-weight:600;color:#64748b;margin-bottom:6px;display:flex;align-items:center;gap:6px}';
    html += '.summary-table{width:100%;border-collapse:collapse;font-size:14px}';
    html += '.summary-table thead{background:#f8fafc}';
    html += '.summary-table th{padding:8px 14px;text-align:center;font-weight:600;font-size:13px;color:#94a3b8;text-transform:uppercase;letter-spacing:0.3px;border-bottom:2px solid #e2e8f0}';
    html += '.summary-table td{padding:8px 12px;border-bottom:1px solid #f1f5f9;vertical-align:middle;text-align:center;font-size:14px}';
    html += '.summary-table .item-name{text-align:right;font-weight:500;color:#334155}';
    html += '.summary-table .item-amount{font-weight:700;color:#10b981;font-size:15px}';
    html += '.summary-table .item-count{font-weight:600;color:#2f6093}';
    html += '.summary-table tbody tr:nth-child(even){background:#fafcff}';
    html += '.report-footer{margin-top:18px;padding-top:12px;border-top:2px solid #e8edf5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;font-size:12px;color:#94a3b8}';
    html += '.report-footer .company{font-weight:700;color:#1e293b}';
    html += '.print-btn{display:block;margin:12px auto 0;padding:10px 28px;background:#2f6093;color:white;border:none;border-radius:6px;font-size:15px;cursor:pointer;font-weight:600}';
    html += '.print-btn:hover{background:#1d4a78}';
    html += '.no-data{text-align:center;padding:20px;color:#94a3b8;font-size:14px}';
    html += '.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}';
    html += '@media(max-width:600px){.grid-2{grid-template-columns:1fr}}';
    html += '@media print {';
    html += '  body { padding: 0 !important; }';
    html += '  .summary-card .card-header { background: #f1f5f9 !important; }';
    html += '  .summary-stats .stat-box { background: #f8fafc !important; }';
    html += '}';
    html += '</style></head><body>';
    html += '<div class="report-wrapper">';
    
    var userCount = Object.keys(summaryData.users).length;
    var totalItems = 0;
    Object.keys(summaryData.users).forEach(function(uid) { totalItems += summaryData.users[uid].count; });
    
    var userKeys = Object.keys(summaryData.users);
    
    userKeys.forEach(function(userId, index) {
        var user = summaryData.users[userId];
        var projectKeys = Object.keys(user.projects);
        var expenseKeys = Object.keys(user.expenses);
        
        if (index === 0) {
            html += '<div class="report-header">';
            html += '<div class="header-content">';
            html += '<div class="title-area"><h1>' + companyName + '</h1><div class="subtitle">تقرير تحليل المستخدمين - إجمالي</div><div class="badge-print">📊 تقرير إجمالي</div></div>';
            html += '<div class="info-area"><div>📅 ' + printDate + ' | ⏰ ' + printTime + '</div><div>📋 RPT-' + String(Date.now()).slice(-6) + '</div></div>';
            html += '</div>';
            html += '<div class="users-area">👥 المستخدمين: <strong>' + selectedUsers.join('، ') + '</strong></div>';
            html += '<div class="filter-area">🔹 ' + filterInfo + ' | 📅 ' + dateRange + '</div>';
            html += '</div>';
            
            html += '<div class="summary-stats">';
            html += '<div class="stat-box"><div class="label">👥 عدد المستخدمين</div><div class="value">' + userCount + '</div></div>';
            html += '<div class="stat-box"><div class="label">📋 عدد البنود</div><div class="value">' + totalItems + '</div></div>';
            html += '<div class="stat-box"><div class="label">💰 إجمالي المبلغ (دينار)</div><div class="value amount">' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</div></div>';
            if (summaryData.hasEuro) {
                html += '<div class="stat-box" style="border-right-color:#d97706;"><div class="label">💶 إجمالي اليورو</div><div class="value" style="color:#d97706;">' + summaryData.totalEuro.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</div></div>';
            }
            html += '</div>';
        }
        
        html += '<div class="summary-card">';
        html += '<div class="card-header">';
        html += '<span class="user-name">👤 ' + user.name + '</span>';
        
        var userCurrencyHtml = '';
        if (user.hasEuro) userCurrencyHtml += ' <span style="color:#d97706;font-weight:600;font-size:14px;">| 💶 ' + user.totalEuro.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' يورو</span>';
        html += '<span class="user-total">💰 ' + user.total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' (' + user.count + ' بند)' + userCurrencyHtml + '</span>';
        
        html += '</div>';
        html += '<div class="card-body">';
        if (projectKeys.length > 0 || expenseKeys.length > 0) {
            html += '<div class="grid-2">';
            if (projectKeys.length > 0) {
                html += '<div class="sub-section">';
                html += '<div class="sub-title">📁 المشاريع</div>';
                html += '<table class="summary-table"><thead><tr><th>المشروع</th><th>البنود</th><th>المبلغ</th></tr></thead><tbody>';
                var sortedProjects = projectKeys.sort(function(a, b) { return user.projects[b].total - user.projects[a].total; });
                sortedProjects.forEach(function(pid) {
                    var p = user.projects[pid];
                    html += '<tr><td class="item-name">' + p.name + '</td><td class="item-count">' + p.count + '</td><td class="item-amount">' + p.total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td></tr>';
                });
                html += '</tbody></table></div>';
            }
            if (expenseKeys.length > 0) {
                html += '<div class="sub-section">';
                html += '<div class="sub-title">🏷️ المصروفات</div>';
                html += '<table class="summary-table"><thead><tr><th>المصروف</th><th>البنود</th><th>المبلغ</th></tr></thead><tbody>';
                var sortedExpenses = expenseKeys.sort(function(a, b) { return user.expenses[b].total - user.expenses[a].total; });
                sortedExpenses.forEach(function(eid) {
                    var e = user.expenses[eid];
                    html += '<tr><td class="item-name">' + e.icon + ' ' + e.name + '</td><td class="item-count">' + e.count + '</td><td class="item-amount">' + e.total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td></tr>';
                });
                html += '</tbody></table></div>';
            }
            html += '</div>';
        } else {
            html += '<div class="no-data">لا توجد مشاريع أو مصروفات لهذا المستخدم</div>';
        }
        html += '</div></div>';
    });
    
    html += '<div class="report-footer"><span><span class="company"></span> - منظومة إنجاز المالية</span><span>© ' + new Date().getFullYear() + ' - جميع الحقوق محفوظة</span></div>';
    html += '<button class="print-btn no-print" onclick="window.print();setTimeout(function(){window.close();},500);">🖨️ طباعة التقرير</button>';
    html += '<script>document.title="' + fileName + '";setTimeout(function(){window.print();setTimeout(function(){window.close();},500);},400);<\/script>';
    html += '</div></body></html>';
    return html;
}

// ============================================
// فتح نافذة الطباعة
// ============================================
function openPrintWindow(html, fileName) {
    var printWindow = window.open('', '_blank', 'width=1100,height=800');
    if (printWindow) {
        printWindow.document.write(html);
        printWindow.document.close();
        printWindow.focus();
    } else {
        showMessage('تم حظر النافذة المنبثقة. يرجى السماح بالنوافذ المنبثقة.', 'warning');
        var blob = new Blob([html], { type: 'text/html' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = fileName + '.html';
        a.target = '_blank';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
}

// ============================================
// ✅ اسم الملف (يستخدم المستخدمين الفعليين)
// ============================================
function getPrintFileName(type) {
    var date = new Date();
    var dateStr = date.toISOString().split('T')[0];
    var fileNameParts = [];
    
    // ✅ استخدام المستخدمين الفعليين من النتائج المفلترة
    var selectedUsers = getFilteredUserNames();
    
    if (selectedUsers.length > 0 && selectedUsers.length <= 3) fileNameParts.push(selectedUsers.join('_'));
    else if (selectedUsers.length > 3) fileNameParts.push(selectedUsers.length + '_مستخدمين');
    
    if (type) fileNameParts.push(type);
    
    if (currentTab === 'projects' && selectedProjects.length > 0) {
        var allProjects = projectData.map(function(p) { return String(p.id); });
        var isAllSelected = selectedProjects.length === allProjects.length;
        if (isAllSelected) fileNameParts.push('كل_المشاريع');
        else {
            var projectNames = selectedProjects.map(function(id) {
                var opt = document.querySelector('#projectOptions input[value="' + id + '"]');
                return opt ? opt.closest('.filter-option').getAttribute('data-name') || opt.closest('.filter-option').textContent.trim().replace(/\s+/g, '_') : id;
            });
            if (projectNames.length <= 2) fileNameParts.push('مشروع_' + projectNames.join('_'));
            else fileNameParts.push(projectNames.length + '_مشاريع');
        }
    } else if (currentTab === 'personal' && selectedExpenses.length > 0) {
        var allExpenses = [];
        document.querySelectorAll('#expenseOptions input[type="checkbox"]').forEach(function(cb) { allExpenses.push(cb.value); });
        var isAllSelected = selectedExpenses.length === allExpenses.length;
        if (isAllSelected) fileNameParts.push('كل_المصروفات');
        else {
            var expenseNames = selectedExpenses.map(function(id) {
                var opt = document.querySelector('#expenseOptions input[value="' + id + '"]');
                return opt ? opt.closest('.filter-option').getAttribute('data-name') || opt.closest('.filter-option').textContent.trim().replace(/\s+/g, '_') : id;
            });
            if (expenseNames.length <= 2) fileNameParts.push('مصروف_' + expenseNames.join('_'));
            else fileNameParts.push(expenseNames.length + '_مصروفات');
        }
    } else if (currentTab === 'uncategorized') {
        fileNameParts.push('غير_مصنف');
    } else if (currentTab === 'all') {
        var query = document.getElementById('global-search-admin')?.value || '';
        if (query && query.length >= 2) fileNameParts.push('بحث_' + query.replace(/\s+/g, '_'));
        else fileNameParts.push('كل_البنود');
    }
    
    fileNameParts.push(dateStr);
    
    var fileName = fileNameParts.join('_');
    fileName = fileName.replace(/[^a-zA-Z0-9_\u0600-\u06FF]/g, '_');
    fileName = fileName.replace(/_+/g, '_');
    fileName = fileName.replace(/^_|_$/g, '');
    
    return fileName;
}

// ============================================
// طباعة مودال المشاريع
// ============================================
function printProjectModal() {
    var printWindow = window.open('', '_blank', 'width=1100,height=800');
    if (!printWindow) {
        showMessage('تم حظر النافذة المنبثقة.', 'warning');
        return;
    }
    
    var usersList = selectedUsersNames.length > 0 ? selectedUsersNames.join('، ') : 'كل المستخدمين';
    var dateFrom = document.getElementById('dateFrom')?.value || '';
    var dateTo = document.getElementById('dateTo')?.value || '';
    var dateRange = '';
    if (dateFrom && dateTo) dateRange = 'من ' + dateFrom + ' إلى ' + dateTo;
    else if (dateFrom) dateRange = 'من ' + dateFrom;
    else if (dateTo) dateRange = 'إلى ' + dateTo;
    else dateRange = 'كل الفترات';
    
    var projectItems = [];
    document.querySelectorAll('#projectOptions .filter-option').forEach(function(opt) {
        var name = opt.getAttribute('data-name') || opt.textContent.trim();
        var countEl = opt.querySelector('.count');
        var amtEl = opt.querySelector('.total-amount');
        var count = countEl ? parseInt(countEl.textContent.replace(/[^0-9]/g, '')) || 0 : 0;
        var amount = amtEl ? parseFloat(amtEl.textContent.replace(/[^0-9.]/g, '')) || 0 : 0;
        if (count > 0 || amount > 0) projectItems.push({ name: name, count: count, amount: amount });
    });
    
    projectItems.sort(function(a, b) { return b.amount - a.amount; });
    
    var totalCount = projectItems.reduce(function(sum, p) { return sum + p.count; }, 0);
    var totalAmount = projectItems.reduce(function(sum, p) { return sum + p.amount; }, 0);
    
    var html = '<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="UTF-8"><title>تقرير المشاريع</title><style>';
    html += '*{margin:0;padding:0;box-sizing:border-box}body{font-family:"Segoe UI",Tahoma,Arial,sans-serif;padding:0;background:white;font-size:14px;line-height:1.6;-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}';
    html += '@media print{@page{size:A4 portrait;margin:0}body{padding:12px 15px}.no-print{display:none!important}}';
    html += '.report-header{background:linear-gradient(135deg,#1e40af 0%,#3b82f6 50%,#60a5fa 100%);border-radius:14px;padding:20px 24px;margin-bottom:20px;color:white;position:relative;overflow:hidden}';
    html += '.report-header::before{content:"📊";position:absolute;left:20px;bottom:-10px;font-size:80px;opacity:0.1}';
    html += '.report-header h1{font-size:24px;font-weight:800;margin-bottom:2px}';
    html += '.report-header .subtitle{font-size:14px;opacity:0.9}';
    html += '.report-header .meta-info{margin-top:12px;display:flex;flex-wrap:wrap;gap:12px;font-size:13px}';
    html += '.report-header .meta-info .badge{background:rgba(255,255,255,0.15);padding:4px 14px;border-radius:20px;border:1px solid rgba(255,255,255,0.15)}';
    html += '.report-header .users-badge{background:rgba(255,255,255,0.12);padding:6px 16px;border-radius:8px;border:1px solid rgba(255,255,255,0.12);display:inline-block;font-size:14px;margin-top:8px}';
    html += '.report-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:20px}';
    html += '.report-summary .summary-card{background:#f8fafc;border-radius:12px;padding:14px 18px;border-right:4px solid #3b82f6;box-shadow:0 2px 6px rgba(0,0,0,0.04)}';
    html += '.report-summary .summary-card .label{font-size:12px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:0.3px}';
    html += '.report-summary .summary-card .value{font-size:24px;font-weight:700;color:#1e293b;margin-top:2px}';
    html += '.report-summary .summary-card .value.amount{color:#10b981}';
    html += '.report-table-wrapper{background:white;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0}';
    html += '.report-table{width:100%;border-collapse:collapse;font-size:14px}';
    html += '.report-table thead{background:#f1f5f9}';
    html += '.report-table th{padding:12px 16px;text-align:center;font-weight:700;font-size:13px;color:#334155;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #cbd5e1}';
    html += '.report-table td{padding:10px 14px;border-bottom:1px solid #f1f5f9;vertical-align:middle;text-align:center;font-size:14px}';
    html += '.report-table tbody tr:nth-child(even){background:#fafcff}';
    html += '.col-project{text-align:right;font-weight:600;color:#1e293b}';
    html += '.col-count{font-weight:600;color:#2f6093}';
    html += '.col-amount{font-weight:800;color:#10b981;font-size:18px}';
    html += '.report-footer{margin-top:20px;padding-top:14px;border-top:2px solid #e8edf5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;font-size:12px;color:#94a3b8}';
    html += '.report-footer .company{font-weight:700;color:#1e293b}';
    html += '.print-btn{display:block;margin:16px auto 0;padding:10px 28px;background:#2f6093;color:white;border:none;border-radius:8px;font-size:15px;cursor:pointer;font-weight:600}';
    html += '.print-btn:hover{background:#1d4a78}';
    html += '.empty-state{text-align:center;padding:30px;color:#94a3b8}';
    html += '</style></head><body>';
    
    html += '<div class="report-header">';
    html += '<h1>📁 تقرير المشاريع</h1>';
    html += '<div class="subtitle">منظومة إنجاز المالية</div>';
    html += '<div class="users-badge">👥 المستخدمين: <strong>' + usersList + '</strong></div>';
    html += '<div class="meta-info">';
    html += '<span class="badge">📅 ' + dateRange + '</span>';
    html += '<span class="badge">⏰ ' + new Date().toLocaleString('en-EG') + '</span>';
    html += '</div></div>';
    
    html += '<div class="report-summary">';
    html += '<div class="summary-card"><div class="label">📊 عدد المشاريع</div><div class="value">' + projectItems.length + '</div></div>';
    html += '<div class="summary-card"><div class="label">📋 عدد البنود</div><div class="value">' + totalCount + '</div></div>';
    html += '<div class="summary-card"><div class="label">💰 إجمالي المبلغ</div><div class="value amount">' + totalAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</div></div>';
    html += '</div>';
    
    if (projectItems.length === 0) {
        html += '<div class="empty-state"><div style="font-size:48px;margin-bottom:10px;">📭</div><p>لا توجد بيانات للمشاريع</p></div>';
    } else {
        html += '<div class="report-table-wrapper"><table class="report-table"><thead><tr><th>#</th><th>اسم المشروع</th><th>عدد البنود</th><th>إجمالي المبلغ</th></tr></thead><tbody>';
        projectItems.forEach(function(p, i) {
            html += '<tr><td>' + (i + 1) + '</td><td class="col-project">' + p.name + '</td><td class="col-count">' + p.count + '</td><td class="col-amount">' + p.amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td></tr>';
        });
        html += '</tbody></table></div>';
    }
    
    html += '<div class="report-footer"><span><span class="company">منظومة إنجاز المالية</span></span><span>© ' + new Date().getFullYear() + ' - جميع الحقوق محفوظة</span></div>';
    html += '<button class="print-btn no-print" onclick="window.print();setTimeout(function(){window.close();},500);">🖨️ طباعة التقرير</button>';
    html += '<script>setTimeout(function(){window.print();setTimeout(function(){window.close();},500);},400);<\/script>';
    html += '</body></html>';
    
    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
}

// ============================================
// طباعة مودال المصروفات
// ============================================
function printExpenseModal() {
    var printWindow = window.open('', '_blank', 'width=1100,height=800');
    if (!printWindow) {
        showMessage('تم حظر النافذة المنبثقة.', 'warning');
        return;
    }
    
    var usersList = selectedUsersNames.length > 0 ? selectedUsersNames.join('، ') : 'كل المستخدمين';
    var dateFrom = document.getElementById('dateFrom')?.value || '';
    var dateTo = document.getElementById('dateTo')?.value || '';
    var dateRange = '';
    if (dateFrom && dateTo) dateRange = 'من ' + dateFrom + ' إلى ' + dateTo;
    else if (dateFrom) dateRange = 'من ' + dateFrom;
    else if (dateTo) dateRange = 'إلى ' + dateTo;
    else dateRange = 'كل الفترات';
    
    var expenseItems = [];
    document.querySelectorAll('#expenseOptions .filter-option').forEach(function(opt) {
        var name = opt.getAttribute('data-name') || opt.textContent.trim();
        var countEl = opt.querySelector('.count');
        var amtEl = opt.querySelector('.total-amount');
        var count = countEl ? parseInt(countEl.textContent.replace(/[^0-9]/g, '')) || 0 : 0;
        var amount = amtEl ? parseFloat(amtEl.textContent.replace(/[^0-9.]/g, '')) || 0 : 0;
        var iconEl = opt.querySelector('span[style]');
        var icon = iconEl ? iconEl.textContent : '🏷️';
        if (count > 0 || amount > 0) expenseItems.push({ name: name, count: count, amount: amount, icon: icon });
    });
    
    expenseItems.sort(function(a, b) { return b.amount - a.amount; });
    
    var totalCount = expenseItems.reduce(function(sum, p) { return sum + p.count; }, 0);
    var totalAmount = expenseItems.reduce(function(sum, p) { return sum + p.amount; }, 0);
    
    var html = '<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="UTF-8"><title>تقرير المصروفات</title><style>';
    html += '*{margin:0;padding:0;box-sizing:border-box}body{font-family:"Segoe UI",Tahoma,Arial,sans-serif;padding:0;background:white;font-size:14px;line-height:1.6;-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}';
    html += '@media print{@page{size:A4 portrait;margin:0}body{padding:12px 15px}.no-print{display:none!important}}';
    html += '.report-header{background:linear-gradient(135deg,#177864 0%,#23967b 50%,#46b397 100%);border-radius:14px;padding:20px 24px;margin-bottom:20px;color:white;position:relative;overflow:hidden}';
    html += '.report-header::before{content:"🏷️";position:absolute;left:20px;bottom:-10px;font-size:80px;opacity:0.1}';
    html += '.report-header h1{font-size:24px;font-weight:800;margin-bottom:2px}';
    html += '.report-header .subtitle{font-size:14px;opacity:0.9}';
    html += '.report-header .meta-info{margin-top:12px;display:flex;flex-wrap:wrap;gap:12px;font-size:13px}';
    html += '.report-header .meta-info .badge{background:rgba(255,255,255,0.15);padding:4px 14px;border-radius:20px;border:1px solid rgba(255,255,255,0.15)}';
    html += '.report-header .users-badge{background:rgba(255,255,255,0.12);padding:6px 16px;border-radius:8px;border:1px solid rgba(255,255,255,0.12);display:inline-block;font-size:14px;margin-top:8px}';
    html += '.report-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:20px}';
    html += '.report-summary .summary-card{background:#f8fafc;border-radius:12px;padding:14px 18px;border-right:4px solid #23967b;box-shadow:0 2px 6px rgba(0,0,0,0.04)}';
    html += '.report-summary .summary-card .label{font-size:12px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:0.3px}';
    html += '.report-summary .summary-card .value{font-size:24px;font-weight:700;color:#1e293b;margin-top:2px}';
    html += '.report-summary .summary-card .value.amount{color:#177864}';
    html += '.report-table-wrapper{background:white;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0}';
    html += '.report-table{width:100%;border-collapse:collapse;font-size:14px}';
    html += '.report-table thead{background:#f1f5f9}';
    html += '.report-table th{padding:12px 16px;text-align:center;font-weight:700;font-size:13px;color:#334155;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #cbd5e1}';
    html += '.report-table td{padding:10px 14px;border-bottom:1px solid #f1f5f9;vertical-align:middle;text-align:center;font-size:14px}';
    html += '.report-table tbody tr:nth-child(even){background:#fafcff}';
    html += '.col-expense{text-align:right;font-weight:600;color:#1e293b}';
    html += '.col-count{font-weight:600;color:#2f6093}';
    html += '.col-amount{font-weight:800;color:#177864;font-size:18px}';
    html += '.report-footer{margin-top:20px;padding-top:14px;border-top:2px solid #e8edf5;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;font-size:12px;color:#94a3b8}';
    html += '.report-footer .company{font-weight:700;color:#1e293b}';
    html += '.print-btn{display:block;margin:16px auto 0;padding:10px 28px;background:#2f6093;color:white;border:none;border-radius:8px;font-size:15px;cursor:pointer;font-weight:600}';
    html += '.print-btn:hover{background:#1d4a78}';
    html += '.empty-state{text-align:center;padding:30px;color:#94a3b8}';
    html += '</style></head><body>';
    
    html += '<div class="report-header">';
    html += '<h1>🏷️ تقرير المصروفات</h1>';
    html += '<div class="subtitle">منظومة إنجاز المالية</div>';
    html += '<div class="users-badge">👥 المستخدمين: <strong>' + usersList + '</strong></div>';
    html += '<div class="meta-info">';
    html += '<span class="badge">📅 ' + dateRange + '</span>';
    html += '<span class="badge">⏰ ' + new Date().toLocaleString('en-EG') + '</span>';
    html += '</div></div>';
    
    html += '<div class="report-summary">';
    html += '<div class="summary-card"><div class="label">📊 أنواع المصروفات</div><div class="value">' + expenseItems.length + '</div></div>';
    html += '<div class="summary-card"><div class="label">📋 عدد البنود</div><div class="value">' + totalCount + '</div></div>';
    html += '<div class="summary-card"><div class="label">💰 إجمالي المبلغ</div><div class="value amount">' + totalAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</div></div>';
    html += '</div>';
    
    if (expenseItems.length === 0) {
        html += '<div class="empty-state"><div style="font-size:48px;margin-bottom:10px;">📭</div><p>لا توجد بيانات للمصروفات</p></div>';
    } else {
        html += '<div class="report-table-wrapper"><table class="report-table"><thead><tr><th>#</th><th>نوع المصروف</th><th>عدد البنود</th><th>إجمالي المبلغ</th></tr></thead><tbody>';
        expenseItems.forEach(function(e, i) {
            html += '<tr><td>' + (i + 1) + '</td><td class="col-expense">' + e.icon + ' ' + e.name + '</td><td class="col-count">' + e.count + '</td><td class="col-amount">' + e.amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</td></tr>';
        });
        html += '</tbody></table></div>';
    }
    
    html += '<div class="report-footer"><span><span class="company">منظومة إنجاز المالية</span></span><span>© ' + new Date().getFullYear() + ' - جميع الحقوق محفوظة</span></div>';
    html += '<button class="print-btn no-print" onclick="window.print();setTimeout(function(){window.close();},500);">🖨️ طباعة التقرير</button>';
    html += '<script>setTimeout(function(){window.print();setTimeout(function(){window.close();},500);},400);<\/script>';
    html += '</body></html>';
    
    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
}

// ============================================
// مفاتيح التحكم
// ============================================
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
        closeProjectModal();
        closeExpenseModal();
    }
    if (e.key === 'Enter' && document.activeElement?.id === 'global-search-admin') {
        e.preventDefault();
        if (currentAllData) applyFilters();
        else loadReport();
    }
});

document.querySelectorAll('.filter-modal').forEach(function(modal) {
    modal.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('active');
    });
});
</script>
@endsection