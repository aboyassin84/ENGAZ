{{-- رأس موحد للصفحات: icon + title + text --}}
<header class="ledger-hero page-head">
    <span class="ph-ic">@include('layouts.icon', ['name' => $icon, 'class' => 'w-6 h-6'])</span>
    <div>
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
    </div>
</header>
