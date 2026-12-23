@extends('layouts.app')

@section('title', 'استيراد المعاملات')

@section('content')

{{-- ========== CSS مدمج في الصفحة ========== --}}
<style>
    /* ===== تنسيق البطاقة الرئيسية ===== */
    .import-card {
        border-radius: 15px;
        box-shadow: 0 0 30px rgba(0,0,0,0.1);
        border: none;
        overflow: hidden;
    }

    .import-card .card-header {
        background: linear-gradient(135deg, #1d4a78, #0a1c33);
        padding: 20px 25px;
        border-bottom: none;
    }

    .import-card .card-header h4 {
        font-weight: 700;
        color: white;
        margin: 0;
    }

    .import-card .card-header i {
        margin-left: 10px;
    }

    .import-card .card-body {
        padding: 30px;
        background: #f8f9fa;
    }

    /* ===== تنسيق الحقول ===== */
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
    }

    .form-label i {
        margin-left: 8px;
        color: #1d4a78;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 10px 15px;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus, .form-select:focus {
        border-color: #1d4a78;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }

    /* ===== تنسيق Select2 ===== */
    .select2-container .select2-selection--single {
        height: 48px;
        padding: 5px 12px;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        background: white;
        transition: all 0.3s ease;
    }

    .select2-container--default .select2-selection--single:hover {
        border-color: #1d4a78;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
        width: 35px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        color: #2c3e50;
        font-size: 15px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #1d4a78;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }

    .select2-dropdown {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    /* ===== تنسيق معلومات الصفحة ===== */
    #noteInfo .alert {
        border-radius: 10px;
        border-right: 5px solid #1d4a78;
        padding: 15px 20px;
        margin-top: 10px;
        background: #e7f3ff;
        border-color: #b6d4fe;
    }

    #noteInfo .alert strong {
        color: #1d4a78;
        margin-left: 5px;
    }

    #noteInfo .alert strong:not(:first-child) {
        margin-right: 20px;
    }

    #noteInfo .alert span {
        font-weight: 700;
        color: #2c3e50;
    }

    /* ===== تنسيق رفع الملف ===== */
    .file-upload-wrapper {
        position: relative;
    }

    #file {
        padding: 12px 15px;
        border-radius: 10px;
        border: 2px dashed #dee2e6;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        height: auto;
    }

    #file:hover {
        border-color: #1d4a78;
        background: #f8f9fa;
    }

    #file:focus {
        border-color: #1d4a78;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }

    #clearFile {
        border-radius: 0 10px 10px 0;
        border: 2px solid #dee2e6;
        border-right: none;
        padding: 0 20px;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }

    #clearFile:hover {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }

    #fileInfo .alert {
        border-radius: 10px;
        padding: 12px 20px;
        background: #e7f3ff;
        border-color: #b6d4fe;
    }

    #fileInfo .alert strong {
        color: #1d4a78;
        margin-left: 5px;
    }

    #fileInfo .alert strong:not(:first-child) {
        margin-right: 20px;
    }

    /* ===== تنسيق زر الاستيراد ===== */
    .btn-import {
        background: linear-gradient(135deg, #198754, #157347);
        border: none;
        border-radius: 12px;
        padding: 15px 30px;
        font-weight: 700;
        font-size: 18px;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
    }

    .btn-import:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(25, 135, 84, 0.4);
        background: linear-gradient(135deg, #157347, #146c43);
        color: white;
    }

    .btn-import:active {
        transform: translateY(0);
    }

    .btn-import:disabled {
        opacity: 0.7;
        transform: none;
        cursor: not-allowed;
    }

    .btn-import i {
        margin-left: 10px;
    }

    /* ===== تنسيق جدول الأخطاء ===== */
    .errors-table-wrapper {
        max-height: 400px;
        overflow-y: auto;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }

    .errors-table-wrapper table {
        margin-bottom: 0;
    }

    .errors-table-wrapper thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #212529 !important;
        color: white !important;
        border-bottom: none;
        padding: 12px 15px;
        font-weight: 600;
    }

    .errors-table-wrapper tbody td {
        padding: 10px 15px;
        vertical-align: middle;
    }

    .errors-table-wrapper tbody tr:hover {
        background-color: #f1f3f5;
    }

    .errors-table-wrapper pre {
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 6px;
        margin: 0;
        font-size: 12px;
        max-width: 250px;
        overflow-x: auto;
        border: 1px solid #e9ecef;
    }

    /* ===== تنسيق التنبيهات ===== */
    .alert {
        border-radius: 12px;
        border-right: 5px solid transparent;
        padding: 15px 20px;
    }

    .alert-success {
        border-right-color: #198754;
        background: #d1e7dd;
    }

    .alert-danger {
        border-right-color: #dc3545;
        background: #f8d7da;
    }

    .alert-warning {
        border-right-color: #ffc107;
        background: #fff3cd;
    }

    .alert-info {
        border-right-color: #1d4a78;
        background: #cfe2ff;
    }

    .alert i {
        margin-left: 10px;
    }

    /* ===== تنسيق التعليمات ===== */
    .instructions-card {
        border-radius: 12px;
        border: none;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .instructions-card .card-header {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        padding: 15px 20px;
        border-radius: 12px 12px 0 0;
    }

    .instructions-card .card-header h5 {
        margin: 0;
        color: #2c3e50;
        font-weight: 600;
    }

    .instructions-card .card-header h5 i {
        color: #1d4a78;
        margin-left: 10px;
    }

    .instructions-list .list-group-item {
        border: none;
        border-bottom: 1px solid #f1f3f5;
        padding: 12px 20px;
        background: transparent;
    }

    .instructions-list .list-group-item:last-child {
        border-bottom: none;
    }

    .instructions-list .list-group-item strong {
        color: #1d4a78;
        min-width: 120px;
        display: inline-block;
    }

    .instructions-list .list-group-item code {
        background: #f1f3f5;
        padding: 2px 8px;
        border-radius: 4px;
        color: #dc3545;
        font-weight: 600;
    }

    /* ===== تنسيق عام ===== */
    .text-danger {
        color: #dc3545 !important;
    }

    .text-muted {
        color: #6c757d !important;
    }

    .fw-bold {
        font-weight: 700 !important;
    }

    .mb-0 {
        margin-bottom: 0 !important;
    }

    .mt-2 {
        margin-top: 0.5rem !important;
    }

    .mt-3 {
        margin-top: 1rem !important;
    }

    .mt-4 {
        margin-top: 1.5rem !important;
    }

    .mb-3 {
        margin-bottom: 1rem !important;
    }

    /* ===== تنسيق الموبايل ===== */
    @media (max-width: 768px) {
        .import-card .card-body {
            padding: 20px;
        }

        .btn-import {
            font-size: 16px;
            padding: 12px 20px;
        }

        .errors-table-wrapper {
            max-height: 250px;
        }

        .errors-table-wrapper pre {
            max-width: 150px;
            font-size: 10px;
        }

        .instructions-list .list-group-item strong {
            display: block;
            margin-bottom: 5px;
        }

        #noteInfo .alert strong:not(:first-child) {
            margin-right: 0;
            display: block;
            margin-top: 5px;
        }

        #fileInfo .alert strong:not(:first-child) {
            margin-right: 0;
            display: block;
            margin-top: 5px;
        }
    }

    /* ===== تنسيق الطباعة ===== */
    @media print {
        .btn-import {
            display: none;
        }

        .import-card {
            box-shadow: none;
        }

        .import-card .card-header {
            background: #1d4a78 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

{{-- ========== محتوى الصفحة ========== --}}
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card import-card">
                <div class="card-header">
                    <h4>
                        <i class="fas fa-file-import"></i> 
                        استيراد المعاملات من Excel
                    </h4>
                </div>

                <div class="card-body">
                    {{-- عرض رسائل النجاح --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- عرض رسائل الخطأ --}}
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- عرض أخطاء الاستيراد --}}
                    @if(session('import_errors') && count(session('import_errors')) > 0)
                        <div class="alert alert-warning mt-3">
                            <h5><i class="fas fa-exclamation-triangle"></i> أخطاء في البيانات:</h5>
                            
                            @if(session('truncated'))
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> تم عرض أول 50 خطأ فقط لتجنب استهلاك الذاكرة
                                </div>
                            @endif

                            <div class="errors-table-wrapper">
                                <table class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th style="width: 10%;"># الصف</th>
                                            <th style="width: 15%;">الحقل</th>
                                            <th style="width: 35%;">الخطأ</th>
                                            <th style="width: 40%;">القيم</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(session('import_errors') as $error)
                                            <tr>
                                                <td>{{ $error['row'] }}</td>
                                                <td>{{ $error['attribute'] }}</td>
                                                <td>{{ $error['errors'] }}</td>
                                                <td>
                                                    @if(is_array($error['values']))
                                                        <pre>{{ json_encode($error['values'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                    @else
                                                        {{ $error['values'] }}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- نموذج الاستيراد --}}
                    <form action="{{ route('import.transactions') }}" method="POST" enctype="multipart/form-data" id="importForm">
                        @csrf

                        <div class="row">
                            {{-- اختيار المستخدم --}}
                            <div class="col-md-6 mb-3">
                                <label for="user_id" class="form-label">
                                    <i class="fas fa-user"></i> المستخدم <span class="text-danger">*</span>
                                </label>
                                <select name="user_id" id="user_id" class="form-select searchable-select" required>
                                    <option value="">-- اختر المستخدم --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- اختيار الصفحة --}}
                            <div class="col-md-6 mb-3">
                                <label for="note_id" class="form-label">
                                    <i class="fas fa-book"></i> الصفحة <span class="text-danger">*</span>
                                </label>
                                <select name="note_id" id="note_id" class="form-select searchable-select" required>
                                    <option value="">-- اختر المستخدم أولاً --</option>
                                </select>
                                @error('note_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <div id="noteInfo" style="display: none;">
                                    <div class="alert">
                                        <strong>المتبقي:</strong> <span id="remainingAmount">0</span>
                                        <strong>الإجمالي:</strong> <span id="totalAmount">0</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- رفع الملف --}}
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="file" class="form-label">
                                    <i class="fas fa-file-excel"></i> ملف Excel <span class="text-danger">*</span>
                                </label>
                                <div class="input-group file-upload-wrapper">
                                    <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                                    <button class="btn" type="button" id="clearFile">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    الصيغ المدعومة: XLSX, XLS, CSV | الحد الأقصى: 10 ميجابايت
                                </small>
                                <div id="fileInfo" style="display: none;">
                                    <div class="alert">
                                        <strong>الملف:</strong> <span id="fileName"></span>
                                        <strong>الحجم:</strong> <span id="fileSize"></span>
                                    </div>
                                </div>
                                @error('file')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- زر الاستيراد --}}
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-import w-100" id="submitBtn">
                                    <i class="fas fa-upload"></i> استيراد المعاملات
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- تعليمات --}}
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card instructions-card">
                                <div class="card-header">
                                    <h5>
                                        <i class="fas fa-info-circle"></i> 
                                        تعليمات الملف
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group instructions-list">
                                        <li class="list-group-item">
                                            <strong>الأعمدة المطلوبة:</strong>
                                            <code>amount</code> (المبلغ)، 
                                            <code>description</code> (البيان)
                                        </li>
                                        <li class="list-group-item">
                                            <strong>أعمدة اختيارية:</strong>
                                            <code>date</code> (التاريخ)، 
                                            <code>project_id</code> (المشروع)، 
                                            <code>expense_type_id</code> (نوع المصروف)،
                                            <code>notes</code> (ملاحظات)،
                                            <code>account_owner</code> (صاحب الحساب)،
                                            <code>dollar_amount</code> (قيمة الدولار)،
                                            <code>exchange_rate</code> (سعر الصرف)
                                        </li>
                                        <li class="list-group-item">
                                            <strong>الحد الأقصى:</strong> 500 صف في الملف الواحد
                                        </li>
                                        <li class="list-group-item">
                                            <strong>تنسيق التاريخ:</strong> YYYY-MM-DD أو تنسيق Excel
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========== JavaScript ========== --}}
<script>
    $(document).ready(function() {
        

        // ✅ عند تغيير المستخدم، جلب الصفحات
        $('#user_id').on('change', function() {
            var userId = $(this).val();
            var noteSelect = $('#note_id');
            var noteInfo = $('#noteInfo');

            noteSelect.html('<option value="">جاري التحميل...</option>');
            noteSelect.trigger('change.select2');
            noteInfo.hide();

            if (!userId) {
                noteSelect.html('<option value="">-- اختر المستخدم أولاً --</option>');
                noteSelect.trigger('change.select2');
                return;
            }

            $.ajax({
                url: '{{ route("import.get-notes") }}',
                type: 'GET',
                data: { user_id: userId },
                dataType: 'json',
                success: function(response) {
                    noteSelect.empty();
                    noteSelect.append('<option value="">-- اختر الصفحة --</option>');

                    if (response.notes && response.notes.length > 0) {
                        $.each(response.notes, function(key, note) {
                            var remaining = parseFloat(note.remaining_amount || 0);
                            var total = parseFloat(note.total_amount || 0);
                            var disabled = remaining <= 0 ? 'disabled' : '';
                            
                            noteSelect.append(
                                '<option value="' + note.id + '" ' + disabled + '>' +
                                note.title + ' (رقم: ' + note.serial_number + ') - المتبقي: ' + 
                                remaining.toFixed(2) + ' / ' + total.toFixed(2) +
                                (remaining <= 0 ? ' - مكتمل' : '') +
                                '</option>'
                            );
                        });
                    } else {
                        noteSelect.append('<option value="">لا توجد صفحات لهذا المستخدم</option>');
                    }
                    noteSelect.trigger('change.select2');
                },
                error: function(xhr) {
                    console.error('Error loading notes:', xhr);
                    noteSelect.html('<option value="">حدث خطأ في التحميل</option>');
                    noteSelect.trigger('change.select2');
                }
            });
        });

        // ✅ عند اختيار الصفحة، عرض معلوماتها
        $('#note_id').on('change', function() {
            var selected = $(this).find('option:selected');
            var noteInfo = $('#noteInfo');

            if (selected.val()) {
                var text = selected.text();
                var match = text.match(/المتبقي:\s*([\d.]+)/);
                var matchTotal = text.match(/\/([\d.]+)/);

                if (match && matchTotal) {
                    $('#remainingAmount').text(parseFloat(match[1]).toFixed(2));
                    $('#totalAmount').text(parseFloat(matchTotal[1]).toFixed(2));
                    noteInfo.show('fast');
                }
            } else {
                noteInfo.hide('fast');
            }
        });

        // ✅ عرض معلومات الملف عند الاختيار
        $('#file').on('change', function() {
            var file = this.files[0];
            var fileInfo = $('#fileInfo');

            if (file) {
                var size = (file.size / 1024 / 1024).toFixed(2);
                $('#fileName').text(file.name);
                $('#fileSize').text(size + ' MB');
                fileInfo.show('fast');

                if (file.size > 10 * 1024 * 1024) {
                    alert('⚠️ حجم الملف يتجاوز 10 ميجابايت');
                    $(this).val('');
                    fileInfo.hide('fast');
                }
            } else {
                fileInfo.hide('fast');
            }
        });

        // ✅ زر مسح الملف
        $('#clearFile').on('click', function() {
            $('#file').val('');
            $('#fileInfo').hide('fast');
        });

        // ✅ منع الإرسال المزدوج
        $('#importForm').on('submit', function() {
            var btn = $('#submitBtn');
            btn.html('<i class="fas fa-spinner fa-spin"></i> جاري الاستيراد...');
            btn.prop('disabled', true);
        });

        // ✅ تشغيل الحدث إذا كان هناك مستخدم محدد مسبقاً
        if ($('#user_id').val()) {
            $('#user_id').trigger('change');
        }
    });
</script>

@endsection