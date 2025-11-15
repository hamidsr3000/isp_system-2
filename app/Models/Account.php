<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    // این مدل به جدول 'accounts' وصل است
    protected $table = 'accounts';

    // فیلدهایی که قابل پر شدن هستند
    protected $fillable = [
        'name',
        'type',
        'current_balance', // موجودی اولیه
        'description',
        'is_active',
        'user_id',
    ];

    // [جدید] مشخص می‌کنیم که این ستون‌ها از چه نوعی هستند
    protected $casts = [
        'is_active' => 'boolean',
        'current_balance' => 'decimal:2',
    ];

    /**
     * هر حساب می‌تواند تراکنش‌های زیادی داشته باشد
     */
    public function transactions()
    {
        // ما هنوز Model تراکنش را نساخته‌ایم، اما این رابطه را آماده می‌کنیم
        // return $this->hasMany(Transaction::class); 

        // (فعلا این خط را خالی می‌گذاریم تا در قدم بعدی آن را کامل کنیم)
    }
}