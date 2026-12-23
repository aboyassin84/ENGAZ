<?php

namespace App\Imports;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Note;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Log;

class TransactionsImport implements ToModel, WithHeadingRow, WithChunkReading, WithBatchInserts
{
    protected $noteId;
    protected $targetUserId;
    protected $noteTotalAmount;
    protected $currentTotalAmount;
    protected $rowCount = 0;
    protected $validRowsCount = 0;
    protected $skippedRowsCount = 0;
    protected $errors = [];

    public function __construct($noteId, $targetUserId)
    {
        $this->noteId = $noteId;
        $this->targetUserId = $targetUserId;

        $note = Note::find($this->noteId);
        $this->noteTotalAmount = $note ? round((float) $note->total_amount - (float) $note->transferred_amount, 2) : 0;

        $this->currentTotalAmount = (float) Transaction::where('note_id', $this->noteId)
            ->where('user_id', $this->targetUserId)
            ->sum('amount');
    }

    public function model(array $row)
    {
        $this->rowCount++;

        // 1. تجاهل فوري للصفوف الفارغة تماماً (يمنع مشكلة الصفوف الشبحية)
        if (empty(array_filter($row))) {
            $this->skippedRowsCount++;
            return null;
        }

        // 2. تحقق يدوي خفيف وسريع (بديل لـ WithValidation لتوفير الذاكرة)
        $amount = isset($row['amount']) ? (float)$row['amount'] : 0;
        $description = isset($row['description']) ? trim((string)$row['description']) : '';
        $dateRaw = $row['date'] ?? null;

        if ($amount <= 0) {
            $this->addError($this->rowCount, 'amount', 'المبلغ يجب أن يكون أكبر من صفر');
            return null;
        }

        if (empty($description)) {
            $this->addError($this->rowCount, 'description', 'البيان لا يمكن أن يكون فارغاً');
            return null;
        }

        // 3. التحقق من الرصيد المتبقي في الذاكرة
        $this->currentTotalAmount += $amount;
        if (round($this->currentTotalAmount, 2) > $this->noteTotalAmount) {
            throw new \Exception("❌ المبلغ الإجمالي يتجاوز رصيد الصفحة ({$this->noteTotalAmount}) عند الصف {$this->rowCount}");
        }

        // 4. معالجة التاريخ
        $date = date('Y-m-d');
        if (!empty($dateRaw)) {
            if (is_numeric($dateRaw)) {
                try {
                    $date = Date::excelToDateTimeObject($dateRaw)->format('Y-m-d');
                } catch (\Exception $e) {
                    $date = date('Y-m-d');
                }
            } else {
                $parsed = strtotime($dateRaw);
                if ($parsed) $date = date('Y-m-d', $parsed);
            }
        }

        // 5. معالجة الدولار
        $finalDescription = $description;
        if (!empty($row['dollar_amount']) && !empty($row['exchange_rate'])) {
            $finalDescription .= " (دولار: " . number_format((float)$row['dollar_amount'], 2) . " | صرف: " . number_format((float)$row['exchange_rate'], 2) . ")";
        }

        $this->validRowsCount++;

        return new Transaction([
            'user_id' => $this->targetUserId,
            'note_id' => $this->noteId,
            'project_id' => isset($row['project_id']) && $row['project_id'] != '' ? $row['project_id'] : null,
            'expense_type_id' => isset($row['expense_type_id']) && $row['expense_type_id'] != '' ? $row['expense_type_id'] : null,
            'amount' => $amount,
            'description' => $finalDescription,
            'date' => $date,
            'notes' => $row['notes'] ?? null,
            'account_owner' => $row['account_owner'] ?? null,
        ]);
    }

    // دالة مساعدة لتسجيل الأخطاء بدون استهلاك ذاكرة ضخمة
    protected function addError($row, $attribute, $message)
    {
        // نحتفظ فقط بأول 20 خطأ لتجنب امتلاء الذاكرة
        if (count($this->errors) < 20) {
            $this->errors[] = [
                'row' => $row,
                'attribute' => $attribute,
                'errors' => $message,
                'values' => [] // لا نخزن القيم لتوفير الذاكرة
            ];
        }
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getSummary()
    {
        return [
            'total_read' => $this->rowCount,
            'valid' => $this->validRowsCount,
            'skipped' => $this->skippedRowsCount,
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function chunkSize(): int
    {
        return 200; // حجم آمن وفعال
    }

    public function batchSize(): int
    {
        return 200;
    }
}