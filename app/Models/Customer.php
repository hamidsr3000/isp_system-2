<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'customer_code',
        'customer_type',
        'isp_username',
        'internet_balance',
        'product_balance',
        'phone',
        'email',
        'address',
        'user_id',
        'company_id',
    ];

    /**
     * [تابع کمکی] بدهی کل را محاسبه می‌کند
     */
    public function getTotalBalanceAttribute()
    {
        return $this->internet_balance + $this->product_balance;
    }

    /**
     * [تابع کمکی] بررسی می‌کند آیا مشتری از نوع ISP است یا خیر
     */
    public function isIspSubscriber(): bool
    {
        return $this->customer_type === 'isp_subscriber';
    }

    /**
     * هر مشتری می‌تواند فاکتورهای فروش کالای زیادی داشته باشد
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * [کد جدید] هر مشتری می‌تواند اشتراک‌های اینترنت زیادی داشته باشد
     */
    public function ispSubscriptions()
    {
        return $this->hasMany(IspSubscription::class);
    }
}