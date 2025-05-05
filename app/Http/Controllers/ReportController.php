<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): view
    {
        $user = $request->user();
        $productModel = new Product();
        $products = $productModel->getAllProducts();
        return view('report.report', [
            'products' => $products,
        ]);
    }

    public function dailyReport(Request $request): View
    {
        $query = Order::with('orderDetail');

        $currentDate = Carbon::now();
        $date = $request->input('date', $currentDate->toDateString());
        $query->whereDate('created_at', $date);

        $orders = $query->get();
        $groupedReportData = [];

        $overallTotalSalesTHB = 0;
        $overallTotalSalesMMK = 0;

        foreach ($orders as $order) {
            $orderId = $order->order_id;

            if (!isset($groupedReportData[$orderId])) {
                $groupedReportData[$orderId] = [
                    'order_id' => $orderId,
                    'order_code' => $order->order_code,
                    'order_date' => $order->created_at->format('Y-m-d H:i:s'),
                    'total_sales_thb' => 0,
                    'total_sales_mmk' => 0,
                    'products' => [],
                ];
            }

            foreach ($order->orderDetail as $item) {
                $currencyType = $item->currency_type;
                $totalSales = $item->product_price * $item->product_qty;

                // Add product details
                $groupedReportData[$orderId]['products'][] = [
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->product_name ?? 'Unknown Product',
                    'product_qty'   => $item->product_qty,
                    'currency_type' => $item->currency_type,
                    'product_cost'  => $item->product_cost,
                    'product_price' => $item->product_price,
                    'converted_total' => $item->converted_total,
                    'total_sales'   => number_format($totalSales, 2),
                ];

                // Update totals based on currency type
                if ($currencyType == 0) {  // THB
                    $groupedReportData[$orderId]['total_sales_thb'] += $totalSales;
                    $overallTotalSalesTHB += $totalSales;
                } else {  // MMK
                    $groupedReportData[$orderId]['total_sales_mmk'] += $totalSales;
                    $overallTotalSalesMMK += $totalSales;
                }
            }

            // Format totals per order
            $groupedReportData[$orderId]['total_sales_thb'] = number_format($groupedReportData[$orderId]['total_sales_thb'], 2) . ' THB';
            $groupedReportData[$orderId]['total_sales_mmk'] = number_format($groupedReportData[$orderId]['total_sales_mmk'], 2) . ' MMK';
        }

        // Convert to indexed array for pagination
        $groupedReportData = array_values($groupedReportData);

        // Paginate the report data
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = array_slice($groupedReportData, ($currentPage - 1) * $perPage, $perPage);
        $paginatedData = new LengthAwarePaginator($currentItems, count($groupedReportData), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query(),
        ]);

        return view('report.daily_report', [
            'reportData' => $paginatedData,
            'overallTotalSalesTHB' => number_format($overallTotalSalesTHB, 2) . ' THB',
            'overallTotalSalesMMK' => number_format($overallTotalSalesMMK, 2) . ' MMK',
        ]);
    }

    public function monthlyReport(Request $request): View
    {
        $query = Order::with('orderDetail');

        $monthYear = $request->month ? explode('-', $request->month) : [Carbon::now()->year, Carbon::now()->format('m')];
    
        $query->whereMonth('created_at', $monthYear[1])->whereYear('created_at', $monthYear[0]);

        $orders = $query->get();
        $groupedReportData = [];

        $overallTotalSalesTHB = 0;
        $overallTotalSalesMMK = 0;

        foreach ($orders as $order) {
            $orderId = $order->order_id;

            if (!isset($groupedReportData[$orderId])) {
                $groupedReportData[$orderId] = [
                    'order_id' => $orderId,
                    'order_code' => $order->order_code,
                    'order_date' => $order->created_at->format('Y-m-d H:i:s'),
                    'total_sales_thb' => 0,
                    'total_sales_mmk' => 0,
                ];
            }

            foreach ($order->orderDetail as $item) {
                $currencyType = $item->currency_type;
                $totalSales = $item->product_price * $item->product_qty;

                // Update totals based on currency type
                if ($currencyType == 0) {  // THB
                    $groupedReportData[$orderId]['total_sales_thb'] += $totalSales;
                    $overallTotalSalesTHB += $totalSales;
                } else {  // MMK
                    $groupedReportData[$orderId]['total_sales_mmk'] += $totalSales;
                    $overallTotalSalesMMK += $totalSales;
                }
            }

            // Format totals per order
            $groupedReportData[$orderId]['total_sales_thb'] = number_format($groupedReportData[$orderId]['total_sales_thb'], 2) . ' THB';
            $groupedReportData[$orderId]['total_sales_mmk'] = number_format($groupedReportData[$orderId]['total_sales_mmk'], 2) . ' MMK';
        }

        // Convert to indexed array for pagination
        $groupedReportData = array_values($groupedReportData);

        // Paginate the report data
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = array_slice($groupedReportData, ($currentPage - 1) * $perPage, $perPage);
        $paginatedData = new LengthAwarePaginator($currentItems, count($groupedReportData), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query(),
        ]);

        return view('report.monthly_report', [
            'reportData' => $paginatedData,
            'overallTotalSalesTHB' => number_format($overallTotalSalesTHB, 2) . ' THB',
            'overallTotalSalesMMK' => number_format($overallTotalSalesMMK, 2) . ' MMK',
        ]);
    }


    public function yearlyReport(Request $request): View
    {
        $query = Order::with('orderDetail');

        $year = $request->year ?? Carbon::now()->year;
        $query->whereYear('created_at', $year);

        $orders = $query->get();
        $monthlyReportData = [];

        $annualTotalSalesTHB = 0;
        $annualTotalSalesMMK = 0;
        $annualTotalProfitTHB = 0;
        $annualTotalProfitMMK = 0;

        // Initialize each month in the report
        for ($month = 1; $month <= 12; $month++) {
            $monthlyReportData[$month] = [
                'month' => Carbon::createFromDate($year, $month, 1)->format('F'),
                'total_sales_thb' => 0,
                'total_sales_mmk' => 0,
                'total_profit_thb' => 0,
                'total_profit_mmk' => 0,
            ];
        }

        foreach ($orders as $order) {
            $orderMonth = (int) $order->created_at->format('m'); // Extract month number

            foreach ($order->orderDetail as $item) {
                $currencyType = $item->currency_type;
                $totalSales = $item->product_price * $item->product_qty;
                $totalCost = $item->product_cost * $item->product_qty;
                $totalProfit = $totalSales - $totalCost;

                // Update totals based on currency type
                if ($currencyType == 0) { // THB
                    $monthlyReportData[$orderMonth]['total_sales_thb'] += $totalSales;
                    $monthlyReportData[$orderMonth]['total_profit_thb'] += $totalProfit;

                    $annualTotalSalesTHB += $totalSales;
                    $annualTotalProfitTHB += $totalProfit;
                } else { // MMK
                    $monthlyReportData[$orderMonth]['total_sales_mmk'] += $totalSales;
                    $monthlyReportData[$orderMonth]['total_profit_mmk'] += $totalProfit;

                    $annualTotalSalesMMK += $totalSales;
                    $annualTotalProfitMMK += $totalProfit;
                }
            }
        }

        return view('report.yearly_report', [
            'year' => $year,
            'monthlyReportData' => $monthlyReportData,
            'annualTotalSalesTHB' => number_format($annualTotalSalesTHB, 2) . ' THB',
            'annualTotalSalesMMK' => number_format($annualTotalSalesMMK, 2) . ' MMK',
            'annualTotalProfitTHB' => number_format($annualTotalProfitTHB, 2) . ' THB',
            'annualTotalProfitMMK' => number_format($annualTotalProfitMMK, 2) . ' MMK',
        ]);
    }

    public function profitReport(Request $request): View
    {
        $query = Order::with('orderDetail');

        $currentDate = Carbon::now();
        $start_date = $request->input('start_date', $currentDate->toDateString());
        $end_date = $request->input('end_date', $currentDate->toDateString());

        $query->whereBetween('created_at', [$start_date, $end_date]);

        $orders = $query->get();
        $groupedReportData = [];

        foreach ($orders as $order) {
            $orderId = $order->order_id;

            if (!isset($groupedReportData[$orderId])) {
                $groupedReportData[$orderId] = [
                    'order_id' => $orderId,
                    'order_code' => $order->order_code,
                    'order_date' => $order->created_at->format('Y-m-d H:i:s'),
                    'total_sales_thb' => 0,  // Separate total for THB
                    'total_sales_mmk' => 0,  // Separate total for MMK
                    'total_cost_thb' => 0,   // Separate total for THB
                    'total_cost_mmk' => 0,   // Separate total for MMK
                    'total_profit_thb' => 0, // Separate total for THB
                    'total_profit_mmk' => 0, // Separate total for MMK
                    'products' => [],
                ];
            }

            foreach ($order->orderDetail as $item) {
                $currencyType = $item->currency_type;
                $totalSales = $item->product_price * $item->product_qty;
                $totalCost = $item->product_cost * $item->product_qty;
                $totalProfit = $totalSales - $totalCost;

                // Add product details to the report
                $groupedReportData[$orderId]['products'][] = [
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->product_name ?? 'Unknown Product',
                    'product_qty'   => $item->product_qty,
                    'currency_type' => $item->currency_type,
                    'product_cost'  => $item->product_cost,
                    'product_price' => $item->product_price,
                    'total_sales'   => number_format($totalSales, 2),
                    'total_cost'    => number_format($totalCost, 2),
                    'total_profit'  => number_format($totalProfit, 2),
                ];

                // Update total values based on currency type
                if ($currencyType == 0) {  // THB
                    $groupedReportData[$orderId]['total_sales_thb'] += $totalSales;
                    $groupedReportData[$orderId]['total_cost_thb'] += $totalCost;
                    $groupedReportData[$orderId]['total_profit_thb'] += $totalProfit;
                } else {  // MMK
                    $groupedReportData[$orderId]['total_sales_mmk'] += $totalSales;
                    $groupedReportData[$orderId]['total_cost_mmk'] += $totalCost;
                    $groupedReportData[$orderId]['total_profit_mmk'] += $totalProfit;
                }
            }

            // Add currency labels to the totals
            $groupedReportData[$orderId]['total_sales_thb'] = number_format($groupedReportData[$orderId]['total_sales_thb'], 2) . ' THB';
            $groupedReportData[$orderId]['total_sales_mmk'] = number_format($groupedReportData[$orderId]['total_sales_mmk'], 2) . ' MMK';
            $groupedReportData[$orderId]['total_cost_thb'] = number_format($groupedReportData[$orderId]['total_cost_thb'], 2) . ' THB';
            $groupedReportData[$orderId]['total_cost_mmk'] = number_format($groupedReportData[$orderId]['total_cost_mmk'], 2) . ' MMK';
            $groupedReportData[$orderId]['total_profit_thb'] = number_format($groupedReportData[$orderId]['total_profit_thb'], 2) . ' THB';
            $groupedReportData[$orderId]['total_profit_mmk'] = number_format($groupedReportData[$orderId]['total_profit_mmk'], 2) . ' MMK';
        }

        // Convert to indexed array for pagination
        $groupedReportData = array_values($groupedReportData);

        // Paginate the report data
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = array_slice($groupedReportData, ($currentPage - 1) * $perPage, $perPage);
        $paginatedData = new LengthAwarePaginator($currentItems, count($groupedReportData), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query(),
        ]);

        return view('report.profit_report', [
            'reportData' => $paginatedData,
        ]);
    }

    public function topSellingReport(Request $request): View
    {
        // Fetch all orders with filters
        $query = Order::query();

        // Get current date, month, and year
        $currentDate = Carbon::now();

        $start_date = $request->input('start_date', $currentDate->toDateString());
        $end_date = $request->input('end_date', $currentDate->toDateString());

        $query->whereBetween('created_at', [$start_date, $end_date]);

        $orders = $query->get();
        $reportData = [];

        foreach ($orders as $order) {
            foreach ($order->orderDetail as $item) {
                $productId = $item->product_id;
                $productName = $item->product_name ?? 'Unknown Product';
                $productQuantity = $item->product_qty;

                if (!isset($reportData[$productId])) {
                    $reportData[$productId] = [
                        'product_id' => $productId,
                        'product_name' => $productName,
                        'total_quantity' => 0,
                    ];
                }

                $reportData[$productId]['total_quantity'] += $productQuantity;
            }
        }

        // Sort products by total quantity (highest to lowest)
        usort($reportData, function ($a, $b) {
            return $b['total_quantity'] <=> $a['total_quantity'];
        });

        // Get top 10 selling products based on quantity
        $topSellingProducts = array_slice($reportData, 0, 10);

        return view('report.top_selling_report', [
            'topSellingProducts' => $topSellingProducts,
        ]);
    }

    public function inventoryReport(Request $request): View
    {
        $productModel = new Product();
        $products = $productModel->getAllProducts();
        return view('report.inventory_report', [
            'products' => $products,
        ]);
    }
}