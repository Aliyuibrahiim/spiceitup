<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;

class OrderManager extends Component
{
    use WithPagination;

    public $selectedOrder = null;
    public $isModalOpen = false;

    public $status = '';
    public $payment_reference = '';
    public $search = '';

    public $status_filter = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function viewOrder($id)
    {
        $this->selectedOrder = Order::with(['user', 'items.product'])->findOrFail($id);
        $this->status = $this->selectedOrder->status;
        $this->payment_reference = $this->selectedOrder->payment_reference;
        $this->isModalOpen = true;
    }

    public function updateStatus()
    {
        if ($this->selectedOrder) {
            $this->validate([
                'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            ]);

            $oldStatus = $this->selectedOrder->status;
            
            $this->selectedOrder->update([
                'status' => $this->status,
            ]);

            // Only send if status actually changed
            if ($oldStatus !== $this->status && $this->selectedOrder->customer_email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($this->selectedOrder->customer_email)->send(new \App\Mail\OrderStatusMail($this->selectedOrder));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send order status mail: " . $e->getMessage());
                }
            }

            session()->flash('message', 'Order status updated successfully!');
            $this->isModalOpen = false;
        }
    }

    public function delete($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        session()->flash('message', 'Order deleted successfully.');
    }

    protected function getFilteredQuery()
    {
        return Order::with(['user', 'items.product.category'])
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('order_number', 'like', '%'.$this->search.'%')
                      ->orWhereHas('user', function($uq) {
                          $uq->where('name', 'like', '%'.$this->search.'%')
                             ->orWhere('email', 'like', '%'.$this->search.'%');
                      });
                });
            })
            ->when($this->status_filter, function($query) {
                $query->where('status', $this->status_filter);
            });
    }

    public function exportCsv()
    {
        $orders = $this->getFilteredQuery()->latest()->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=orders-export.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Order ID', 'Date', 'Total Amount', 'Status', 'Category', 'Product Name', 'Customer Name'];

        $callback = function() use($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($orders as $order) {
                $customerName = $order->user ? $order->user->name : ($order->shipping_address['name'] ?? 'Guest');
                $status = ucfirst($order->status);
                
                if ($order->items->isEmpty()) {
                    fputcsv($file, [
                        $order->order_number,
                        $order->created_at->format('Y-m-d H:i'),
                        $order->total_amount,
                        $status,
                        'N/A',
                        'N/A',
                        $customerName
                    ]);
                } else {
                    foreach ($order->items as $item) {
                        $productName = $item->product ? $item->product->name : 'Unknown Product';
                        $categoryName = ($item->product && $item->product->category) ? $item->product->category->name : 'Uncategorized';
                        
                        fputcsv($file, [
                            $order->order_number,
                            $order->created_at->format('Y-m-d H:i'),
                            $order->total_amount,
                            $status,
                            $categoryName,
                            $productName,
                            $customerName
                        ]);
                    }
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $orders = $this->getFilteredQuery()->latest()->paginate(10);

        return view('livewire.admin.order-manager', compact('orders'))->layout('components.layouts.app');
    }
}
