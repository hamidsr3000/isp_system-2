<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'inventory_site_id',
        'sale_number',
        'sale_date',
        'total_amount',
        'paid_amount',
        'due_amount',
        'status',
        'notes',
        'user_id',
    ];

    /**
     * هر فاکتور فروش به یک مشتری تعلق دارد
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * هر فاکتور فروش به یک انبار (محل خروج کالا) تعلق دارد
     */
    public function site()
    {
        return $this->belongsTo(InventorySite::class, 'inventory_site_id');
    }

    /**
     * هر فاکتور فروش شامل چندین ردیف (جزئیات) است
     */
    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}