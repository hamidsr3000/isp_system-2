<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = ExpenseCategory::paginate(20);
        return view('expense_categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('expense_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // [اصلاح نهایی] ستون 'description' حذف شد تا با دیتابیس مطابقت داشته باشد
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // 'description' => 'nullable|string', // این ستون در مایگریشن وجود ندارد
        ]);
        
        // ستون 'user_id' در مایگریشن این جدول وجود ندارد
        // $validatedData['user_id'] = auth()->id(); 

        ExpenseCategory::create($validatedData);

        return redirect()->route('expense_categories.index')
                         ->with('success', __('Expense category created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ExpenseCategory $expenseCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('expense_categories.edit', compact('expenseCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        // [اصلاح نهایی] ستون 'description' حذف شد تا با دیتابیس مطابقت داشته باشد
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // 'description' => 'nullable|string', // این ستون در مایگریشن وجود ندارد
        ]);

        $expenseCategory->update($validatedData);

        return redirect()->route('expense_categories.index')
                         ->with('success', __('Expense category updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExpenseCategory $expenseCategory)
    {
        $expenseCategory->delete();
        return redirect()->route('expense_categories.index')
                         ->with('success', __('Expense category deleted successfully.'));
    }
}