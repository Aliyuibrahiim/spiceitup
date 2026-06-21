<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h1 class="text-3xl font-bold tracking-tight text-foreground">Products</h1>
            <p class="text-muted-foreground">Manage inventory, prices, and stock levels.</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative">
                <svg class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live="search" type="search" placeholder="Search products..."
                    class="flex h-10 w-full md:w-64 rounded-md border border-input bg-transparent px-3 py-2 pl-9 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
            </div>
            <button wire:click="create"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Product
            </button>
        </div>
    </div>

    <!-- Flash Message -->
    @if (session()->has('message'))
        <div
            class="rounded-lg border border-border bg-card p-4 shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-brand-emerald/10 flex items-center justify-center">
                    <svg class="h-4 w-4 text-brand-emerald" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <p class="text-sm font-medium text-foreground">{{ session('message') }}</p>
            </div>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="rounded-xl border border-border bg-card text-card-foreground shadow-sm overflow-hidden">
        <div class="relative w-full overflow-auto">
            <table class="w-full caption-bottom text-sm">
                <thead class="[&_tr]:border-b [&_tr]:border-border bg-muted/50">
                    <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Product</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Category</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Price</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Stock</th>
                        <th class="h-12 px-6 text-left align-middle font-medium text-muted-foreground">Status</th>
                        <th class="h-12 px-6 text-right align-middle font-medium text-muted-foreground">Actions</th>
                    </tr>
                </thead>
                <tbody class="[&_tr:last-child]:border-0">
                    @foreach ($products as $product)
                        <tr
                            class="border-b border-border transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <td class="p-6 align-middle">
                                <div class="flex items-center gap-3">
                                    @if ($product->image_path)
                                        <img src="{{ Storage::url($product->image_path) }}"
                                            class="h-10 w-10 rounded-md object-cover border border-border">
                                    @else
                                        <div
                                            class="h-10 w-10 rounded-md bg-muted flex items-center justify-center border border-border">
                                            <svg class="h-5 w-5 text-muted-foreground" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-foreground">{{ $product->name }}</div>
                                        <div class="text-muted-foreground text-xs">{{ $product->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6 align-middle">
                                <div
                                    class="inline-flex items-center rounded-md border border-border px-2.5 py-0.5 text-xs font-semibold text-muted-foreground bg-muted/50">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </div>
                                <div class="mt-2 flex flex-wrap gap-1">
                                    @if($product->product_type === 'preorder')
                                    <span class="inline-flex items-center rounded-md border border-blue-200 px-1.5 py-0.5 text-[10px] font-semibold text-blue-800 bg-blue-50">
                                        Preorder
                                    </span>
                                    @endif
                                    @if($product->shipping_type === 'free_shipping')
                                    <span class="inline-flex items-center rounded-md border border-green-200 px-1.5 py-0.5 text-[10px] font-semibold text-green-800 bg-green-50">
                                        Free Ship
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-6 align-middle font-medium">
                                ₦{{ number_format($product->price, 2) }}
                            </td>
                            <td class="p-6 align-middle">
                                @if ($product->stock_quantity > 10)
                                    <span class="text-brand-emerald font-medium">{{ $product->stock_quantity }} in
                                        stock</span>
                                @elseif($product->stock_quantity > 0)
                                    <span class="text-yellow-600 font-medium">Low stock
                                        ({{ $product->stock_quantity }})
                                    </span>
                                @else
                                    <span class="text-destructive font-medium">Out of stock</span>
                                @endif
                            </td>
                            <td class="p-6 align-middle">
                                @if ($product->is_active)
                                    <div
                                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold border-transparent bg-brand-emerald/10 text-brand-emerald">
                                        Active
                                    </div>
                                @else
                                    <div
                                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold border-transparent bg-destructive/10 text-destructive">
                                        Inactive
                                    </div>
                                @endif
                            </td>
                            <td class="p-6 align-middle text-right">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="edit({{ $product->id }})"
                                        class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-secondary hover:text-secondary-foreground h-9 w-9">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </button>
                                    <button wire:click="delete({{ $product->id }})"
                                        wire:confirm="Are you sure you want to delete this product?"
                                        class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-destructive/10 text-destructive h-9 w-9">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($products->count() == 0)
                        <tr>
                            <td colspan="6" class="p-10 text-center align-middle text-sm text-muted-foreground">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <div class="h-12 w-12 rounded-full bg-muted flex items-center justify-center">
                                        <svg class="h-6 w-6 text-muted-foreground" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4">
                                            </path>
                                        </svg>
                                    </div>
                                    <p>No products found. Click 'Add Product' to create one.</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="px-6 py-4 border-t border-border bg-muted/20">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Shadcn-style Modal -->
    @if ($isModalOpen)
        <div
            class="fixed inset-0 z-50 bg-background/80 backdrop-blur-sm flex items-center justify-center animate-in fade-in duration-200">
            <div class="fixed inset-0" wire:click="$set('isModalOpen', false)"></div>
            <div
                class="relative w-full max-w-2xl bg-card border border-border rounded-xl shadow-lg animate-in zoom-in-95 duration-200 overflow-hidden flex flex-col max-h-[90vh]">
                <form wire:submit.prevent="save" class="flex flex-col flex-1 min-h-0">
                    <div class="flex flex-col space-y-1.5 p-6 border-b border-border shrink-0">
                        <h3 class="font-semibold leading-none tracking-tight text-xl">
                            {{ $productId ? 'Edit Product' : 'Create Product' }}</h3>
                        <p class="text-sm text-muted-foreground">Fill in the details for your product below.</p>
                    </div>

                    <div class="p-6 space-y-4 overflow-y-auto flex-1">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label for="name" class="text-sm font-medium leading-none">Name</label>
                                <input wire:model="name" id="name" type="text"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                @error('name')
                                    <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="category_id" class="text-sm font-medium leading-none">Category</label>
                                <select wire:model="category_id" id="category_id"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                    <option value="">Select a category</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label for="product_type" class="text-sm font-medium leading-none">Product Type</label>
                                <select wire:model.live="product_type" id="product_type"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                    <option value="normal">Normal Product</option>
                                    <option value="preorder">Preorder Product</option>
                                </select>
                                @error('product_type') <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="shipping_type" class="text-sm font-medium leading-none">Shipping Configuration</label>
                                <select wire:model="shipping_type" id="shipping_type"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                    <option value="standard_fee">Standard Fee</option>
                                    <option value="free_shipping">Free Shipping</option>
                                </select>
                                @error('shipping_type') <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        @if($product_type === 'preorder')
                        <div class="rounded-lg border border-border p-4 bg-muted/30 space-y-4">
                            <h4 class="font-medium text-sm border-b border-border pb-2">Preorder Settings</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label for="preorder_deposit_type" class="text-sm font-medium leading-none">Upfront Payment</label>
                                    <select wire:model.live="preorder_deposit_type" id="preorder_deposit_type"
                                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                        <option value="">Select Type...</option>
                                        <option value="full_price">Full Price Upfront</option>
                                        <option value="percentage">Percentage Deposit</option>
                                        <option value="fixed_amount">Fixed Amount Deposit</option>
                                        <option value="pay_later">Pay $0 Upfront</option>
                                    </select>
                                    @error('preorder_deposit_type') <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label for="expected_arrival_date" class="text-sm font-medium leading-none">Expected Arrival Date</label>
                                    <input wire:model="expected_arrival_date" id="expected_arrival_date" type="date"
                                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                    @error('expected_arrival_date') <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            @if(in_array($preorder_deposit_type, ['percentage', 'fixed_amount']))
                            <div class="space-y-2">
                                <label for="preorder_deposit_value" class="text-sm font-medium leading-none">
                                    {{ $preorder_deposit_type === 'percentage' ? 'Deposit Percentage (%)' : 'Deposit Amount (₦)' }}
                                </label>
                                <input wire:model="preorder_deposit_value" id="preorder_deposit_value" type="number" step="0.01"
                                    class="flex h-10 w-full md:w-1/2 rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                @error('preorder_deposit_value') <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p> @enderror
                            </div>
                            @endif
                        </div>
                        @endif

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label for="price" class="text-sm font-medium leading-none">Price (₦)</label>
                                <input wire:model="price" id="price" type="number" step="0.01"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                @error('price')
                                    <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="stock_quantity" class="text-sm font-medium leading-none">Stock
                                    Quantity</label>
                                <input wire:model="stock_quantity" id="stock_quantity" type="number"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                                @error('stock_quantity')
                                    <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="available_at" class="text-sm font-medium leading-none">Scheduled Availability Date & Time (Optional)</label>
                            <input wire:model="available_at" id="available_at" type="datetime-local"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                            <p class="text-[0.8rem] text-muted-foreground">Leave blank to make the product available immediately.</p>
                            @error('available_at')
                                <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="description" class="text-sm font-medium leading-none">Description</label>
                            <textarea wire:model="description" id="description" rows="3"
                                class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"></textarea>
                            @error('description')
                                <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium leading-none">Product Image</label>
                            <div class="flex items-center gap-4">
                                @if ($image)
                                    <img src="{{ $image->temporaryUrl() }}"
                                        class="w-16 h-16 rounded-md object-cover border border-border">
                                @elseif ($existingImage)
                                    <img src="{{ Storage::url($existingImage) }}"
                                        class="w-16 h-16 rounded-md object-cover border border-border">
                                @else
                                    <div
                                        class="w-16 h-16 rounded-md bg-muted flex items-center justify-center border border-border">
                                        <svg class="h-6 w-6 text-muted-foreground" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                                <input type="file" wire:model="image" id="image"
                                    class="text-sm text-muted-foreground file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-primary-foreground hover:file:bg-primary/90 cursor-pointer">
                            </div>
                            @error('image')
                                <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center space-x-2 pt-2">
                            <button type="button" wire:click="$toggle('is_active')"
                                class="peer inline-flex h-[24px] w-[44px] shrink-0 cursor-pointer items-center rounded-full border-2 border-transparent transition-colors {{ $is_active ? 'bg-primary' : 'bg-input' }}">
                                <span
                                    class="pointer-events-none block h-5 w-5 rounded-full bg-background shadow-lg ring-0 transition-transform {{ $is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                            </button>
                            <label class="text-sm font-medium leading-none cursor-pointer"
                                wire:click="$toggle('is_active')">
                                Active (Visible to customers)
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end p-6 border-t border-border bg-muted/20 gap-3 shrink-0">
                        <button type="button" wire:click="$set('isModalOpen', false)"
                            class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background border border-input hover:bg-accent hover:text-accent-foreground h-10 py-2 px-4">
                            Cancel
                        </button>
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background bg-primary text-primary-foreground hover:bg-primary/90 h-10 py-2 px-4">
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
