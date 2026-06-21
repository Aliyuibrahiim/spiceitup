<?php

namespace App\Livewire\Store;

use Livewire\Component;
use App\Models\Product;

class AddToCartButton extends Component
{
    public $product;
    public $quantity = 1;

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public function addToCart()
    {
        $cart = session()->get('cart', []);
        
        // Strict Cart Separation Check
        if (count($cart) > 0) {
            $firstCartItem = reset($cart);
            $cartType = $firstCartItem['product_type'] ?? 'normal';
            if ($cartType !== $this->product->product_type) {
                $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Cannot mix preorders and normal products in the same cart.']);
                return;
            }
        }

        $productId = $this->product->id;
        
        if (isset($cart[$productId])) {
            // Check stock limit
            if ($cart[$productId]['quantity'] + $this->quantity <= $this->product->stock_quantity) {
                $cart[$productId]['quantity'] += $this->quantity;
            } else {
                $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Not enough stock available.']);
                return;
            }
        } else {
            // Check stock before adding
            if ($this->quantity <= $this->product->stock_quantity) {
                $cart[$productId] = [
                    'id' => $this->product->id,
                    'name' => $this->product->name,
                    'price' => $this->product->price,
                    'quantity' => $this->quantity,
                    'image' => $this->product->image_path,
                    'product_type' => $this->product->product_type,
                ];
            } else {
                $this->dispatch('show-toast', ['type' => 'error', 'message' => 'Not enough stock available.']);
                return;
            }
        }

        session()->put('cart', $cart);
        $this->dispatch('cart-updated');
        $this->dispatch('show-toast', ['type' => 'success', 'message' => 'Added to cart!']);
    }

    public function render()
    {
        return view('livewire.store.add-to-cart-button');
    }
}
