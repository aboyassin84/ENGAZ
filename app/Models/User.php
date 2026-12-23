<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $with = ['permissions'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_user');
    }
    
    public function hasPermission($permissionName)
    {
        return $this->permissions()->where('name', $permissionName)->exists();
    }
    
    // ============================================
    // العلاقات الجديدة للنظام المحاسبي
    // ============================================
    
    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    // علاقات النظام المحاسبي
    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function transactionImages()
    {
        return $this->hasMany(TransactionImage::class);
    }

    // ============================================
    // هل المستخدم مدير؟
    // ============================================
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}