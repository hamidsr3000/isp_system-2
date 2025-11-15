<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    use HasFactory;

    // این مدل به جدول 'expense_categories' وصل است
    protected $table = 'expense_categories';

    // فیلدهایی که قابل پر شدن هستند
    protected $fillable = [
        'name',
        'description',
        'user_id',
    ];

    // در آینده، هر دسته‌بندی می‌تواند تراکنش‌های هزینه زیادی داشته باشد
    // public function transactions()
    // {
    //     return $this->hasMany(Transaction::class); 
    // }
}