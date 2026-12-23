<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'user_id',          // ← أضف هذا
        'title',
        'date',
        'total_amount',
        'remaining_amount',
        'status',
        'previous_note_id',
        'carried_amount',
        'serial_number',
        'transferred_to_note_id',
        'transferred_amount',
        'received_from_note_id',
        'received_amount'
    ];

    protected $casts = [
        'date' => 'date',
        'total_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'transferred_amount' => 'decimal:2',
        'received_amount' => 'decimal:2',
    ];

    // ============================================
    // العلاقات
    // ============================================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function previousNote()
    {
        return $this->belongsTo(Note::class, 'previous_note_id');
    }

    // الصفحة التي تم الترحيل إليها
    public function transferredTo()
    {
        return $this->belongsTo(Note::class, 'transferred_to_note_id');
    }

    // الصفحة التي تم الترحيل منها
    public function receivedFrom()
    {
        return $this->belongsTo(Note::class, 'received_from_note_id');
    }

    public function outgoingTransfers()
    {
        return $this->hasMany(NoteTransfer::class, 'from_note_id');
    }

    public function incomingTransfers()
    {
        return $this->hasMany(NoteTransfer::class, 'to_note_id');
    }

    // ============================================
    // الفلتر الأساسي - عزل بيانات المستخدم
    // ============================================
    public function scopeForUser($query)
    {
        
        return $query->where('user_id', auth()->id());
    }

    // ============================================
    // فلتر للمستخدمين المحددين (لصفحة المدير)
    // ============================================
    public function scopeForUsers($query, $userIds)
    {
        if (empty($userIds)) {
            return $query->whereRaw('1 = 0'); // لا نتائج
        }
        return $query->whereIn('user_id', $userIds);
    }

    // ============================================
    // دوال المساعدة
    // ============================================
    
    /**
     * ضبط المتبقي مع حالة الصفحة: تُغلق عند الصفر وتُفتح إذا عاد لها رصيد.
     */
    public function setRemaining($amount)
    {
        $amount = round((float) $amount, 2);

        $this->remaining_amount = max(0, $amount);
        $this->status = $amount > 0 ? 'open' : 'closed';

        return $this;
    }

    // خصم المبلغ عند إضافة معاملة
    public function deductAmount($amount)
    {
        $this->setRemaining((float) $this->remaining_amount - (float) $amount)->save();

        return $this;
    }
    
    // إضافة مبلغ مرحل
    public function carryRemainingToNewNote($newNote)
    {
        if ($this->remaining_amount > 0) {
            $carryAmount = $this->remaining_amount;
            $newNote->carried_amount = $carryAmount;
            $newNote->total_amount += $carryAmount;
            $newNote->remaining_amount += $carryAmount;
            $newNote->save();
            
            $this->status = 'closed';
            $this->save();
            
            return $carryAmount;
        }
        return 0;
    }
    
    // أكسسور مساعد لتنسيق التاريخ
    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('Y-m-d') : 'غير محدد';
    }
}