<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryCategory extends Model
{
    use HasFactory;

    // به لاراول می‌گوییم کدام فیلدها قابل پر شدن هستند
    protected $fillable = [
        'name',
        'description',
        'parent_id',
        'user_id',
        'company_id',
    ];

    // تعریف رابطه: یک دسته‌بندی می‌تواند زیرمجموعه یک دسته‌بندی دیگر باشد
    public function parent()
    {
        return $this->belongsTo(InventoryCategory::class, 'parent_id');
    }
}