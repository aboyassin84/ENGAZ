@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
@php
    $spentShare = $totalNotesAmount > 0 ? min(100, max(0, $totalExpenses / $totalNotesAmount * 100)) : 0;
    $spentLabel = number_format(floor($spentShare * 10) / 10, 1);
    $gap = round($dbRemainingSum - $totalRemaining, 2);
    $arMonths = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    $months = $monthlyStats->take(6)->reverse()->values();
    $peak = max(1, (float) $months->max('total'));
    $topAmount = max(1, (float) ($topProjects->first()->transactions_sum_amount ?? 1));
    $user = auth()->user();
@endphp 
 
<div class="dash">
    {{-- الموقف المالي في نظرة واحدة --}}
    <section class="ledger-hero dash-hero">
        <div class="dash-main">
            <p class="dash-hello"><span id="dashHello">مرحباً</span>، {{ $user->name_ar ?: $user->name }}</p>
            <p class="dash-label">{{ $showsAllUsers ? 'المتبقي لدى كل المستخدمين' : 'المتبقي في عهدتك' }}</p>
            <p class="dash-amount" dir="ltr">{{ number_format($totalRemaining, 2) }}</p>

            @if(abs($gap) < 0.01)
                <span class="dash-chip ok">@include('layouts.icon', ['name' => 'check', 'class' => 'w-4 h-4']) أرصدة الصفحات مطابقة للحركات</span>
            @else
                <span class="dash-chip warn">@include('layouts.icon', ['name' => 'alert', 'class' => 'w-4 h-4']) فرق <bdi>{{ number_format(abs($gap), 2) }}</bdi> بين أرصدة الصفحات والحركات</span>
            @endif
        </div>

        <div class="dash-ring" role="img" aria-label="صُرف {{ $spentLabel }} بالمئة">
            <svg viewBox="0 0 120 120">
                <circle cx="60" cy="60" r="52" class="track"/>
                <circle cx="60" cy="60" r="52" class="fill" pathLength="100" stroke-dasharray="{{ round($spentShare, 2) }} 100"/>
            </svg>
            <div><strong>{{ $spentLabel }}%</strong><span>صُرف</span></div>
        </div>

        <dl class="dash-figures">
            <div><dt>إجمالي العهد</dt><dd dir="ltr">{{ number_format($totalNotesAmount, 2) }}</dd></div>
            <div><dt>إجمالي المصروفات</dt><dd dir="ltr">{{ number_format($totalExpenses, 2) }}</dd></div>
            <div><dt>صفحات مفتوحة</dt><dd>{{ number_format($openNotesCount) }}</dd></div>
            <div><dt>عدد البنود</dt><dd>{{ number_format($totalTransactions) }}</dd></div>
        </dl>
    </section>

    @if($user->isAdmin())
    <nav class="dash-actions">
        <a href="{{ route('admin.users-report') }}">@include('layouts.icon', ['name' => 'report']) تقارير المستخدمين</a>
        <a href="{{ route('admin.projects.index') }}">@include('layouts.icon', ['name' => 'projects']) إدارة المشاريع</a>
        <a href="{{ route('admin.expense-types.index') }}">@include('layouts.icon', ['name' => 'tag']) التصنيفات</a>
        @if($user->id === 1)
        <a href="{{ route('admin.uncategorized.index') }}">@include('layouts.icon', ['name' => 'bolt']) التصنيف السريع</a>
        <a href="{{ route('impersonate.index') }}">@include('layouts.icon', ['name' => 'key']) الدخول باسم مستخدم</a>
        <a href="{{ route('import.show') }}">@include('layouts.icon', ['name' => 'upload']) استيراد Excel</a>
        @endif
    </nav>
    @endif

    @if($almostClosedNotes->count() > 0)
    <section class="dash-card dash-alert">
        <h2>صفحات أوشكت على الانتهاء <small>المتبقي أقل من 5,000</small></h2>
        <div class="dash-notes">
            @foreach($almostClosedNotes as $note)
            <a href="{{ route('notes.show', $note) }}">
                <span>{{ $note->title }}</span>
                <b dir="ltr">{{ number_format($note->remaining_amount, 2) }}</b>
                @include('layouts.icon', ['name' => 'chevron', 'class' => 'w-4 h-4'])
            </a>
            @endforeach
        </div>
    </section>
    @endif

    <div class="dash-cols">
        <section class="dash-card">
            <h2>أعلى المشاريع صرفاً</h2>
            @forelse($topProjects as $project)
            <div class="dash-project">
                <div><span>{{ $project->name ?? 'بدون مشروع' }}</span><b dir="ltr">{{ number_format($project->transactions_sum_amount, 2) }}</b></div>
                <i><em style="width: {{ round($project->transactions_sum_amount / $topAmount * 100, 1) }}%"></em></i>
            </div>
            @empty
            <p class="dash-empty">تظهر هنا المشاريع بعد تسجيل أول بند.</p>
            @endforelse
        </section>

        <section class="dash-card">
            <h2>المصروفات الشهرية <small>آخر 6 أشهر</small></h2>
            @if($months->isNotEmpty())
            <div class="dash-bars">
                @foreach($months as $stat)
                <div class="{{ $loop->last ? 'now' : '' }}" title="{{ number_format($stat->total, 2) }}">
                    <b dir="ltr">{{ $stat->total >= 1000000 ? number_format($stat->total / 1000000, 1).'M' : number_format($stat->total / 1000, 0).'K' }}</b>
                    <i style="height: {{ max(2, round($stat->total / $peak * 100, 1)) }}%"></i>
                    <span>{{ $arMonths[(int) substr($stat->month, 5, 2) - 1] }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="dash-empty">لا توجد مصروفات في آخر 6 أشهر.</p>
            @endif
        </section>
    </div>

    <section class="dash-card">
        <h2>آخر المعاملات <a href="{{ route('home') }}">كل الصفحات</a></h2>
        @forelse($latestTransactions as $t)
        <a class="dash-tx" href="{{ route('notes.show', $t->note_id) }}">
            <div>
                <strong>{{ $t->description }}</strong>
                <span>
                    {{ $t->project->name ?? $t->expenseType->name ?? 'غير مصنف' }}
                    · <bdi>{{ $t->date->format('Y-m-d') }}</bdi>
                    @if($showsAllUsers && $t->user) · {{ $t->user->name_ar ?: $t->user->name }} @endif
                </span>
            </div>
            <b dir="ltr">{{ number_format($t->amount, 2) }}</b>
        </a>
        @empty
        <p class="dash-empty">لا توجد معاملات بعد.</p>
        @endforelse
    </section>
</div>

<style>
    .dash { display: grid; gap: 16px; max-width: 1180px; margin: 8px auto 0; }
    .dash-hero { display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 20px 28px; padding: 28px; border-radius: 20px; color: #fff; }
    .dash-hello { font-size: 15px; font-weight: 600; color: var(--gold); }
    .dash-label { margin-top: 12px; font-size: 14px; color: #b9c7d8; }
    .dash-amount { font-size: clamp(27px, 5.4vw, 48px); font-weight: 800; line-height: 1.35; text-align: right; }
    .dash-chip { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; padding: 4px 12px; border-radius: 99px; font-size: 13px; font-weight: 600; background: rgba(255, 255, 255, .08); }
    .dash-chip.ok { color: #7fe0b3; } .dash-chip.warn { color: #f3cf7a; }
    .dash-ring { position: relative; width: clamp(104px, 15vw, 148px); aspect-ratio: 1; }
    .dash-ring svg { width: 100%; height: 100%; transform: rotate(-90deg); }
    .dash-ring circle { fill: none; stroke-width: 9; }
    .dash-ring .track { stroke: rgba(255, 255, 255, .13); }
    .dash-ring .fill { stroke: var(--gold); animation: dash-ring 1s cubic-bezier(.2, .8, .2, 1); }
    @keyframes dash-ring { from { stroke-dasharray: 0 100; } }
    .dash-ring > div { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1.3; }
    .dash-ring strong { font-size: clamp(18px, 2.6vw, 25px); font-weight: 800; }
    .dash-ring span { font-size: 13px; color: #b9c7d8; }
    .dash-figures { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(4, auto); justify-content: space-between; gap: 12px 24px; padding-top: 18px; border-top: 1px solid rgba(255, 255, 255, .14); }
    .dash-figures dt { font-size: 13px; color: #b9c7d8; }
    .dash-figures dd { font-size: 18px; font-weight: 700; text-align: right; }

    .dash-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .dash-actions a { flex: 1 1 190px; display: flex; align-items: center; justify-content: center; gap: 9px; padding: 13px; border-radius: 14px; background: #fff; border: 1px solid var(--line); font-weight: 700; font-size: 14.5px; color: var(--navy); transition: border-color .2s; }
    .dash-actions a:hover { border-color: var(--gold); }
    .dash-actions svg { color: var(--gold-ink); }

    .dash-cols { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .dash-card { min-width: 0; padding: 20px; background: #fff; border: 1px solid var(--line); border-radius: 18px; }
    .dash-card h2 { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-bottom: 14px; font-size: 16.5px; font-weight: 700; color: var(--navy); }
    .dash-card h2 small, .dash-card h2 a { font-size: 13px; font-weight: 600; color: var(--mute); }
    .dash-card h2 a:hover { color: var(--navy); text-decoration: underline; }
    .dash-empty { padding: 26px 0; text-align: center; font-size: 14px; color: var(--mute); }

    .dash-alert { border-right: 4px solid var(--gold); }
    .dash-notes { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 8px; }
    .dash-notes a { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 12px; background: #fbf7ec; font-size: 14px; }
    .dash-notes a:hover { background: #f7f0dc; }
    .dash-notes span { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 600; }
    .dash-notes b { color: var(--gold-ink); }

    .dash-project + .dash-project { margin-top: 14px; }
    .dash-project div { display: flex; justify-content: space-between; gap: 12px; font-size: 14px; }
    .dash-project span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .dash-project i { display: block; height: 6px; margin-top: 6px; border-radius: 9px; background: #edf1f6; overflow: hidden; }
    .dash-project em { display: block; height: 100%; border-radius: 9px; background: var(--navy-2); }
    .dash-project:first-of-type em { background: var(--gold); }

    .dash-bars { display: flex; align-items: stretch; gap: 10px; height: 210px; }
    .dash-bars > div { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; gap: 6px; }
    .dash-bars i { width: 100%; max-width: 46px; flex: 0 1 auto; border-radius: 8px 8px 3px 3px; background: #c9d6e3; }
    .dash-bars .now i { background: var(--navy); }
    .dash-bars b { font-size: 12.5px; }
    .dash-bars span { font-size: 12px; color: var(--mute); }

    .dash-tx { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 12px 8px; border-top: 1px solid var(--line); border-radius: 6px; }
    .dash-tx:hover { background: var(--field); }
    .dash-tx div { min-width: 0; }
    .dash-tx strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 14.5px; font-weight: 600; }
    .dash-tx span { font-size: 13px; color: var(--mute); }
    .dash-tx > b { white-space: nowrap; font-size: 15px; }

    @media (max-width: 820px) { .dash-cols { grid-template-columns: 1fr; } }
    @media (max-width: 640px) {
        .dash-hero { padding: 20px; gap: 16px; }
        .dash-figures { grid-template-columns: 1fr 1fr; justify-content: stretch; }
        .dash-figures dd { font-size: 15.5px; }
        .dash-card { padding: 16px; }
    }
</style>
<script>
    (function () {
        var h = new Date().getHours();
        document.getElementById('dashHello').textContent = h >= 4 && h < 12 ? 'صباح الخير' : 'مساء الخير';
    })();
</script>
@endsection
