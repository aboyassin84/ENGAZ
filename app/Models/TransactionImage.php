<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',        // ← أضف هذا
        'transaction_id',
        'image_path',
        'order'
    ];

    // ============================================
    // العلاقات
    // ============================================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function getImageUrlAttribute()
    {
        // يمر عبر Laravel فيعمل أياً كان مجلد الموقع على السيرفر، وبدون storage:link
        return $this->image_path ? route('receipts.show', $this->id) : null;
    }

    // ============================================
    // الفلتر الأساسي - عزل بيانات المستخدم
    // ============================================
    public function scopeForUser($query)
    {
        
        return $query->where('user_id', auth()->id());
    }
}