<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;

class Dashboard extends Component
{
    public function render()
    {
        // Calculate basic statistics
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();

        // Optional: Revenue this month vs last month (for simple comparison if desired later)
        
        $recentOrders = Order::with(['user'])->latest()->take(5)->get();

        return view('livewire.admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalCustomers',
            'recentOrders'
        ))->layout('components.layouts.app');
    }
}
