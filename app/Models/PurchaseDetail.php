<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    // نام جدول را مشخص می‌کنیم چون نام فایل با جدول متفاوت است
    protected $table = 'purchase_details';

    protected $fillable = [
        'purchase_id',
        'item_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * هر ردیف جزئیات به یک فاکتور خرید اصلی تعلق دارد
     */
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    /**
     * هر ردیف جزئیات به یک کالا تعلق دارد
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}