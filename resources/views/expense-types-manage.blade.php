@extends('layouts.app')

@section('title', 'التصنيفات')

@section('content')
<div class="pm">
    <header class="ledger-hero pm-head">
        <div>
            <h1>التصنيفات</h1>
            <p>أنواع المصروفات التي تظهر عند إضافة بند وفي التقارير.</p>
        </div>
        <form method="POST" action="{{ route('admin.expense-types.store') }}" class="ct-add">
            @csrf
            <select name="icon" aria-label="رمز التصنيف الجديد">
                @foreach($icons as $icon)<option @selected(old('icon') === $icon)>{{ $icon }}</option>@endforeach
            </select>
            <input type="color" name="color" value="{{ old('color', '#2f7fd1') }}" aria-label="لون التصنيف الجديد">
            <input type="text" name="name" value="{{ old('name') }}" placeholder="اسم تصنيف جديد" aria-label="اسم تصنيف جديد" maxlength="255" required>
            <button type="submit" class="btn pm-gold">إضافة</button>
        </form>
    </header>

    @if($errors->any())
        <div class="flash bad" role="alert">@include('layouts.icon', ['name' => 'alert']) <span>{{ $errors->first() }}</span></div>
    @endif

    <form method="POST" action="{{ route('admin.expense-types.update') }}" id="typesForm">
        @csrf @method('PUT')
        <div class="pm-list">
            @foreach($types as $type)
            @php $key = "types.{$type->id}"; $field = "types[{$type->id}]"; @endphp
            <div class="pm-row ct-row">
                <select name="{{ $field }}[icon]" aria-label="رمز {{ $type->name }}">
                    @foreach($icons as $icon)<option @selected(old("$key.icon", $type->icon ?: '🏷️') === $icon)>{{ $icon }}</option>@endforeach
                </select>
                <input type="color" name="{{ $field }}[color]" value="{{ old("$key.color", $type->color ?: '#6366f1') }}" aria-label="لون {{ $type->name }}">
                <div class="pm-name">
                    <input type="text" name="{{ $field }}[name]" value="{{ old("$key.name", $type->name) }}" aria-label="اسم التصنيف" maxlength="255" required>
                </div>
                <div class="pm-sum">
                    <strong>{{ number_format((float) $type->transactions_sum_amount, 2) }}</strong>
                    <span>{{ number_format($type->transactions_count) }} بند</span>
                </div>
                <div class="ct-switches">
                    <label class="ct-on">
                        <input type="hidden" name="{{ $field }}[is_active]" value="0">
                        <input type="checkbox" class="switch ct-active" name="{{ $field }}[is_active]" value="1" @checked(old("$key.is_active", $type->is_active))>
                        <span>ظاهر</span>
                    </label>
                    <label class="ct-on">
                        <input type="hidden" name="{{ $field }}[admin_only]" value="0">
                        <input type="checkbox" class="switch" name="{{ $field }}[admin_only]" value="1" @checked(old("$key.admin_only", $type->isRestricted()))>
                        <span>للأدمن فقط</span>
                    </label>
                </div>
                @if(! $type->transactions_count)
                    <button type="submit" form="del-{{ $type->id }}" class="btn btn-sm pm-del">حذف</button>
                @endif
            </div>
            @endforeach
        </div>
        <p class="ct-hint">إيقاف «ظاهر» يمنع استخدام التصنيف في البنود الجديدة. و«للأدمن فقط» يمنع باقي المستخدمين من اختياره. البنود القديمة والتقارير تبقى كما هي في الحالتين.</p>
        <div class="pm-save" id="saveBar" hidden>
            <span>لديك تعديلات لم تُحفظ</span>
            <button type="submit" class="btn btn-success">حفظ التعديلات</button>
        </div>
    </form>

    @foreach($types->where('transactions_count', 0) as $type)
        <form method="POST" action="{{ route('admin.expense-types.destroy', $type) }}" id="del-{{ $type->id }}" onsubmit="return confirm('حذف التصنيف؟')">@csrf @method('DELETE')</form>
    @endforeach
</div>

@include('layouts.manage-style')
<style>
    .pm-head .ct-add { flex: 0 1 500px; }
    main .pm select { flex: none; width: 74px; height: 44px; padding: 0 10px 0 28px; font-size: 20px; background-position: 50% 100%, 7px 50%; }
    main .pm input[type=color] { flex: none; width: 44px; height: 44px; padding: 5px; cursor: pointer; }
    .pm input[type=color]::-webkit-color-swatch-wrapper { padding: 0; }
    .pm input[type=color]::-webkit-color-swatch { border: 0; border-radius: 7px; }
    .ct-switches { flex: none; display: grid; gap: 4px; width: 142px; }
    .ct-on { display: flex; align-items: center; gap: 8px; padding: 6px 8px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; }
    main .ct-row:has(.ct-active:not(:checked)) .pm-name input { color: var(--mute); text-decoration: line-through; }
    .ct-hint { margin: 12px 6px 0; font-size: 13.5px; color: var(--mute); }
    @media (max-width: 767px) {
        .pm-head .ct-add { flex: 1 1 100%; flex-wrap: wrap; }
        .pm-head .ct-add input[type=text] { flex: 1 1 calc(100% - 140px); }
        .pm-head .ct-add button { flex: 1 1 100%; }
        .ct-row .pm-name { flex: 1 1 calc(100% - 150px); }
        .ct-row .pm-sum { flex: 1; padding-right: 0; }
    }
</style>
<script>
(function () {
    var form = document.getElementById('typesForm'), bar = document.getElementById('saveBar');
    var state = function () { return new URLSearchParams(new FormData(form)).toString(); };
    var saved = state();
    var hasOldInput = @json($errors->has('types*'));
    function refresh() { bar.hidden = !hasOldInput && state() === saved; }
    form.addEventListener('input', refresh);
    refresh();
})();
</script>
@endsection
