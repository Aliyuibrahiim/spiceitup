<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;

class HomePage extends Component
{
    public function render()
    {
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('available_at')
                  ->orWhere('available_at', '<=', now());
            })
            ->where('stock_quantity', '>', 0)
            ->inRandomOrder()
            ->take(8)
            ->get();
            
        $categories = Category::where('is_active', true)->get();

        return view('livewire.store.home-page', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories
        ])->layout('components.layouts.store');
    }
}
