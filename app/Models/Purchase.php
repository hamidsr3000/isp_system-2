<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'inventory_site_id',
        'purchase_number',
        'purchase_date',
        'total_amount',
        'paid_amount',
        'status',
        'notes',
        'user_id',
    ];

    /**
     * هر فاکتور خرید به یک تامین‌کننده تعلق دارد
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * هر فاکتور خرید به یک انبار تعلق دارد
     */
    public function site()
    {
        return $this->belongsTo(InventorySite::class, 'inventory_site_id');
    }

    /**
     * هر فاکتور خرید شامل چندین ردیف (جزئیات) است
     */
    public function details()
    {
        return $this->hasMany(PurchaseDetail::class);
    }
}