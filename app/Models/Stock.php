<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    // این مدل به جدول 'stocks' وصل است
    protected $table = 'stocks';

    // فیلدهایی که قابل پر شدن هستند
    protected $fillable = [
        'item_id',
        'inventory_site_id',
        'quantity',
    ];

    /**
     * هر ردیف موجودی به یک کالا تعلق دارد
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * هر ردیف موجودی به یک انبار تعلق دارد
     */
    public function site()
    {
        return $this->belongsTo(InventorySite::class, 'inventory_site_id');
    }
}