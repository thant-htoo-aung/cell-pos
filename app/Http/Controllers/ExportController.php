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

        $overallTotalSalesTHB = 0;
        $overallTotalSalesMMK = 0;
        $overallDiscountTHB = 0;
        $overallDiscountMMK = 0;

        foreach ($orders as $order) {
            $orderId = $order->order_id;

            // Calculate totals from order table (same as dailyReport)
            $overallTotalSalesTHB += $order->total_thb_amount ?? 0;
            $overallTotalSalesMMK += $order->total_mmk_amount ?? 0;
            $overallDiscountTHB += $order->discount_thb_amount ?? 0;
            $overallDiscountMMK += $order->discount_mmk_amount ?? 0;

            if (!isset($groupedReportData[$orderId])) {
                $groupedReportData[$orderId] = [
                    'order_id' => $orderId,
                    'order_code' => $order->order_code,
                    'order_date' => $order->created_at->format('Y-m-d H:i:s'),
                    'discount_thb_amount' => $order->discount_thb_amount,
                    'discount_mmk_amount' => $order->discount_mmk_amount,
                    'total_thb_amount' => $order->total_thb_amount,
                    'total_mmk_amount' => $order->total_mmk_amount,
                    'products' => [],
                ];
            }

            foreach ($order->orderDetail as $item) {
                $totalSales = $item->product_price * $item->product_qty;
                $currency = $item->currency_type == 0 ? 'THB' : 'MMK';

                $groupedReportData[$orderId]['products'][] = [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name ?? 'Unknown Product',
                    'product_qty' => $item->product_qty,
                    'currency_type' => $currency,
                    'product_cost' => $item->product_cost,
                    'product_price' => $item->product_price,
                    'converted_total' => $item->converted_total,
                    'total_sales' => $totalSales,
                ];
            }
        }

        $filename = "daily_report_{$date}.csv";

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $handle = fopen('php://output', 'w');

        // Write CSV headers
        fputcsv($handle, [
            'Order ID',
            'Order Code',
            'Order Date',
            'Product ID',
            'Product Name',
            'Quantity',
            'Currency',
            'Unit Cost',
            'Unit Price',
            'Converted Total',
            'Total Sales',
            'Discount (THB)',
            'Discount (MMK)',
            'Order Total (THB)',
            'Order Total (MMK)'
        ]);

        // Write data rows
        foreach ($groupedReportData as $order) {
            $firstProduct = true;

            foreach ($order['products'] as $product) {
                $row = [
                    $firstProduct ? $order['order_id'] : '',
                    $firstProduct ? $order['order_code'] : '',
                    $firstProduct ? $order['order_date'] : '',
                    $product['product_id'],
                    $product['product_name'],
                    $product['product_qty'],
                    $product['currency_type'],
                    $product['product_cost'],
                    $product['product_price'],
                    $product['converted_total'],
                    number_format($product['total_sales'], 2),
                    $firstProduct ? number_format($order['discount_thb_amount'], 2) : '',
                    $firstProduct ? number_format($order['discount_mmk_amount'], 2) : '',
                    $firstProduct ? number_format($order['total_thb_amount'], 2) : '',
                    $firstProduct ? number_format($order['total_mmk_amount'], 2) : '',
                ];

                fputcsv($handle, $row);
                $firstProduct = false;
            }
        }

        // Add summary rows
        fputcsv($handle, ['', '', '', '', '', '', '', '', '', '', '', '', 'Total Discount:', number_format($overallDiscountTHB, 2), number_format($overallDiscountMMK, 2)]);
        fputcsv($handle, ['', '', '', '', '', '', '', '', '', '', '', '', 'Grand Total:', number_format($overallTotalSalesTHB, 2), number_format($overallTotalSalesMMK, 2)]);

        fclose($handle);
        exit;
    }
}