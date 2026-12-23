window.INGAZ_PRINT_CSS = `
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Cairo','Segoe UI',Tahoma,Arial,sans-serif;padding:16px;background:#fff;color:#0f172a;font-size:13px;line-height:1.6;-webkit-print-color-adjust:exact;print-color-adjust:exact}
@media print{@page{size:A4 landscape;margin:9mm}body{padding:0}.no-print{display:none!important}tr{break-inside:avoid}}
.print-header,.report-header{background:#1e3a8a;border-radius:10px;padding:16px 20px;margin-bottom:16px;color:#fff}
.print-header h1,.report-header h1,.print-title h1{font-size:20px;font-weight:800;color:#fff}
.print-header h3{font-size:16px;color:#dbeafe;margin-top:4px}
.print-header p,.report-header .subtitle{font-size:12px;color:#bfdbfe;margin:3px 0}
.stats-grid,.print-stats,.report-stats{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px}
.stat-card,.print-stat-card{flex:1;min-width:140px;border-radius:10px;padding:14px;text-align:center;background:#f8fafc;color:#1e3a8a;border:1px solid #e2e8f0}
.stat-card .label,.print-stat-info .label{font-size:11px;color:#64748b;margin-bottom:4px}
.stat-card .value,.print-stat-info .value{font-size:20px;font-weight:800;color:#1e3a8a}
table,.print-table{width:100%;border-collapse:collapse}
th{background:#1e3a8a;color:#fff;border-bottom:0;padding:10px 8px;text-align:right;font-size:11px}
td{border-bottom:1px solid #e2e8f0;padding:9px 8px;font-size:12px;vertical-align:top}
tbody tr:nth-child(even){background:#f8fafc}
.print-footer,.report-footer{margin-top:18px;padding-top:12px;border-top:1px solid #e2e8f0;text-align:center;font-size:11px;color:#64748b}
.account-owner{color:#166534;font-size:11px;font-weight:700;background:#dcfce7;padding:2px 8px;border-radius:20px}
.category-badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:10px;background:#eff6ff;color:#1e3a8a}
.print-button,.print-btn{display:inline-block;margin:0 0 14px;padding:10px 18px;border:0;border-radius:8px;background:#1d4ed8;color:#fff;font-weight:700;cursor:pointer}
`;
