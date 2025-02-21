<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        if ($request->has('date') && $request->date) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->has('month') && $request->month) {
            $monthYear = explode('-', $request->month);
            $query->whereMonth('created_at', $monthYear[1])->whereYear('created_at', $monthYear[0]);
        }

        if ($request->has('year') && $request->year) {
            $query->whereYear('created_at', $request->year);
        }

        $orders = $query->get();
        $reportData = [];

        foreach ($orders as $order) {
            $orderDate = $order->created_at->toDateString();

            foreach ($order->orderDetail() as $item) {
                $productId = $item->product_id;
                $productName = $item->product_name ?? 'Unknown Product';
                $productCost = $item->product_cost;
                $productQuantity = $item->product_qty; // Make sure this matches your column name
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
                        'total_sales' => 0,
                        'total_cost' => 0,
                        'total_profit' => 0,
                    ];
                }

                $reportData[$productId]['total_sales'] += $totalSales;
                $reportData[$productId]['total_cost'] += $totalCost;
                $reportData[$productId]['total_profit'] += $totalProfit;
            }
        }

        return view('report.profit_report', [
            'reportData' => $reportData,
        ]);
    }
}