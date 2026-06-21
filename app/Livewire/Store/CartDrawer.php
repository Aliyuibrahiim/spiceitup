<?php

namespace App\Livewire\Store;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Product;

class CartDrawer extends Component
{
    public $cart = [];

    public function mount()
    {
        $this->loadCart();
    }

    #[On('cart-updated')]
    public function loadCart()
    {
        $this->cart = session()->get('cart', []);
    }

    public function removeItem($productId)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
            $this->loadCart();
            $this->dispatch('cart-updated');
        }
    }

    public function updateQuantity($productId, $action)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $product = Product::find($productId);
            if (!$product) return;

            if ($action === 'increase' && $cart[$productId]['quantity'] < $product->stock_quantity) {
                $cart[$productId]['quantity']++;
            } elseif ($action === 'decrease' && $cart[$productId]['quantity'] > 1) {
                $cart[$productId]['quantity']--;
            }
            session()->put('cart', $cart);
            $this->loadCart();
            $this->dispatch('cart-updated');
        }
    }

    public function getTotalProperty()
    {
        return collect($this->cart)->sum(function($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    public function render()
    {
        return view('livewire.store.cart-drawer');
    }
}
