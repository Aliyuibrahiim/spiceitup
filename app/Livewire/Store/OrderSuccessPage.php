<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderSuccessPage extends Component
{
    public $order;

    public function mount($id)
    {
        $this->order = Order::findOrFail($id);

        // Security check: Make sure guest has right to view or user owns order
        if ($this->order->user_id && Auth::id() !== $this->order->user_id && !Auth::user()?->isAdmin()) {
            abort(403);
        }
    }

    public function render()
    {
        return view('livewire.store.order-success-page')->layout('components.layouts.store');
    }
}
