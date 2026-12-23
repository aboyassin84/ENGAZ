@extends('layouts.app')

@section('title', 'إدارة المشاريع')

@section('content')
<div class="pm">
    <header class="ledger-hero pm-head">
        <div>
            <h1>إدارة المشاريع</h1>
            <p>{{ $projects->count() }} مشروع. الأسماء هنا هي التي تظهر في البنود والتقارير.</p>
        </div>
        <form method="POST" action="{{ route('admin.projects.store') }}">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="اسم مشروع جديد" aria-label="اسم مشروع جديد" maxlength="255" required>
            <button type="submit" class="btn pm-gold">إضافة</button>
        </form>
    </header>

    @if($errors->any())
        <div class="flash bad" role="alert">@include('layouts.icon', ['name' => 'alert']) <span>{{ $errors->first() }}</span></div>
    @endif

    @if($unnamed->isNotEmpty())
        <div class="flash warn">@include('layouts.icon', ['name' => 'alert'])
            <span>{{ $unnamed->count() }} مشروع باسم مؤقت. آخر بنود كل مشروع مكتوبة تحته لتساعدك تعرفه.</span>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.projects.update') }}" id="namesForm">
        @csrf @method('PUT')
        <div class="pm-list">
            @foreach($projects as $project)
            <div class="pm-row">
                <span class="pm-id">{{ $project->id }}</span>
                <div class="pm-name">
                    <input type="text" name="names[{{ $project->id }}]" value="{{ old("names.{$project->id}", $project->name) }}" data-was="{{ $project->name }}" aria-label="اسم المشروع رقم {{ $project->id }}" maxlength="255" required>
                    @if($hints->has($project->id))
                        <small>{{ \Illuminate\Support\Str::limit($hints[$project->id], 150) }}</small>
                    @endif
                </div>
                <div class="pm-sum">
                    <strong>{{ number_format((float) $project->transactions_sum_amount, 2) }}</strong>
                    <span>{{ number_format($project->transactions_count) }} بند</span>
                </div>
                @if(! $project->transactions_count)
                    <button type="submit" form="del-{{ $project->id }}" class="btn btn-sm pm-del">حذف</button>
                @endif
            </div>
            @endforeach
        </div>
        <div class="pm-save" id="saveBar" hidden>
            <span id="saveCount"></span>
            <button type="submit" class="btn btn-success">حفظ الأسماء</button>
        </div>
    </form>

    @foreach($projects->where('transactions_count', 0) as $project)
        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" id="del-{{ $project->id }}" onsubmit="return confirm('حذف المشروع؟')">@csrf @method('DELETE')</form>
    @endforeach
</div>

@include('layouts.manage-style')
<script>
(function () {
    var form = document.getElementById('namesForm'), bar = document.getElementById('saveBar');
    function refresh() {
        var changed = 0;
        form.querySelectorAll('[data-was]').forEach(function (input) {
            var diff = input.value.trim() !== input.dataset.was;
            input.classList.toggle('changed', diff);
            if (diff) changed++;
        });
        bar.hidden = !changed;
        document.getElementById('saveCount').textContent = 'أسماء تغيرت: ' + changed;
    }
    form.addEventListener('input', refresh);
    refresh();
})();
</script>
@endsection
