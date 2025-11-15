<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\ExpenseCategory;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TransactionController extends Controller
{
    /**
     * [کد جدید]
     * متد index اضافه شد تا خطای "Method not found" برطرف شود.
     * این متد اکنون به ویوی 'transactions.index' اشاره می کند.
     */
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'type' => 'nullable|string|in:income,expense',
            'account_id' => 'nullable|exists:accounts,id',
            'category_id' => 'nullable|exists:expense_categories,id',
        ]);

        $query = Transaction::with(['account', 'expenseCategory', 'customer']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('transaction_date', [$startDate, $endDate]); // [اصلاح شده]
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        $transactions = $query->latest('transaction_date')->paginate(20)->appends($request->query());
        $accounts = Account::orderBy('name')->get();
        $categories = ExpenseCategory::orderBy('name')->get();

        // [اصلاح شده] آدرس ویو از 'expenses.index' به 'transactions.index' تغییر کرد
        return view('transactions.index', compact('transactions', 'accounts', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $accounts = Account::orderBy('name')->get();
        $categories = ExpenseCategory::orderBy('name')->get();
        // [اصلاح شده] آدرس ویو از 'expenses.create' به 'transactions.create' تغییر کرد
        return view('transactions.create', compact('accounts', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'type' => 'required|string|in:income,expense',
            'account_id' => 'required|exists:accounts,id',
            'expense_category_id' => 'nullable|exists:expense_categories,id',
            'customer_id' => 'nullable|exists:customers,id',
            'transaction_date' => 'required|date', // [اصلاح شده]
            'description' => 'nullable|string',
        ]);

        Transaction::create($request->all());

        // TODO: Update account balance
        
        // [اصلاح شده] روت از 'expenses.index' به 'transactions.index' تغییر کرد
        return redirect()->route('transactions.index')
                         ->with('success', __('Transaction recorded successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['account', 'expenseCategory', 'customer']);
        // [اصلاح شده] آدرس ویو از 'expenses.show' به 'transactions.show' تغییر کرد
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $accounts = Account::orderBy('name')->get();
        $categories = ExpenseCategory::orderBy('name')->get();
        // [اصلاح شده] آدرس ویو از 'expenses.edit' به 'transactions.edit' تغییر کرد
        return view('transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'type' => 'required|string|in:income,expense',
            'account_id' => 'required|exists:accounts,id',
            'expense_category_id' => 'nullable|exists:expense_categories,id',
            'customer_id' => 'nullable|exists:customers,id',
            'transaction_date' => 'required|date', // [اصلاح شده]
            'description' => 'nullable|string',
        ]);

        $transaction->update($request->all());

        // TODO: Update account balance
        
        // [اصلاح شده] روت از 'expenses.index' به 'transactions.index' تغییر کرد
        return redirect()->route('transactions.index')
                         ->with('success', __('Transaction updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // TODO: Update account balance
        $transaction->delete();
        
        // [اصلاح شده] روت از 'expenses.index' به 'transactions.index' تغییر کرد
        return redirect()->route('transactions.index')
                         ->with('success', __('Transaction deleted successfully.'));
    }
}