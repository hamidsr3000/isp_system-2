<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    use HasFactory;

    // نام جدول را مشخص می‌کنیم چون نام فایل با جدول متفاوت است
    protected $table = 'sale_details';

    protected $fillable = [
        'sale_id',
        'item_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * هر ردیف جزئیات به یک فاکتور فروش اصلی تعلق دارد
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * هر ردیف جزئیات به یک کالا تعلق دارد
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}