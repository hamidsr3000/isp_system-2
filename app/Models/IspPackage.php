<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IspPackage extends Model
{
    use HasFactory;

    protected $table = 'isp_packages';

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'price',
        'download_speed_mb',
        'upload_speed_mb',
        'data_limit_gb',
        'duration_days',
        'user_id',
    ];

    /**
     * [کد جدید] هر بسته اینترنت می‌تواند اشتراک‌های زیادی داشته باشد
     */
    public function subscriptions()
    {
        return $this->hasMany(IspSubscription::class);
    }
}