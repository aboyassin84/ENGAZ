<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'note_id',
        'project_id',
        'expense_type_id',  // ← العمود الجديد
        'amount',
        'description',
        'date',
        'notes',
        'expense_type',
        'account_owner',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    // ============================================
    // العلاقات
    // ============================================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // ← العلاقة الجديدة مع ExpenseType
    public function expenseType()
    {
        return $this->belongsTo(ExpenseType::class, 'expense_type_id');
    }

    public function images()
    {
        return $this->hasMany(TransactionImage::class)->orderBy('order', 'asc');
    }

    public function getFirstImageUrlAttribute()
    {
        $firstImage = $this->images()->first();
        return $firstImage ? $firstImage->image_url : null;
    }

    public function getImagesCountAttribute()
    {
        return $this->images()->count();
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
}