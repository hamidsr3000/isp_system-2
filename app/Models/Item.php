<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- [جدید]

class Item extends Model
{
    use HasFactory, SoftDeletes; // <-- [جدید]

    protected $fillable = [
        'name',
        'code',
        'inventory_category_id', // <-- [اصلاح شده]
        'inventory_brand_id',    // <-- [اصلاح شده]
        'measure_unit_id',       // <-- [اصلاح شده]
        'min_stock_level',
        'description',
    ];

    /**
     * [اصلاح شده]
     * کلید خارجی به inventory_category_id تغییر کرد
     */
    public function category()
    {
        return $this->belongsTo(InventoryCategory::class, 'inventory_category_id');
    }

    /**
     * [اصلاح شده]
     * کلید خارجی به inventory_brand_id تغییر کرد
     */
    public function brand()
    {
        return $this->belongsTo(InventoryBrand::class, 'inventory_brand_id');
    }

    /**
     * [اصلاح شده]
     * کلید خارجی به measure_unit_id تغییر کرد
     */
    public function unit()
    {
        return $this->belongsTo(MeasureUnit::class, 'measure_unit_id');
    }

    /**
     * رابطه برای موجودی انبار
     */
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}