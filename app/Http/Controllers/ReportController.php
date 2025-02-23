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

        $start_date = $request->input('start_date', $currentDate->toDateString());
        $end_date = $request->input('end_date', $currentDate->toDateString());
    
        $query->whereBetween('created_at', [$start_date, $end_date]);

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
            foreach ($order->orderDetail() as $item) {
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
