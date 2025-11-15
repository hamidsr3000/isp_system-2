<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // این مدل به جدول 'transactions' وصل است
    protected $table = 'transactions';

    protected $fillable = [
        'account_id',
        'expense_category_id', 
        'date',
        'type', // 'income' (درآمد) or 'expense' (هزینه)
        'amount',
        'description',
        'customer_id',
        'vendor_id',
        'sale_id',
        'purchase_id',
        'user_id',
    ];

    // مشخص می‌کنیم که این ستون از نوع تاریخ است
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * هر تراکنش به یک حساب (صندوق) تعلق دارد
     */
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * هر تراکنش (درآمد) می‌تواند به یک مشتری متصل باشد
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * هر تراکنش (هزینه) به یک دسته‌بندی هزینه تعلق دارد
     */
    public function expenseCategory()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    /**
     * [کد جدید] هر تراکنش توسط یک کاربر ثبت شده است
     */
    public function user()
    {
        // ما فرض می‌کنیم مدل User شما در 'App\Models\User' قرار دارد
        return $this->belongsTo(User::class);
    }
}