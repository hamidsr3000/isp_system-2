<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- [جدید]

class IspSubscription extends Model
{
    use HasFactory, SoftDeletes; // <-- [جدید]

    protected $fillable = [
        'customer_id',
        'isp_package_id',
        'price', // قیمت نهایی که مشتری پرداخت می کند
        'paid_amount',
        'due_amount',
        'start_date',
        'end_date',
        'status', // e.g., 'active', 'expired', 'cancelled'
        'notes',
        // [جدید] فیلدهای مورد نیاز بر اساس تشریح ماژول ISP
        'base_price',   // قیمت پایه بسته در زمان فروش
        'custom_price', // قیمت سفارشی (نیاز کلیدی ۱)
        'discount',     // تخفیف (نیاز کلیدی ۲)
        'free_data',    // حجم رایگان (نیاز کلیدی ۳)
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function ispPackage()
    {
        return $this->belongsTo(IspPackage::class);
    }
}