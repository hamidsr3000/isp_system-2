<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventorySite extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'location', 
        'description', 
        'user_id', 
        'company_id'
    ];

    // --- روابط موجودی ---

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    // --- روابط خرید ---

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    // --- [کد جدید] ---
    /**
     * هر انبار می‌تواند فاکتورهای فروش زیادی (خروجی کالا) داشته باشد
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}