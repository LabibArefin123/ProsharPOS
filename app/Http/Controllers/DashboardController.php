<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductDamage;
use App\Models\ProductExpiry;
use App\Models\StockMovement;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PettyCash;
use App\Models\Challan;
use App\Models\ChallanItem;
use App\Models\Payment;
use App\Models\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;

class DashboardController extends Controller
{

    public function index()
    {
        $user = auth()->user();

        $data = $this->getDefaultDashboardData();

        $this->loadRoleDashboardData($data, $user);

        return view('backend.dashboard_section.dashboard', $data);
    }

    /*
|--------------------------------------------------------------------------
| DEFAULT DASHBOARD DATA
|--------------------------------------------------------------------------
*/

    private function getDefaultDashboardData(): array
    {
        return [
            // Invoice
            'total_invoices' => 0,
            'salesAmount' => 0,
            'receiveAmount' => 0,
            'dueAmount' => 0,

            // Payment
            'totalPayment' => 0,
            'totalPaymentInDollar' => 0,

            // Challan
            'total_challans' => 0,
            'total_challan_bill' => 0,
            'total_challan_unbill' => 0,
            'total_challan_foc' => 0,

            // Petty Cash Amounts
            'totalPettyCashReceive' => 0,
            'totalPettyCashExpense' => 0,
            'totalPettyCashDollarReceive' => 0,
            'totalPettyCashDollarExpense' => 0,

            // Petty Cash Pending
            'totalPettyCashReceivePending' => 0,
            'totalPettyCashExpensePending' => 0,
            'totalPettyCashDollarReceivePending' => 0,
            'totalPettyCashDollarExpensePending' => 0,

            // Petty Cash Approved
            'totalPettyCashReceiveApproved' => 0,
            'totalPettyCashExpenseApproved' => 0,
            'totalPettyCashDollarReceiveApproved' => 0,
            'totalPettyCashDollarExpenseApproved' => 0,

            // Petty Cash Rejected
            'totalPettyCashReceiveRejected' => 0,
            'totalPettyCashExpenseRejected' => 0,
            'totalPettyCashDollarReceiveRejected' => 0,
            'totalPettyCashDollarExpenseRejected' => 0,

            // Inventory
            'total_products' => 0,
            'total_stock_movements' => 0,
            'damaged_products' => 0,
            'expired_products' => 0,
            // Dashboard overview
            'pending_approvals' => 0,

            // Sales chart
            'sales_chart' => [],

            // Recent activity
            'recent_activities' => collect(),

            // Inventory alerts
            'low_stock_products' => 0,
            'out_of_stock_products' => 0,

            // Pending approvals list
            'pending_approval_list' => collect(),

            // Top-selling products
            'top_selling_products' => collect(),
        ];
    }

    /*ROLE-BASED DASHBOARD DATA*/

    private function loadRoleDashboardData(array &$data, $user): void
    {
        if ($user->hasRole(['admin', 'manager'])) {

            $this->loadAdminManagerData($data);
        } elseif ($user->hasRole('cashier')) {

            $this->loadCashierData($data);
        } elseif ($user->hasRole('inventory_manager')) {

            $this->loadInventoryManagerData($data);
        } elseif ($user->hasRole('accountant')) {

            $this->loadAccountantData($data);
        }
    }

