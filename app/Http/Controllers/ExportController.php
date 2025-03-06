<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function exportDailyReportCSV(Request $request)
    {
        $query = Order::with('orderDetail');
        $currentDate = Carbon::now();
        $date = $request->input('date', $currentDate->toDateString());
        $query->whereDate('created_at', $date);
    
        $orders = $query->get();
        $groupedReportData = [];
    
        foreach ($orders as $order) {
            foreach ($order->orderDetail as $item) {
                $totalSales = $item->product_price * $item->product_qty;
                $currency = $item->currency_type == 0 ? 'THB' : 'MMK';
    
                $groupedReportData[] = [
                    'Order Code' => $order->order_code,
                    'Order Date' => $order->created_at->format('Y-m-d H:i:s'),
                    'Product Name' => $item->product_name ?? 'Unknown Product',
                    'Quantity' => $item->product_qty,
                    'Total Sales' => number_format($totalSales, 2),
                    'Currency' => $currency,
                ];
            }
        }
    
        $filename = "daily_report_{$date}.csv";
    
        // Create CSV directly in memory
        $handle = fopen('php://output', 'w');
    
        // Set response headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
    
        // Add CSV header
        fputcsv($handle, ['Order Code', 'Order Date', 'Product Name', 'Quantity', 'Total Sales', 'Currency']);
    
        // Add data rows
        foreach ($groupedReportData as $row) {
            fputcsv($handle, $row);
        }
    
        fclose($handle);
        exit; // Stop further execution to ensure proper download
    }
}
