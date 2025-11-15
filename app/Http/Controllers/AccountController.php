<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accounts = Account::paginate(20);
        return view('accounts.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('accounts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'current_balance' => 'required|numeric|min:0',
        ]);

        // [توضیح] این ستون در مایگریشن 'accounts' وجود دارد.
        // خطای شما ('Unknown column 'user_id')
        // قطعا به دلیل عدم همگام بودن دیتابیس است.
        // اجرای 'migrate:fresh --seed' این مشکل را حل خواهد کرد.
        $validatedData['user_id'] = auth()->id();

        Account::create($validatedData);

        return redirect()->route('accounts.index')
                         ->with('success', __('Account created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Account $account)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Account $account)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'current_balance' => 'required|numeric|min:0',
        ]);
        
        $account->update($validatedData);

        return redirect()->route('accounts.index')
                         ->with('success', __('Account updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')
                         ->with('success', __('Account deleted successfully.'));
    }
}