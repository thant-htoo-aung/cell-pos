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
    public function index(Request $request): View
    {
        $user = $request->user();
        $productModel = new Product();
        $products = $productModel->getAllProducts();
        return view('report.report', [
            'products' => $products,
        ]);
    }

    public function profitReport(Request $request): View
    {
        // Fetch all orders with filters
        $query = Order::query();

        // Get current date, month, and year
        $currentDate = Carbon::now();
        $currentYear = $currentDate->year;
        $currentMonth = $currentDate->month;

        // Set filters based on user input or defaults
        $date = $request->input('date', $currentDate->toDateString());
        $month = $request->input('month', $currentDate->format('Y-m'));
        $year = $request->input('year', $currentYear);

        if ($date) {
            $query->whereDate('created_at', $date);
        }

        if ($month) {
            [$yearFromMonth, $monthFromMonth] = explode('-', $month);
            $query->whereMonth('created_at', $monthFromMonth)->whereYear('created_at', $yearFromMonth);
        }

        if ($year) {
            $query->whereYear('created_at', $year);
        }

        $orders = $query->get();
        $reportData = [];

        foreach ($orders as $order) {
            foreach ($order->orderDetail() as $item) {
                $productId = $item->product_id;
                $productName = $item->product_name ?? 'Unknown Product';
                $productCost = $item->product_cost;
                $productQuantity = $item->product_qty; // Ensure this matches your column name
                $productPrice = $item->product_price;

                // Calculate sales, cost, and profit
                $totalSales = $productPrice * $productQuantity;
                $totalCost = $productCost * $productQuantity;
                $totalProfit = $totalSales - $totalCost;

                // Store data by product
                if (!isset($reportData[$productId])) {
                    $reportData[$productId] = [
                        'product_id' => $productId,
                        'product_name' => $productName,
                        'quantity' => 0,
                        'total_sales' => 0,
                        'total_cost' => 0,
                        'total_profit' => 0,
                    ];
                }
                $reportData[$productId]['product_qty'] = $productQuantity;
                $reportData[$productId]['total_sales'] += $totalSales;
                $reportData[$productId]['total_cost'] += $totalCost;
                $reportData[$productId]['total_profit'] += $totalProfit;
            }
        }

        // Paginate the report data (assuming 10 items per page)
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = array_slice($reportData, ($currentPage - 1) * $perPage, $perPage);
        $paginatedData = new LengthAwarePaginator($currentItems, count($reportData), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query(),
        ]);

        return view('report.profit_report', [
            'reportData' => $paginatedData,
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
