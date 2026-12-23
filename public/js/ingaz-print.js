/*
 * قالب الطباعة الموحد لكل تقارير المنظومة.
 *
 * EngazPrint.open({
 *   title, fileName, landscape,
 *   meta:     [['الفترة', '...'], ...],
 *   stats:    [['الإجمالي', '1,000.00'], ...],
 *   sections: [{ heading, side, columns: [{ label, w, type }], rows: [[خلية, ...]], total: [خلية, ...] }],
 * })
 * الخلية نص، أو { t: النص, s: سطر صغير تحته }. أنواع الأعمدة: text / center / amount.
 *
 * التقسيم إلى صفحات يتم هنا وليس في المتصفح، ليكون "صفحة 2 من 5" صحيحاً في كل المتصفحات.
 */
(function () {
    'use strict';

    var NAME = 'منظومة إنجاز المالية';
    var TAGLINE = 'إدارة العهد والمصروفات';
    var FONT = 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap';

    function css(landscape) {
        var w = landscape ? 297 : 210, h = landscape ? 210 : 297;
        return '@page{size:A4 ' + (landscape ? 'landscape' : 'portrait') + ';margin:0}' +
            '*{margin:0;padding:0;box-sizing:border-box}' +
            'body{font-family:Cairo,"Segoe UI",Tahoma,Arial,sans-serif;font-size:11.5px;line-height:1.6;color:#0f1f33;background:#dfe5ec;font-variant-numeric:tabular-nums;-webkit-print-color-adjust:exact;print-color-adjust:exact}' +
            '.bar{position:sticky;top:0;z-index:2;display:flex;justify-content:center;gap:10px;padding:12px;background:#0a1c33}' +
            '.bar button{padding:8px 26px;border:0;border-radius:9px;font:700 14px Cairo,Tahoma,sans-serif;cursor:pointer;background:#d9b768;color:#0a1c33}' +
            '.bar button+button{background:#24405f;color:#fff}' +
            '.sheet{position:relative;display:flex;flex-direction:column;width:' + w + 'mm;min-height:' + (h - 1) + 'mm;margin:14px auto;padding:10mm 11mm 7mm;background:#fff;box-shadow:0 8px 26px -12px rgba(10,28,51,.5)}' +
            '.sheet::before{content:"";position:absolute;inset:0 0 auto;height:4px;background:linear-gradient(90deg,#0a1c33,#d9b768,#0a1c33)}' +
            'main{flex:1}' +
            '.head{display:flex;align-items:center;justify-content:space-between;gap:20px;padding-bottom:10px;border-bottom:1.5px solid #d9b768}' +
            '.brand{display:flex;align-items:center;gap:12px}' +
            '.brand img{width:54px;height:54px;border-radius:12px}' +
            '.brand strong{display:block;font-size:18px;font-weight:800;line-height:1.5;color:#0a1c33}' +
            '.brand span,.doc span{display:block;font-size:11px;color:#5d6b7e}' +
            '.doc{text-align:left}.doc h1{font-size:18px;font-weight:800;line-height:1.5;color:#0a1c33}' +
            '.again{display:flex;justify-content:space-between;gap:20px;margin-bottom:8px;padding-bottom:6px;border-bottom:1px solid #d9b768;font-size:11px;color:#5d6b7e}' +
            '.again strong{color:#0a1c33}' +
            '.meta{display:grid;gap:2px;padding:10px 0 0}' +
            '.meta div{display:flex;gap:10px}.meta b{flex:none;width:88px;font-weight:600;color:#5d6b7e}.meta span{font-weight:600}' +
            '.stats{display:flex;margin:12px 0;border:1px solid #cfd8e3;border-radius:8px}' +
            '.stats div{flex:1;padding:8px 14px}.stats div+div{border-right:1px solid #cfd8e3}' +
            '.stats span{display:block;font-size:11px;color:#5d6b7e}.stats strong{font-size:17px;font-weight:800;line-height:1.5;color:#0a1c33;white-space:nowrap}' +
            '.sec{display:flex;justify-content:space-between;gap:16px;padding:8px 0 5px;font-size:14px;font-weight:800;color:#0a1c33}' +
            'table{width:100%;border-collapse:separate;border-spacing:0;table-layout:fixed}' +
            'th{padding:6px 7px;background:#edf1f6;border-top:1px solid #0a1c33;border-bottom:1px solid #0a1c33;font-size:11px;font-weight:700;text-align:right;color:#0a1c33}' +
            'td{padding:3.5px 7px;line-height:1.55;border-bottom:1px solid #e1e7ee;vertical-align:top;text-align:right;overflow-wrap:anywhere}' +
            'td small{display:block;font-size:10.5px;line-height:1.5;color:#5d6b7e}' +
            '.center{text-align:center}td.center{white-space:nowrap}' +
            'td.amount{font-weight:700;white-space:nowrap}td.amount small{font-weight:400}' +
            '.total td{padding:8px 7px;background:#f7f1e1;border-top:1.5px solid #0a1c33;border-bottom:3px double #0a1c33;font-size:13px;font-weight:800;color:#0a1c33}' +
            '.none{padding:40px 0;text-align:center;color:#5d6b7e}' +
            '.signs{display:flex;gap:36px;padding:26px 0 4px}' +
            '.signs div{flex:1;font-weight:700;color:#0a1c33}.signs i{display:block;margin-top:32px;border-top:1px dotted #5d6b7e;padding-top:4px;font-style:normal;font-weight:400;font-size:10.5px;color:#5d6b7e}' +
            '.foot{display:flex;justify-content:space-between;gap:20px;margin-top:8px;padding-top:6px;border-top:1px solid #cfd8e3;font-size:10.5px;color:#5d6b7e}' +
            '@media print{body{background:#fff}.bar{display:none}.sheet{margin:0;box-shadow:none;break-after:page}.sheet:last-child{break-after:auto}tr{break-inside:avoid}}';
    }

    // العناوين القديمة في الصفحات تبدأ برموز تعبيرية، ولا مكان لها في مستند مالي
    function clean(value) {
        return String(value == null ? '' : value)
            .replace(/[\p{Extended_Pictographic}\uFE0F]/gu, '').replace(/\s+/g, ' ').trim();
    }

    function money(value) {
        return (Number(value) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function number(value) {
        return parseFloat(String(value == null ? '' : value).replace(/,/g, '')) || 0;
    }

    function period(from, to) {
        // عزل الاتجاه: بدونه تظهر 2026-01-31 معكوسة داخل الجملة العربية
        if (from) from = '\u2066' + from + '\u2069';
        if (to) to = '\u2066' + to + '\u2069';
        if (from && to) return 'من ' + from + ' إلى ' + to;
        if (from) return 'من ' + from;
        if (to) return 'حتى ' + to;
        return 'كل الفترات';
    }

    function build(d, o) {
        var settings = window.ENGAZ_PRINT || {};
        var now = new Date();
        var stamp = now.toLocaleDateString('ar-EG-u-nu-latn', { year: 'numeric', month: 'long', day: 'numeric' }) +
            ' - ' + now.toLocaleTimeString('ar-EG-u-nu-latn', { hour: '2-digit', minute: '2-digit' });
        var title = clean(o.title);
        var sheets = [], main, left;

        function el(tag, cls, text) {
            var node = d.createElement(tag);
            if (cls) node.className = cls;
            if (text != null) node.textContent = text;
            return node;
        }
        function add(parent, tag, cls, text) { return parent.appendChild(el(tag, cls, text)); }
        function height(node) { return node.getBoundingClientRect().height; }

        function firstHead(sheet) {
            var head = add(sheet, 'header', 'head');
            var brand = add(head, 'div', 'brand');
            if (settings.logo) { var img = add(brand, 'img'); img.alt = ''; img.src = settings.logo; }
            var names = add(brand, 'div');
            add(names, 'strong', '', NAME);
            add(names, 'span', '', TAGLINE);
            var doc = add(head, 'div', 'doc');
            add(doc, 'h1', '', title);
            add(doc, 'span', '', stamp);

            var meta = (o.meta || []).filter(function (m) { return m && clean(m[1]); });
            if (meta.length) {
                var list = add(sheet, 'div', 'meta');
                meta.forEach(function (m) {
                    var line = add(list, 'div');
                    add(line, 'b', '', m[0]);
                    add(line, 'span', '', clean(m[1]));
                });
            }
            if (o.stats && o.stats.length) {
                var stats = add(sheet, 'div', 'stats');
                o.stats.forEach(function (s) {
                    var box = add(stats, 'div');
                    add(box, 'span', '', s[0]);
                    add(box, 'strong', '', s[1]);
                });
            }
        }

        function newSheet() {
            var sheet = add(d.body, 'section', 'sheet');
            if (!sheets.length) firstHead(sheet);
            else {
                var again = add(sheet, 'div', 'again');
                add(again, 'strong', '', NAME);
                add(again, 'span', '', title);
            }
            main = add(sheet, 'main');
            var foot = add(sheet, 'footer', 'foot');
            add(foot, 'span', '', settings.user ? 'طُبع بواسطة: ' + settings.user : NAME);
            add(foot, 'span', 'no', 'صفحة 1 من 1');
            sheets.push(sheet);
            left = height(main) - 1;
        }

        function fillRow(row, cells, columns, tag) {
            columns.forEach(function (c, i) {
                var value = cells[i];
                var cell = add(row, tag, c.type || 'text');
                if (value && typeof value === 'object') {
                    cell.textContent = value.t;
                    if (value.s) add(cell, 'small', '', value.s);
                } else cell.textContent = value == null ? '' : value;
            });
            return row;
        }

        function table(section) {
            var t = el('table'), group = add(t, 'colgroup');
            var sum = section.columns.reduce(function (n, c) { return n + c.w; }, 0);
            section.columns.forEach(function (c) { add(group, 'col').style.width = (c.w / sum * 100) + '%'; });
            fillRow(add(add(t, 'thead'), 'tr'), section.columns.map(function (c) { return c.label; }), section.columns, 'th');
            add(t, 'tbody');
            return t;
        }

        function heading(section) {
            var h = el('div', 'sec');
            add(h, 'span', '', clean(section.heading));
            if (section.side) add(h, 'span', '', section.side);
            return h;
        }

        function signatures() {
            var box = el('div', 'signs');
            ['المُعِد', 'المراجع', 'الاعتماد'].forEach(function (role) {
                add(add(box, 'div', '', role), 'i', '', 'الاسم والتوقيع والتاريخ');
            });
            return box;
        }

        newSheet();
        var signs = main.appendChild(signatures());
        var signsHeight = height(signs);
        signs.remove();

        var sections = (o.sections || []).filter(function (s) { return s.rows.length; });
        if (!sections.length) add(main, 'p', 'none', 'لا توجد بيانات لهذا التقرير');

        sections.forEach(function (section, index) {
            var isLast = index === sections.length - 1;

            // قياس كل الصفوف مرة واحدة ثم توزيعها على الصفحات
            var probe = main.appendChild(table(section)), body = probe.tBodies[0];
            var rows = section.rows.map(function (cells) { return fillRow(add(body, 'tr'), cells, section.columns, 'td'); });
            var total = section.total ? fillRow(add(body, 'tr', 'total'), section.total, section.columns, 'td') : null;
            var title = section.heading ? main.appendChild(heading(section)) : null;
            var headHeight = height(probe.tHead), titleHeight = title ? height(title) : 0;
            var heights = rows.map(height), totalHeight = total ? height(total) : 0;
            probe.remove();
            if (title) title.remove();

            // آخر صف يبقى مع الإجمالي والتوقيعات، فلا تنفرد التوقيعات بصفحة
            var tail = totalHeight + (isLast ? signsHeight : 0);
            function need(i) { return heights[i] + (i === rows.length - 1 ? tail : 0); }

            if (main.childElementCount && left < titleHeight + headHeight + need(0)) newSheet();
            if (title) { main.appendChild(title); left -= titleHeight; }
            var current = main.appendChild(table(section));
            left -= headHeight;

            rows.forEach(function (row, i) {
                if (left < need(i) && current.tBodies[0].rows.length) {
                    newSheet();
                    current = main.appendChild(table(section));
                    left -= headHeight;
                }
                current.tBodies[0].appendChild(row);
                left -= heights[i];
            });
            if (total) { current.tBodies[0].appendChild(total); left -= totalHeight; }
            if (!isLast) { add(main, 'div').style.height = '12px'; left -= 12; }
        });

        main.appendChild(signs);
        sheets.forEach(function (sheet, i) {
            sheet.querySelector('.no').textContent = 'صفحة ' + (i + 1) + ' من ' + sheets.length;
        });
        return sheets.length;
    }

    function wait(promise, ms) {
        return Promise.race([promise.catch(function () {}), new Promise(function (done) { setTimeout(done, ms); })]);
    }

    function loaded(node) {
        return new Promise(function (done) { node.onload = node.onerror = done; });
    }

    async function open(options) {
        var w = window.open('', '_blank', 'width=1200,height=820,scrollbars=yes,resizable=yes');
        var popup = !!w;
        if (!popup) {
            // النافذة المنبثقة محظورة: نطبع من إطار مخفي
            document.querySelectorAll('iframe.engaz-print').forEach(function (f) { f.remove(); });
            var frame = document.createElement('iframe');
            frame.className = 'engaz-print';
            frame.style.cssText = 'position:fixed;top:0;left:-20000px;width:1200px;height:820px;border:0';
            document.body.appendChild(frame);
            w = frame.contentWindow;
        }

        var d = w.document;
        d.open();
        d.write('<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="UTF-8">' +
            '<meta name="viewport" content="width=' + (options.landscape ? 1160 : 830) + '"></head><body></body></html>');
        d.close();
        d.title = clean(options.fileName || options.title);

        var style = d.createElement('style');
        style.textContent = css(options.landscape);
        d.head.appendChild(style);
        var font = d.createElement('link');
        font.rel = 'stylesheet';
        font.href = FONT;
        var fontReady = loaded(font);
        d.head.appendChild(font);

        // القياس يعتمد على الخط، فننتظره (وإن لم يتوفر الإنترنت نكمل بخط الجهاز)
        await wait(fontReady.then(function () {
            return Promise.all([400, 600, 700, 800].map(function (n) { return d.fonts.load(n + ' 12px Cairo', 'أ1'); }));
        }), 3000);

        if (popup) {
            var bar = d.createElement('div');
            bar.className = 'bar';
            [['طباعة', function () { w.print(); }], ['إغلاق', function () { w.close(); }]].forEach(function (b) {
                var button = d.createElement('button');
                button.type = 'button';
                button.textContent = b[0];
                button.onclick = b[1];
                bar.appendChild(button);
            });
            d.body.appendChild(bar);
        }

        var pages = build(d, options);
        var logo = d.querySelector('.brand img');
        if (logo && !logo.complete) await wait(loaded(logo), 2000);

        if ((window.ENGAZ_PRINT || {}).auto !== false) {
            w.focus();
            w.print();
        }
        return pages;
    }

    window.EngazPrint = { open: open, money: money, number: number, period: period, clean: clean };
})();