    private function getSalesComparison(
        int $period,
        string $unit
    ): array {

        $now = Carbon::now();

        if ($unit === 'month') {

            $currentStart = $now->copy()
                ->startOfMonth()
                ->subMonths($period - 1);

            $currentEnd = $now->copy()->endOfMonth();

            $previousStart = $currentStart->copy()
                ->subMonths($period);

            $previousEnd = $currentStart->copy()
                ->subDay();
        } else {

            $currentStart = $now->copy()
                ->startOfDay()
                ->subDays($period - 1);

            $currentEnd = $now->copy()->endOfDay();

            $previousStart = $currentStart->copy()
                ->subDays($period);

            $previousEnd = $currentStart->copy()
                ->subSecond();
        }

        $currentSales = Invoice::whereBetween(
            'invoice_date',
            [$currentStart, $currentEnd]
        )
            ->selectRaw(
                $unit === 'month'
                    ? 'YEAR(invoice_date) as year, MONTH(invoice_date) as period, SUM(total) as total'
                    : 'DATE(invoice_date) as period, SUM(total) as total'
            )
            ->groupByRaw(
                $unit === 'month'
                    ? 'YEAR(invoice_date), MONTH(invoice_date)'
                    : 'DATE(invoice_date)'
            )
            ->get();

        $previousSales = Invoice::whereBetween(
            'invoice_date',
            [$previousStart, $previousEnd]
        )
            ->selectRaw(
                $unit === 'month'
                    ? 'YEAR(invoice_date) as year, MONTH(invoice_date) as period, SUM(total) as total'
                    : 'DATE(invoice_date) as period, SUM(total) as total'
            )
            ->groupByRaw(
                $unit === 'month'
                    ? 'YEAR(invoice_date), MONTH(invoice_date)'
                    : 'DATE(invoice_date)'
            )
            ->get();

        $labels = [];
        $current = [];
        $previous = [];

        for ($i = 0; $i < $period; $i++) {

            if ($unit === 'month') {

                $date = $currentStart->copy()->addMonths($i);

                $key = $date->format('Y-n');

                $labels[] = $date->format('M Y');

                $currentRow = $currentSales->first(
                    fn($row) => $row->year == $date->year
                        && $row->period == $date->month
                );

                $previousDate = $date->copy()->subMonths($period);

                $previousRow = $previousSales->first(
                    fn($row) => $row->year == $previousDate->year
                        && $row->period == $previousDate->month
                );
            } else {

                $date = $currentStart->copy()->addDays($i);

                $key = $date->toDateString();

                $labels[] = $date->format('D');

                $currentRow = $currentSales->first(
                    fn($row) => $row->period === $key
                );

                $previousDate = $date->copy()->subDays($period);

                $previousRow = $previousSales->first(
                    fn($row) => $row->period === $previousDate->toDateString()
                );
            }

            $current[] = (float) ($currentRow->total ?? 0);

            $previous[] = (float) ($previousRow->total ?? 0);
        }

        $currentTotal = array_sum($current);

        $previousTotal = array_sum($previous);

        $percentage = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : ($currentTotal > 0 ? 100 : 0);

        return [
            'labels' => $labels,
            'current' => $current,
            'previous' => $previous,
            'current_total' => $currentTotal,
            'previous_total' => $previousTotal,
            'percentage' => round($percentage, 2),
        ];
    }

