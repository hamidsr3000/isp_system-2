<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\IspSubscription;
use App\Models\Stock;
use App\Models\PurchaseDetail;
use App\Models\SaleDetail;
use App\Models\InventorySite;
use App\Models\Vendor;
use App\Models\Item;
use App\Models\Account;
use Carbon\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * [کد جدید]
     * نمایش صفحه اصلی (منو) گزارشات
     */
    public function index(): View
    {
        return view('reports.index');
    }

    /**
     * نمایش گزارش روزانه جامع (درآمد و هزینه)
     */
    public function dailySummary(Request $request)
    {
        $request->validate(['report_date' => 'nullable|date']);
        $date = $request->filled('report_date') ? Carbon::parse($request->report_date) : Carbon::today();

        // [اصلاح شده] ستون 'date' به 'transaction_date' تغییر کرد
        $incomes = Transaction::where('type', 'income')
                                ->whereDate('transaction_date', $date) 
                                ->with('customer', 'account')
                                ->orderBy('created_at', 'desc')
                                ->get();

        // [اصلاح شده] ستون 'date' به 'transaction_date' تغییر کرد
        $expenses = Transaction::where('type', 'expense')
                                 ->whereDate('transaction_date', $date)
                                 ->with('expenseCategory', 'account')
                                 ->orderBy('created_at', 'desc')
                                 ->get();

        $total_income = $incomes->sum('amount');
        $total_expense = $expenses->sum('amount');
        $net_profit = $total_income - $total_expense;

        return view('reports.daily_summary', [
            'date' => $date,
            'incomes' => $incomes,
            'expenses' => $expenses,
            'total_income' => $total_income,
            'total_expense' => $total_expense,
            'net_profit' => $net_profit,
        ]);
    }

    /**
     * گزارش مشتریان بدهکار را (با قابلیت جستجو) نمایش می‌دهد
     */
    public function customerDebts(Request $request)
    {
        $search_name = $request->get('search_name');
        $search_username = $request->get('search_username');
        $search_phone = $request->get('search_phone');

        // ... (منطق این بخش باید به طور کامل بر اساس ماژول حسابداری بازنویسی شود)
        // ... (فعلا برای جلوگیری از خطا، آن را نگه می داریم)
        $query = Customer::where(function($q) {
            $q->where('internet_balance', '>', 0)
              ->orWhere('product_balance', '>', 0);
        });

        if ($search_name) {
            $query->where('name', 'LIKE', '%' . $search_name . '%');
        }
        if ($search_username) {
            $query->where('isp_username', 'LIKE', '%' . $search_username . '%');
        }
        if ($search_phone) {
            $query->where('phone', 'LIKE', '%' . $search_phone . '%');
        }

        $total_internet_debt = (clone $query)->sum('internet_balance');
        $total_product_debt = (clone $query)->sum('product_balance');
        $total_overall_debt = $total_internet_debt + $total_product_debt;

        $debtors = $query->orderBy('name')
                         ->paginate(20)
                         ->appends($request->query());

        return view('reports.customer_debts', [
            'debtors' => $debtors,
            'total_internet_debt' => $total_internet_debt,
            'total_product_debt' => $total_product_debt,
            'total_overall_debt' => $total_overall_debt,
        ]);
    }

    /**
     * گزارش بسته‌های اینترنت فعال شده (فروخته شده) با قابلیت جستجو
     */
    public function activatedPackages(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'search_customer_name' => 'nullable|string',
            'search_isp_username' => 'nullable|string',
        ]);

        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::today();
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : $endDate->copy()->subDays(29);

        $search_customer_name = $request->get('search_customer_name');
        $search_isp_username = $request->get('search_isp_username');

        $query = IspSubscription::with(['customer', 'ispPackage'])
                                  ->whereBetween('isp_subscriptions.created_at', [$startDate->startOfDay(), $endDate->endOfDay()]);

        if ($search_customer_name) {
            $query->whereHas('customer', function ($q) use ($search_customer_name) {
                $q->where('name', 'LIKE', '%' . $search_customer_name . '%');
            });
        }

        if ($search_isp_username) {
            $query->whereHas('customer', function ($q) use ($search_isp_username) {
                $q->where('isp_username', 'LIKE', '%' . $search_isp_username . '%');
            });
        }

        $subscriptions = (clone $query)->latest()->paginate(20)->appends($request->query());
        $total_activated = (clone $query)->count();
        $total_value = (clone $query)->sum('price');
        $total_paid = (clone $query)->sum('paid_amount');
        $total_due = (clone $query)->sum('due_amount');

        return view('reports.activated_packages', [
            'subscriptions' => $subscriptions,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_activated' => $total_activated,
            'total_value' => $total_value,
            'total_paid' => $total_paid,
            'total_due' => $total_due,
        ]);
    }

    /**
     * گزارش دریافت‌های نقدی (پرداخت‌های مشتریان)
     */
    public function cashReceipts(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'search_customer_name' => 'nullable|string',
            'search_isp_username' => 'nullable|string',
        ]);

        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::today();
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : $endDate->copy()->subDays(29);
        $search_customer_name = $request->get('search_customer_name');
        $search_isp_username = $request->get('search_isp_username');

        // [اصلاح شده] ستون 'date' به 'transaction_date' تغییر کرد
        $query = Transaction::where('type', 'income')
                              ->with(['customer', 'account'])
                              ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($search_customer_name) {
            $query->whereHas('customer', function ($q) use ($search_customer_name) {
                $q->where('name', 'LIKE', '%' . $search_customer_name . '%');
            });
        }

        if ($search_isp_username) {
            $query->whereHas('customer', function ($q) use ($search_isp_username) {
                $q->where('isp_username', 'LIKE', '%' . $search_isp_username . '%');
            });
        }

        $transactions = (clone $query)->latest()->paginate(20)->appends($request->query());
        $total_received = (clone $query)->sum('amount');

        return view('reports.cash_receipts', [
            'transactions' => $transactions,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_received' => $total_received,
        ]);
    }

    /**
     * گزارش موجودی انبار (Stock Status)
     */
    public function stockStatus(Request $request)
    {
        $request->validate([
            'search_item_name' => 'nullable|string',
            'inventory_site_id' => 'nullable|exists:inventory_sites,id',
        ]);

        $search_item_name = $request->get('search_item_name');
        $inventory_site_id = $request->get('inventory_site_id');

        $query = Stock::with(['item.unit', 'site']);

        if ($search_item_name) {
            $query->whereHas('item', function ($q) use ($search_item_name) {
                $q->where('name', 'LIKE', '%' . $search_item_name . '%');
            });
        }

        if ($inventory_site_id) {
            $query->where('inventory_site_id', $inventory_site_id);
        }

        $stocks = $query->paginate(20)->appends($request->query());
        $sites = InventorySite::orderBy('name')->get();
        $items = Item::orderBy('name')->get();

        return view('reports.stock_status', compact('stocks', 'sites', 'items'));
    }

    /**
     * گزارش تاریخچه خرید
     */
    public function purchaseHistory(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'search_item_name' => 'nullable|string',
            'inventory_site_id' => 'nullable|exists:inventory_sites,id',
            'vendor_id' => 'nullable|exists:vendors,id',
        ]);

        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::today();
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : $endDate->copy()->subDays(29);

        $search_item_name = $request->get('search_item_name');
        $inventory_site_id = $request->get('inventory_site_id');
        $vendor_id = $request->get('vendor_id');

        $query = PurchaseDetail::with(['purchase.vendor', 'purchase.site', 'item.unit'])
                               ->whereHas('purchase', function($q) use ($startDate, $endDate) {
                                   $q->whereBetween('purchase_date', [$startDate, $endDate]);
                               });

        if ($search_item_name) {
            $query->whereHas('item', function ($q) use ($search_item_name) {
                $q->where('name', 'LIKE', '%' . $search_item_name . '%');
            });
        }

        if ($inventory_site_id) {
            $query->whereHas('purchase', function ($q) use ($inventory_site_id) {
                $q->where('inventory_site_id', $inventory_site_id);
            });
        }

        if ($vendor_id) {
            $query->whereHas('purchase', function ($q) use ($vendor_id) {
                $q->where('vendor_id', $vendor_id);
            });
        }

        $purchaseDetails = $query->latest('id')->paginate(20)->appends($request->query());

        $sites = InventorySite::orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();
        $items = Item::orderBy('name')->get();

        return view('reports.purchase_history', compact('purchaseDetails', 'sites', 'vendors', 'items', 'startDate', 'endDate'));
    }

    /**
     * گزارش تاریخچه فروش
     */
    public function saleHistory(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'search_item_name' => 'nullable|string',
            'inventory_site_id' => 'nullable|exists:inventory_sites,id',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::today();
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : $endDate->copy()->subDays(29);

        $search_item_name = $request->get('search_item_name');
        $inventory_site_id = $request->get('inventory_site_id');
        $customer_id = $request->get('customer_id');

        $query = SaleDetail::with(['sale.customer', 'sale.site', 'item.unit'])
                           ->whereHas('sale', function($q) use ($startDate, $endDate) {
                               $q->whereBetween('sale_date', [$startDate, $endDate]);
                           });

        if ($search_item_name) {
            $query->whereHas('item', function ($q) use ($search_item_name) {
                $q->where('name', 'LIKE', '%' . $search_item_name . '%');
            });
        }

        if ($inventory_site_id) {
            $query->whereHas('sale', function ($q) use ($inventory_site_id) {
                $q->where('inventory_site_id', $inventory_site_id);
            });
        }

        if ($customer_id) {
            $query->whereHas('sale', function ($q) use ($customer_id) {
                $q->where('customer_id', $customer_id);
            });
        }

        $saleDetails = $query->latest('id')->paginate(20)->appends($request->query());

        $sites = InventorySite::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $items = Item::orderBy('name')->get();

        return view('reports.sale_history', compact('saleDetails', 'sites', 'customers', 'items', 'startDate', 'endDate'));
    }

    /**
     * گزارش جامع صندوق‌ها (دفتر حساب)
     */
    public function accountLedger(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'account_id' => 'nullable|exists:accounts,id',
        ]);

        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::today();
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : $endDate->copy()->subDays(29);

        $account_id = $request->get('account_id');

        // [اصلاح شده] ستون 'date' به 'transaction_date' تغییر کرد
        $query = Transaction::with(['customer', 'expenseCategory', 'account'])
                            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($account_id) {
            $query->where('account_id', $account_id);
        }

        // [اصلاح شده] ستون 'date' به 'transaction_date' تغییر کرد
        $transactions = (clone $query)->latest('transaction_date')->latest('id')->paginate(20)->appends($request->query());

        $total_income = (clone $query)->where('type', 'income')->sum('amount');
        $total_expense = (clone $query)->where('type', 'expense')->sum('amount');
        $net_change = $total_income - $total_expense;

        $accounts = Account::orderBy('name')->get();

        return view('reports.account_ledger', compact(
            'transactions',
            'accounts',
            'startDate',
            'endDate',
            'total_income',
            'total_expense',
            'net_change'
        ));
    }
}