<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name'];
    
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    
    public function getTotalAmountAttribute()
    {
        return $this->transactions()->sum('amount');
    }
}