    /*ADMIN & MANAGER*/
    private function loadAdminManagerData(array &$data): void
    {
        // ==========================================
        // FINANCIAL OVERVIEW
        // ==========================================

        $data['total_invoices'] = Invoice::count();

        $data['salesAmount'] = Invoice::sum('total');

        $data['receiveAmount'] = Invoice::sum('paid_amount');

        $data['totalPayment'] = Payment::sum('paid_amount');

        $data['totalPaymentInDollar'] = Payment::sum('dollar_amount');

        $data['dueAmount'] = Invoice::where('status', 0)
            ->selectRaw('SUM(total - paid_amount) as due')
            ->value('due') ?? 0;

        // ==========================================
        // CHALLAN STATISTICS
        // ==========================================

        $data['total_challans'] = Challan::count();

        $data['total_challan_bill'] = ChallanItem::sum('challan_bill');

        $data['total_challan_unbill'] = ChallanItem::sum('challan_unbill');

        $data['total_challan_foc'] = ChallanItem::sum('challan_foc');

        // ==========================================
        // PETTY CASH
        // ==========================================

        $this->loadPettyCashData($data);

        // ==========================================
        // PENDING APPROVALS
        // ==========================================

        $data['pending_approvals'] = PettyCash::where('status', 'pending')
            ->count();

        $data['pending_approval_list'] = PettyCash::with([
            'user',
            'category',
        ])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // INVENTORY ALERTS
        // ==========================================

        $data['total_products'] = Product::count();

        $data['total_stock_movements'] = StockMovement::count();

        $data['damaged_products'] = Storage::where('is_damaged', true)
            ->count();

        $data['expired_products'] = Storage::where('is_expired', true)
            ->count();

        $data['out_of_stock_products'] = Storage::where(
            'stock_quantity',
            '<=',
            0
        )->count();

        $data['low_stock_products'] = Storage::where(
            'stock_quantity',
            '>',
            0
        )
            ->whereRaw(
                'stock_quantity <= COALESCE(NULLIF(minimum_stock_level, 0), alert_quantity)'
            )
            ->count();

        // ==========================================
        // SALES PERFORMANCE
        // ==========================================

        $data['sales_chart'] = [
            '7days' => $this->getSalesComparison(7, 'day'),
            '30days' => $this->getSalesComparison(30, 'day'),
            '12months' => $this->getSalesComparison(12, 'month'),
        ];

        // ==========================================
        // RECENT BUSINESS ACTIVITY
        // ==========================================

        $data['recent_activities'] = Activity::with('causer')
            ->latest()
            ->take(8)
            ->get();

        // ==========================================
        // TOP SELLING PRODUCTS
        // ==========================================

        $data['top_selling_products'] = InvoiceItem::query()
            ->join('products', 'invoice_items.product_id', '=', 'products.id')
            ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                DB::raw('SUM(invoice_items.quantity) as total_quantity'),
                DB::raw('SUM(invoice_items.amount) as total_sales')
            )
            ->groupBy(
                'products.id',
                'products.name',
                'products.sku'
            )
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();
    }

    /*
|--------------------------------------------------------------------------
| CASHIER
|--------------------------------------------------------------------------
*/

    private function loadCashierData(array &$data): void
    {
        $data['total_invoices'] = Invoice::count();
        $data['salesAmount'] = Invoice::sum('total');
    }

    /*
|--------------------------------------------------------------------------
| INVENTORY MANAGER
|--------------------------------------------------------------------------
*/

    private function loadInventoryManagerData(array &$data): void
    {
        $data['total_products'] = Product::count();
        $data['total_stock_movements'] = StockMovement::count();
        $data['damaged_products'] = ProductDamage::count();
        $data['expired_products'] = ProductExpiry::count();
    }

    /*
|--------------------------------------------------------------------------
| ACCOUNTANT
|--------------------------------------------------------------------------
*/

    private function loadAccountantData(array &$data): void
    {
        // Invoice
        $data['salesAmount'] = Invoice::sum('total');
        $data['receiveAmount'] = Invoice::sum('paid_amount');

        // Due
        $data['dueAmount'] = Invoice::where('status', 0)
            ->selectRaw('SUM(total - paid_amount) as due')
            ->value('due') ?? 0;

        // Payment
        $data['totalPayment'] = Payment::sum('paid_amount');

        // Petty Cash
        $this->loadPettyCashData($data);
    }

    /*
|--------------------------------------------------------------------------
| PETTY CASH DATA
|--------------------------------------------------------------------------
*/

    private function loadPettyCashData(array &$data): void
    {
        // MAIN AMOUNTS - APPROVED ONLY
        $data['totalPettyCashReceive'] = PettyCash::where('type', 'receive')
            ->where('currency', 'BDT')
            ->where('status', 'approved')
            ->sum('amount');

        $data['totalPettyCashExpense'] = PettyCash::where('type', 'expense')
            ->where('currency', 'BDT')
            ->where('status', 'approved')
            ->sum('amount');

        $data['totalPettyCashDollarReceive'] = PettyCash::where('type', 'receive')
            ->where('currency', 'USD')
            ->where('status', 'approved')
            ->sum('amount_in_dollar');

        $data['totalPettyCashDollarExpense'] = PettyCash::where('type', 'expense')
            ->where('currency', 'USD')
            ->where('status', 'approved')
            ->sum('amount_in_dollar');

        // STATUS COUNTS
        $statuses = ['pending', 'approved', 'rejected'];
        $types = ['receive', 'expense'];
        $currencies = ['BDT', 'USD'];

        foreach ($statuses as $status) {
            foreach ($types as $type) {
                foreach ($currencies as $currency) {

                    $key = 'totalPettyCash'
                        . ($currency === 'USD' ? 'Dollar' : '')
                        . ucfirst($type)
                        . ucfirst($status);

                    $data[$key] = PettyCash::where('type', $type)
                        ->where('currency', $currency)
                        ->where('status', $status)
                        ->count();
                }
            }
        }
    }


    public function system_index()
    {
        // -----------------------------
        // Total Users
        // -----------------------------
        $totalUsers = User::count();

        // -----------------------------
        // Table Row Counts + Last Updated Time
        // -----------------------------
        $dbName = DB::getDatabaseName();

        $tables = DB::select("
            SELECT 
                TABLE_NAME,
                UPDATE_TIME
            FROM information_schema.tables
            WHERE table_schema = ?
        ", [$dbName]);

        $tableCounts = [];
        $totalRecords = 0;

        foreach ($tables as $table) {
            $tableName = $table->TABLE_NAME;

            if (in_array($tableName, ['migrations', 'failed_jobs'])) {
                continue;
            }

            $count = DB::table($tableName)->count();

            $tableCounts[$tableName] = [
                'count' => $count,
                'updated_at' => $table->UPDATE_TIME
                    ? date('Y-m-d H:i:s', strtotime($table->UPDATE_TIME))
                    : null,
            ];

            $totalRecords += $count;
        }


        // -----------------------------
        // Database Size
        // -----------------------------
        $dbSize = DB::selectOne("
            SELECT 
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size
            FROM information_schema.tables
            WHERE table_schema = ?
        ", [$dbName]);

        $databaseSize = $dbSize->size ?? 0;

        // -----------------------------
        // Last Backup Time
        // -----------------------------
        $backupPath = storage_path('app');
        $lastBackupTime = 'No backup found';

        if (File::exists($backupPath)) {
            $files = collect(File::files($backupPath))
                ->filter(fn($file) => $file->getExtension() === 'sql');

            if ($files->isNotEmpty()) {
                $latestFile = $files->sortByDesc(fn($f) => $f->getMTime())->first();
                $lastBackupTime = date('Y-m-d H:i:s', $latestFile->getMTime());
            }
        }

        return view('backend.dashboard_section.system_dashboard', compact(
            'totalUsers',
            'totalRecords',
            'tableCounts',
            'databaseSize',
            'lastBackupTime'
        ));
    }

    public function viewTable($table)
    {
        if (!Schema::hasTable($table)) {
            abort(404);
        }

        if (request()->ajax()) {
            $query = DB::table($table)->latest();

            return DataTables::of($query)
                ->addIndexColumn()
                ->make(true);
        }

        return view('backend.dashboard_section.table_view', compact('table'));
    }

    public function truncateTable(Request $request)
    {
        $table = $request->table;

        // ❌ Prevent dangerous tables
        $protected = ['users', 'migrations', 'password_resets'];

        if (in_array($table, $protected)) {
            return response()->json([
                'message' => 'This table is protected!'
            ], 403);
        }

        if (!Schema::hasTable($table)) {
            return response()->json([
                'message' => 'Invalid table!'
            ], 404);
        }

        DB::table($table)->truncate();

        return response()->json([
            'message' => "Table '$table' truncated successfully!"
        ]);
    }
}
