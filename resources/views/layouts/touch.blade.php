{{-- إحساس الاستخدام: الحقول والقوائم والأزرار والنوافذ --}}
<style>
    /* ---------- الحقول: خط ذهبي ينمو تحت الحقل النشط ---------- */
    main :is(input:not([type=checkbox], [type=radio], [type=file], [type=hidden], .bg-transparent, .border-0, .border-none), select, textarea) {
        background-color: var(--field);
        background-image: linear-gradient(var(--gold), var(--gold));
        background-repeat: no-repeat;
        background-position: 50% 100%;
        background-size: 0 2px;
        border: 1.5px solid var(--line);
        border-radius: 12px;
        color: var(--ink);
        transition: background-size .32s cubic-bezier(.22, 1, .36, 1), background-color .2s, border-color .2s, box-shadow .2s;
    }
    main :is(input:not([type=checkbox], [type=radio], [type=file], .bg-transparent, .border-0, .border-none), select, textarea):hover { border-color: #b9c8d9; }
    main :is(input:not([type=checkbox], [type=radio], [type=file], .bg-transparent, .border-0, .border-none), select, textarea):focus {
        outline: 0;
        background-color: #fff;
        background-size: 100% 2px;
        border-color: var(--navy-2);
        box-shadow: 0 0 0 4px rgba(20, 54, 92, .1);
    }
    main :is(input, textarea)::placeholder { color: #8493a6; }
    main input[type=number] { appearance: textfield; -moz-appearance: textfield; }
    main input[type=number]::-webkit-inner-spin-button { display: none; }
    main div:has(> :is(input, select, textarea):focus) > label { color: var(--navy-2); }

    /* القائمة العادية: سهم واحد بنفس الشكل في كل الصفحات */
    main select:not([multiple]) {
        appearance: none; -webkit-appearance: none;
        padding-left: 38px; cursor: pointer;
        background-image: linear-gradient(var(--gold), var(--gold)), url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2314365c' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9.500l6 6 6-6'/%3E%3C/svg%3E");
        background-position: 50% 100%, 12px 50%;
        background-size: 0 2px, 17px 17px;
    }
    main select:not([multiple]):focus { background-size: 100% 2px, 17px 17px; }

    /* القائمة القابلة للبحث */
    body select.searchable-select + .select2-container .select2-selection--single { min-height: 54px; background: var(--field); border: 1.5px solid var(--line); border-radius: 12px !important; transition: border-color .2s, background .2s, box-shadow .2s; }
    body select.searchable-select + .select2-container .select2-selection--single:hover { border-color: #b9c8d9; }
    body select.searchable-select + .select2-container--open .select2-selection--single,
    body select.searchable-select + .select2-container--focus .select2-selection--single { background: #fff; border-color: var(--navy-2); box-shadow: 0 0 0 4px rgba(20, 54, 92, .1); outline: 0; }
    body .select2-container--default .select2-selection--single .select2-selection__arrow b { border: 0 solid var(--navy-2) !important; border-width: 0 0 2px 2px !important; width: 9px; height: 9px; margin: -7px 0 0 -5px; transform: rotate(-45deg); transition: transform .25s, margin .25s; }
    body .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b { margin-top: -2px; transform: rotate(135deg); }
    body .select2-container--open .select2-dropdown { border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 22px 46px -18px rgba(10, 28, 51, .45); animation: dropIn .22s cubic-bezier(.22, 1, .36, 1); }
    body .select2-container--open .select2-dropdown--below { margin-top: 6px; transform-origin: top; }
    body .select2-container--open .select2-dropdown--above { margin-top: -6px; transform-origin: bottom; }
    @keyframes dropIn { from { opacity: 0; transform: scaleY(.85); } }
    body .select2-results__option { margin: 2px 6px; padding: 10px 12px; border-radius: 9px; transition: background .12s; }
    body .select2-container--default .select2-results__option--highlighted[aria-selected] { background: #eaf0f6; color: var(--navy); box-shadow: inset -3px 0 0 var(--gold); }
    body .select2-container--default .select2-results__option[aria-selected=true] { background: var(--navy); color: #fff; font-weight: 700; }

    /* علامات الاختيار */
    main input[type=checkbox] {
        appearance: none; -webkit-appearance: none; flex: none;
        width: 21px; height: 21px; margin: 0; cursor: pointer;
        border: 2px solid #a9b8c9; border-radius: 7px; background: #fff center / 0 no-repeat;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12.500l4.500 4.500L19 7.500'/%3E%3C/svg%3E");
        transition: background-color .18s, border-color .18s, background-size .25s cubic-bezier(.3, 1.700, .5, 1);
    }
    main input[type=checkbox]:checked { background-color: var(--navy-2); border-color: var(--navy-2); background-size: 15px; }
    main label:has(> input[type=checkbox]:checked) { background-color: #eef3f8; }
    main :is(#isDollarCheckbox, #isPersonalCheckbox, .switch) {
        width: 42px; height: 24px; border: 0; border-radius: 99px; background-color: #c3ceda;
        background-image: radial-gradient(circle, #fff 8.500px, transparent 9px);
        background-size: 24px 24px; background-position: 100% 50%;
        transition: background-color .2s, background-position .28s cubic-bezier(.3, 1.500, .5, 1);
    }
    main :is(#isDollarCheckbox, #isPersonalCheckbox, .switch):checked { background-color: var(--green); background-size: 24px 24px; background-position: 0 50%; }
    main input[type=file]::file-selector-button { margin-left: 12px; padding: 8px 16px; border: 0; border-radius: 9px; background: var(--navy); color: #fff; font: inherit; font-weight: 700; cursor: pointer; }

    /* ---------- الأزرار: ترتفع عند المرور، وتنضغط فعلاً عند اللمس ---------- */
    main :is(button, .btn, a[class*="rounded-xl"], a[class*="rounded-2xl"]) { transition: scale .16s, translate .2s, filter .2s, box-shadow .2s, background-color .2s, color .2s, transform .3s; }
    main :is(button, .btn, a[class*="rounded-xl"], a[class*="rounded-2xl"]):active { scale: .97; translate: 0 1px; }
    main :is(button, a):is([class*="bg-gradient-to"], .bg-indigo-600, .bg-blue-500, .btn-primary, .btn-success, .btn-danger, .pm-gold):not(.absolute, .fixed) {
        position: relative; overflow: hidden;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .25), inset 0 -2px 0 rgba(10, 28, 51, .18), 0 8px 18px -10px rgba(10, 28, 51, .65);
    }
    main :is(button, a):is([class*="bg-gradient-to"], .bg-indigo-600, .bg-blue-500, .btn-primary, .btn-success, .btn-danger, .pm-gold):not(.absolute, .fixed)::after {
        content: ''; position: absolute; inset: 0; pointer-events: none; translate: 110%;
        background: linear-gradient(100deg, transparent 35%, rgba(255, 255, 255, .3) 50%, transparent 65%);
    }
    @media (hover: hover) {
        main :is(button, a):is([class*="bg-gradient-to"], .bg-indigo-600, .bg-blue-500, .btn-primary, .btn-success, .btn-danger, .pm-gold):not(.absolute, .fixed, :disabled):hover { translate: 0 -2px; box-shadow: inset 0 1px 0 rgba(255, 255, 255, .3), inset 0 -2px 0 rgba(10, 28, 51, .18), 0 14px 24px -12px rgba(10, 28, 51, .7); }
        main :is(button, a):is([class*="bg-gradient-to"], .bg-indigo-600, .bg-blue-500, .btn-primary, .btn-success, .btn-danger, .pm-gold):not(.absolute, .fixed, :disabled):hover::after { translate: -110%; transition: translate .7s; }
    }
    main button:disabled { cursor: not-allowed; filter: grayscale(.4); }

    /* الزر أثناء الحفظ */
    body .is-busy { position: relative; color: transparent !important; pointer-events: none; }
    body .is-busy > * { opacity: 0; }
    body .is-busy::before { content: ''; position: absolute; top: 50%; left: 50%; width: 20px; height: 20px; margin: -10px; border: 2.500px solid var(--gold); border-top-color: transparent; border-radius: 50%; animation: busy .7s linear infinite; }
    @keyframes busy { to { transform: rotate(360deg); } }

    /* ---------- النوافذ ---------- */
    body .fx > :first-child { animation: none; }
    body .fx-sheet { align-items: center; justify-content: center; }
    @media (min-width: 640px) {
        body .fx-sheet > :first-child { position: relative; inset: auto; width: min(560px, 92vw); border-radius: 22px; }
    }
    @media (max-width: 639px) {
        body .fx:not(.fx-image) { align-items: flex-end; padding: 0; }
        body .fx:not(.fx-image) > :first-child { position: relative; inset: auto; width: 100%; max-width: none; max-height: 92dvh; margin: 0; border-radius: 24px 24px 0 0; overflow-y: auto; padding-bottom: env(safe-area-inset-bottom); }
        body .fx:not(.fx-image) > :first-child::before { content: ''; position: absolute; z-index: 5; top: 7px; left: 50%; width: 42px; height: 4px; margin-left: -21px; border-radius: 9px; background: rgba(150, 165, 185, .7); }
    }

    /* زر الحفظ ظاهر دائماً على الموبايل */
    @media (max-width: 639px) {
        main #transactionForm > div:last-child { position: sticky; bottom: -20px; z-index: 3; margin: 0 -20px -20px; padding: 12px 20px 16px; background: #fff; }
    }

    /* رسائل التأكيد */
    body .swal2-popup.swal2-modal { border-radius: 22px; font-family: inherit; color: var(--ink); }
    body .swal2-popup .swal2-styled { border-radius: 12px; font-weight: 700; }
</style>
<script>
(function () {
    var calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var tap = null;
    document.addEventListener('pointerdown', function (e) { tap = { x: e.clientX, y: e.clientY, at: Date.now() }; }, true);

    function shown(el) { return getComputedStyle(el).display !== 'none'; }
    function isSheet(el) { return innerWidth < 640 && !el.classList.contains('fx-image'); }

    // النافذة تخرج من الزر الذي ضغطته، وترجع إليه عند الإغلاق
    function away(el, panel) {
        if (isSheet(el)) return 'translateY(100%)';
        if (!el._from) return 'translateY(24px) scale(.94)';
        var r = panel.getBoundingClientRect();
        return 'translate(' + (el._from.x - r.left - r.width / 2) + 'px,' + (el._from.y - r.top - r.height / 2) + 'px) scale(.12)';
    }

    function opened(el) {
        var panel = el.firstElementChild;
        el._from = tap && Date.now() - tap.at < 4000 ? tap : null;
        if (calm || !panel) return;
        el.animate([{ backgroundColor: 'transparent', backdropFilter: 'blur(0)' }, {}], { duration: 260, easing: 'ease-out' });
        var motion = panel.animate([{ opacity: isSheet(el) ? 1 : 0, transform: away(el, panel) }, { opacity: 1, offset: .4 }, { opacity: 1, transform: 'none' }],
            { duration: 420, easing: 'cubic-bezier(.2, 1.080, .3, 1)' });
        // قائمة فُتحت أثناء الحركة تُعاد إلى مكانها تحت الحقل
        motion.onfinish = function () { if (window.jQuery) jQuery(window).trigger('resize'); };
        Array.prototype.slice.call(panel.querySelectorAll('form > div'), 0, 10).forEach(function (row, i) {
            row.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }],
                { duration: 300, delay: 130 + i * 35, easing: 'ease-out', fill: 'backwards' });
        });
    }

    // الصفحات تخفي النافذة فوراً، فالحركة تتم على نسخة مؤقتة دون لمس الأصل
    function closed(el) {
        if (calm || !el.firstElementChild) return;
        var ghost = el.cloneNode(true), selects = el.querySelectorAll('select');
        ghost.querySelectorAll('select').forEach(function (s, i) { s.value = selects[i].value; });
        [ghost].concat(Array.from(ghost.querySelectorAll('[id], [name]'))).forEach(function (n) { n.removeAttribute('id'); n.removeAttribute('name'); });
        ghost.removeAttribute('onclick');
        ghost.setAttribute('aria-hidden', 'true');
        ghost.inert = true;
        ghost.style.setProperty('display', 'flex', 'important');
        ghost.style.pointerEvents = 'none';
        el.after(ghost);
        var panel = ghost.firstElementChild, end = { duration: 210, easing: 'cubic-bezier(.5, 0, .8, .4)', fill: 'forwards' };
        panel.animate([{ opacity: 1, transform: 'none' }, { opacity: isSheet(el) ? 1 : 0, transform: away(el, panel) }], end);
        ghost.animate([{}, { backgroundColor: 'transparent', backdropFilter: 'blur(0)' }], end);
        setTimeout(function () { ghost.remove(); }, 210);
    }

    document.addEventListener('DOMContentLoaded', function () {
        var watcher = new MutationObserver(function (list) {
            new Set(list.map(function (m) { return m.target; })).forEach(function (el) {
                var now = shown(el);
                if (now === el._open) return;
                el._open = now;
                now ? opened(el) : closed(el);
            });
        });
        document.querySelectorAll('main div[id$="Modal"], main .filter-modal, main .modal').forEach(function (el) {
            el.classList.add('fx');
            if (/^(image|gallery)Modal$/.test(el.id)) el.classList.add('fx-image');
            if (el.id === 'projectsModal') el.classList.add('fx-sheet');
            el._open = shown(el);
            watcher.observe(el, { attributes: true, attributeFilter: ['class', 'style'] });
        });
    });

    // الحفظ: الزر يوضح أنه يعمل، والضغط مرتين لا يسجل مرتين
    document.addEventListener('submit', function (e) {
        if (e.target._sent) { e.preventDefault(); return; }
        setTimeout(function () {
            var form = e.target, button = e.submitter || form.querySelector('[type=submit]');
            if (e.defaultPrevented || form.target === '_blank') return;
            form._sent = true;
            if (button) button.classList.add('is-busy');
            setTimeout(function () { form._sent = false; if (button) button.classList.remove('is-busy'); }, 20000);
        });
    });
    addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('form').forEach(function (f) { f._sent = false; });
        document.querySelectorAll('.is-busy').forEach(function (b) { b.classList.remove('is-busy'); });
    });
})();
</script>
