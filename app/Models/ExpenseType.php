<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseType extends Model
{
    protected $fillable = ['name', 'icon', 'color', 'is_active', 'user_ids'];
    
    protected $casts = [
        'user_ids' => 'array', // ← تحويل JSON إلى مصفوفة تلقائياً
    ];
    
    // العلاقات
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    
    /** مقصور على مستخدمين محددين ولا يظهر للكل */
    public function isRestricted(): bool
    {
        return ! empty($this->user_ids);
    }

    // Scope: جلب الأنواع التي تظهر لمستخدم معين
    public function scopeVisibleToUser($query, $userId)
    {
        return $query->where(function($q) use ($userId) {
            $q->whereNull('user_ids')                    // يظهر للكل
              ->orWhere('user_ids', '[]')                // يظهر للكل (array فارغ)
              ->orWhereJsonContains('user_ids', $userId); // يظهر لهذا المستخدم
        });
    }

    // Scope: ما يستطيع المستخدم اختياره في بند جديد (المدير يرى الكل)
    public function scopeAvailableTo($query, User $user)
    {
        return $query->where('is_active', true)
            ->when(! $user->isAdmin(), fn ($q) => $q->visibleToUser($user->id));
    }
}
