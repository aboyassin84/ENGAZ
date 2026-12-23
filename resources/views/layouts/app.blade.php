<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <!-- نسخة جديدة من manifest لمنع الكاش -->
<link rel="manifest" href="{{ asset('manifest.json') }}?v={{ time() }}">
<meta name="theme-color" content="#0a1c33">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>@hasSection('title')@yield('title') — @endif منظومة إنجاز المالية</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            padding-bottom: 65px;
        }
        
        @media (min-width: 768px) {
            body {
                padding-bottom: 0;
            }
        }
        
        button, a {
            cursor: pointer;
        }
        
        select.searchable-select + .select2-container {
            width: 100% !important;
            max-width: 100%;
        }
        select.searchable-select + .select2-container .select2-selection--single {
            min-height: 48px;
            height: auto;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            background: #fff;
            display: flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
        }
        select.searchable-select + .select2-container .select2-selection__rendered {
            line-height: 1.5;
            color: #1f2937;
            font-size: 16px;
            padding-right: 0;
            padding-left: 1.6rem;
            width: 100%;
        }
        select.searchable-select + .select2-container .select2-selection__arrow {
            height: 100%;
            left: 8px;
            right: auto;
        }
        .select2-container--open {
            z-index: 100000;
        }
        .select2-dropdown {
            border-radius: 0.75rem;
            border-color: #e5e7eb;
            overflow: hidden;
            z-index: 100000;
        }
        .select2-search--dropdown {
            padding: 8px;
        }
        .select2-search__field {
            font-size: 16px !important;
            border-radius: 0.5rem !important;
            direction: rtl;
            text-align: right;
            min-height: 40px;
        }
        .select2-results__option {
            font-size: 15px;
            padding: 10px 12px;
        }
        @media (max-width: 768px) {
            .select2-results__options {
                max-height: 220px;
            }
        }

        #search-results {
            position: fixed;
            top: 70px;
            left: 10px;
            right: 10px;
            z-index: 1000;
        }
        
        @media (min-width: 768px) {
            #search-results {
                left: auto;
                right: auto;
                max-width: 500px;
                margin: 0 auto;
            }
        }
    </style>
@include('layouts.theme')
@include('layouts.touch')
{{-- بعد ستايل المنظومة: كلاسات مثل md:hidden لازم تغلب .nav-link --}}
<link rel="stylesheet" href="{{ asset('css/tailwind.css') }}?v={{ @filemtime(public_path('css/tailwind.css')) }}">
</head>
<body>

{{-- ========== هنا استدعاء النافبار ========== --}}
<script>window.ENGAZ_PRINT = @json(['logo' => asset('Enjaz-192.png'), 'user' => auth()->user()?->name_ar ?: auth()->user()?->name]);</script>
<script src="{{ asset('js/ingaz-print.js') }}?v={{ @filemtime(public_path('js/ingaz-print.js')) }}"></script>
@include('layouts.navbar')
{{-- شريط التنبيه بحالة التقمص --}}
@if(session()->has('impersonate_original_user_id'))
<div id="impersonateBanner" 
     class="fixed bottom-0 left-0 right-0 bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-4 py-3 shadow-xl z-50 flex justify-between items-center"
     style="animation: slideUp 0.3s ease-out;">
    <div class="flex items-center gap-3">
        <span class="text-2xl">🔑</span>
        <div>
            <p class="font-bold text-sm">
                ⚠️ أنت تتقمص حساب: 
                @php
                    $targetUser = \App\Models\User::find(session('impersonate_target_user_id'));
                @endphp
                {{ $targetUser ? $targetUser->name : 'مستخدم غير معروف' }}
            </p>
            <p class="text-xs text-blue-200">
                جميع العمليات تسجل باسم المستخدم المتقمص
            </p>
        </div>
    </div>
    
    <div class="flex items-center gap-3">
        <a href="{{ route('impersonate.stop') }}" 
           class="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm font-bold transition flex items-center gap-2 active:scale-95"
           onclick="event.preventDefault(); if(confirm('هل أنت متأكد من إنهاء التقمص والعودة لحسابك؟')) document.getElementById('stop-impersonate-form').submit();">
            🚪 إنهاء التقمص
        </a>
        
        <form id="stop-impersonate-form" action="{{ route('impersonate.stop') }}" method="POST" class="hidden">
            @csrf
        </form>
    </div>
</div>

<style>
@keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}
#impersonateBanner {
    animation: slideUp 0.3s ease-out;
}
</style>
@endif
{{-- مكان عرض نتائج البحث --}}
<div id="search-results" style="display: none;"></div>

{{-- المحتوى الرئيسي --}}
<main class="container mx-auto px-3 py-4">
    @foreach(['success' => ['ok', 'check'], 'error' => ['bad', 'alert'], 'warning' => ['warn', 'alert'], 'info' => ['warn', 'alert']] as $key => [$tone, $icon])
        @if(session($key))
        <div class="flash {{ $tone }}" role="status">
            @include('layouts.icon', ['name' => $icon])
            <span>{{ session($key) }}</span>
            <button type="button" aria-label="إغلاق" onclick="this.parentNode.remove()">@include('layouts.icon', ['name' => 'close', 'class' => 'w-4 h-4'])</button>
        </div>
        @endif
    @endforeach

    {{-- هنا محتوى الصفحة الموروثة --}}
    @yield('content')
</main>

@include('layouts.footer')

<script>
let deferredPrompt;

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    const installBtn = document.getElementById('installPWAButton');
    if (installBtn) installBtn.style.display = 'block';
});

document.getElementById('installPWAButton')?.addEventListener('click', async () => {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        deferredPrompt = null;
        document.getElementById('installPWAButton').style.display = 'none';
    }
});

// تسجيل Service Worker يدويًا
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(() => {});
    });
}

</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
function refreshSearchSelect(select) {
    if (!select || !window.jQuery || !jQuery.fn.select2) return;
    var $select = jQuery(select);
    if ($select.data('select2')) {
        $select.trigger('change.select2');
    }
}

// نوافذ وتنبيهات الصفحات المكتوبة بأسماء Bootstrap
document.addEventListener('click', function (e) {
    var open = e.target.closest('[data-bs-toggle="modal"]');
    if (open) {
        var target = document.querySelector(open.getAttribute('data-bs-target') || open.getAttribute('href'));
        if (target) { e.preventDefault(); target.classList.add('show'); }
        return;
    }
    var close = e.target.closest('[data-bs-dismiss]');
    if (close) {
        if (close.getAttribute('data-bs-dismiss') === 'alert') close.closest('.alert').remove();
        else close.closest('.modal').classList.remove('show');
    }
});

function initSearchableSelects() {
    if (!window.jQuery || !jQuery.fn.select2) return;
    jQuery('select.searchable-select').each(function () {
        var $select = jQuery(this);
        if ($select.data('select2')) return;
        var parent = this.getAttribute('data-dropdown-parent');
        $select.select2({
            dir: 'rtl',
            width: '100%',
            dropdownParent: parent ? jQuery(parent) : jQuery(document.body),
            minimumResultsForSearch: 0,
            language: {
                noResults: function () { return 'لا توجد نتائج'; },
                searching: function () { return 'جاري البحث...'; }
            }
        });
    });
}

jQuery(document).on('select2:open', function () {
    if (window.innerWidth < 768) return;
    setTimeout(function () {
        var field = document.querySelector('.select2-container--open .select2-search__field');
        if (field) field.focus();
    }, 50);
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSearchableSelects);
} else {
    initSearchableSelects();
}

</script>

</body>
</html>