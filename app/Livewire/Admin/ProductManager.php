<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductManager extends Component
{
    use WithFileUploads, WithPagination;
    
    public $productId = null;
    public $category_id = '';
    public $name = '';
    public $description = '';
    public $price = '';
    public $stock_quantity = 0;
    public $is_active = true; 
    public $product_type = 'normal';
    public $shipping_type = 'standard_fee';
    public $preorder_deposit_type = '';
    public $preorder_deposit_value = '';
    public $expected_arrival_date = '';
    public $available_at = '';
    public $image;
    public $existingImage = null;

    public $isModalOpen = false;
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->productId = $id;
        $this->category_id = $product->category_id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock_quantity = $product->stock_quantity;
        $this->is_active = $product->is_active;
        $this->product_type = $product->product_type;
        $this->shipping_type = $product->shipping_type;
        $this->preorder_deposit_type = $product->preorder_deposit_type ?? '';
        $this->preorder_deposit_value = $product->preorder_deposit_value ?? '';
        $this->expected_arrival_date = $product->expected_arrival_date ? $product->expected_arrival_date->format('Y-m-d') : '';
        $this->available_at = $product->available_at ? $product->available_at->format('Y-m-d\TH:i') : '';
        $this->existingImage = $product->image_path;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'product_type' => 'required|in:normal,preorder',
            'shipping_type' => 'required|in:standard_fee,free_shipping',
            'preorder_deposit_type' => 'nullable|required_if:product_type,preorder|in:full_price,percentage,fixed_amount,pay_later',
            'preorder_deposit_value' => 'nullable|numeric|min:0',
            'expected_arrival_date' => 'nullable|date',
            'available_at' => 'nullable|date',
            'image' => 'nullable|image|max:2048', // 2MB max
        ]);

        $imagePath = $this->existingImage;

        if ($this->image) {
            if ($this->existingImage) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $imagePath = $this->image->store('products', 'public');
        }

        Product::updateOrCreate(
            ['id' => $this->productId],
            [
                'category_id' => $this->category_id,
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'description' => $this->description,
                'price' => $this->price,
                'stock_quantity' => $this->stock_quantity,
                'is_active' => $this->is_active,
                'product_type' => $this->product_type,
                'shipping_type' => $this->shipping_type,
                'preorder_deposit_type' => $this->product_type === 'preorder' && !blank($this->preorder_deposit_type) ? $this->preorder_deposit_type : null,
                'preorder_deposit_value' => $this->product_type === 'preorder' && !blank($this->preorder_deposit_value) ? $this->preorder_deposit_value : null,
                'expected_arrival_date' => $this->product_type === 'preorder' && !blank($this->expected_arrival_date) ? $this->expected_arrival_date : null,
                'available_at' => !blank($this->available_at) ? $this->available_at : null,
                'image_path' => $imagePath,
            ]
        );

        $this->isModalOpen = false;
        $this->resetForm();
        
        session()->flash('message', $this->productId ? 'Product updated successfully.' : 'Product created successfully.');
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();
        session()->flash('message', 'Product deleted successfully.');
    }

    public function resetForm()
    {
        $this->productId = null;
        $this->category_id = '';
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->stock_quantity = 0;
        $this->is_active = true;
        $this->product_type = 'normal';
        $this->shipping_type = 'standard_fee';
        $this->preorder_deposit_type = '';
        $this->preorder_deposit_value = '';
        $this->expected_arrival_date = '';
        $this->available_at = '';
        $this->image = null;
        $this->existingImage = null;
    }

    public function render()
    {
        $products = Product::with('category')
            ->where('name', 'like', '%'.$this->search.'%')
            ->orWhereHas('category', function($q) {
                $q->where('name', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.product-manager', [
            'products' => $products,
            'categories' => Category::where('is_active', true)->orderBy('name')->get()
        ])->layout('components.layouts.app');
    }
}
