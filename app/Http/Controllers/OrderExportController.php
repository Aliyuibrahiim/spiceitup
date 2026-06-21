<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;

class OrderExportController extends Controller
{
    public function downloadPdf(Order $order)
    {
        // Ensure user is admin OR the order belongs to them
        $user = Auth::user();
        if ($user->role !== 'admin' && $user->role !== 'super_admin' && $order->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $order->load(['items.product', 'user']);

        $pdf = Pdf::loadView('pdf.order-receipt', compact('order'));
        
        return $pdf->download('order-' . $order->order_number . '.pdf');
    }

    public function downloadCsv(Order $order)
    {
        // Ensure user is admin OR the order belongs to them
        $user = Auth::user();
        if ($user->role !== 'admin' && $user->role !== 'super_admin' && $order->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $order->load(['items.product.category', 'user']);

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=order-" . $order->order_number . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Category', 'Item Name', 'Price', 'Quantity', 'Subtotal'];

        $callback = function() use($order, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order Number:', $order->order_number]);
            fputcsv($file, ['Date:', $order->created_at->format('Y-m-d H:i')]);
            fputcsv($file, ['Status:', ucfirst($order->status)]);
            fputcsv($file, ['Customer:', $order->user ? $order->user->name : ($order->shipping_address['name'] ?? 'Guest')]);
            fputcsv($file, []);
            fputcsv($file, $columns);

            foreach ($order->items as $item) {
                $categoryName = ($item->product && $item->product->category) ? $item->product->category->name : 'Uncategorized';
                fputcsv($file, [
                    $categoryName,
                    $item->product->name ?? 'Unknown Product',
                    $item->price,
                    $item->quantity,
                    $item->price * $item->quantity
                ]);
            }
            fputcsv($file, []);
            fputcsv($file, ['Total:', '', '', '', $order->total_amount]);
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
