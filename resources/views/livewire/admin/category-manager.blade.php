    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="space-y-1">
                <h1 class="text-3xl font-bold tracking-tight text-foreground">Categories</h1>
                <p class="text-muted-foreground">Manage product categories and hierarchy.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative">
                    <svg class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input wire:model.live="search" type="search" placeholder="Search categories..."
                        class="flex h-10 w-full md:w-64 rounded-md border border-input bg-transparent px-3 py-2 pl-9 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                </div>
                <button wire:click="create"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Category
                </button>
            </div>
        </div>

        <!-- Flash Message -->
        @if (session()->has('message'))
            <div
                class="rounded-lg border border-border bg-card p-4 shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-brand-emerald/10 flex items-center justify-center">
                        <svg class="h-4 w-4 text-brand-emerald" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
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
                            <th
                                class="h-12 px-6 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                                Name & Description</th>
                            <th
                                class="h-12 px-6 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                                Slug</th>
                            <th
                                class="h-12 px-6 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                                Status</th>
                            <th
                                class="h-12 px-6 text-right align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="[&_tr:last-child]:border-0">
                        @forelse($categories as $category)
                            <tr
                                class="border-b border-border transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                <td class="p-6 align-middle [&:has([role=checkbox])]:pr-0">
                                    <div class="font-semibold text-foreground">{{ $category->name }}</div>
                                    <div class="text-muted-foreground text-xs mt-1">
                                        {{ Str::limit($category->description, 50) ?: 'No description provided.' }}</div>
                                </td>
                                <td class="p-6 align-middle [&:has([role=checkbox])]:pr-0">
                                    <div
                                        class="inline-flex items-center rounded-md border border-border px-2.5 py-0.5 text-xs font-semibold text-muted-foreground bg-muted/50">
                                        {{ $category->slug }}
                                    </div>
                                </td>
                                <td class="p-6 align-middle [&:has([role=checkbox])]:pr-0">
                                    @if ($category->is_active)
                                        <div
                                            class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-brand-emerald/10 text-brand-emerald">
                                            Active
                                        </div>
                                    @else
                                        <div
                                            class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-destructive/10 text-destructive">
                                            Inactive
                                        </div>
                                    @endif
                                </td>
                                <td class="p-6 align-middle text-right [&:has([role=checkbox])]:pr-0">
                                    <div class="flex justify-end gap-2">
                                        <button wire:click="edit({{ $category->id }})"
                                            class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring hover:bg-secondary hover:text-secondary-foreground h-9 w-9">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button wire:click="delete({{ $category->id }})"
                                            wire:confirm="Are you sure you want to delete this category?"
                                            class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring hover:bg-destructive/10 text-destructive hover:text-destructive h-9 w-9">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-muted-foreground">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <svg class="w-12 h-12 text-muted-foreground/50" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                            </path>
                                        </svg>
                                        <p class="text-lg font-medium text-foreground">No categories found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($categories->hasPages())
                <div class="px-6 py-4 border-t border-border bg-muted/20">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>

        <!-- Shadcn-style Modal -->
        @if ($isModalOpen)
            <div
                class="fixed inset-0 z-50 bg-background/80 backdrop-blur-sm flex items-center justify-center animate-in fade-in duration-200">
                <div class="fixed inset-0" wire:click="$set('isModalOpen', false)"></div>
                <div
                    class="relative w-full max-w-lg bg-card border border-border rounded-xl shadow-lg animate-in zoom-in-95 duration-200 overflow-hidden flex flex-col max-h-[90vh]">
                    <form wire:submit.prevent="save" class="flex flex-col flex-1 min-h-0">
                        <div class="flex flex-col space-y-1.5 p-6 border-b border-border shrink-0">
                            <h3 class="font-semibold leading-none tracking-tight text-xl">
                                {{ $categoryId ? 'Edit Category' : 'Create Category' }}</h3>
                            <p class="text-sm text-muted-foreground">Make changes to your category here. Click save when
                                you're done.</p>
                        </div>

                        <div class="p-6 space-y-4 overflow-y-auto flex-1">
                            <div class="space-y-2">
                                <label for="name"
                                    class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Name</label>
                                <input wire:model="name" id="name" type="text"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                    placeholder="e.g. Spices">
                                @error('name')
                                    <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="description"
                                    class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">Description</label>
                                <textarea wire:model="description" id="description" rows="3"
                                    class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                    placeholder="Optional details..."></textarea>
                                @error('description')
                                    <p class="text-[0.8rem] font-medium text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center space-x-2 pt-2">
                                <button type="button" wire:click="$toggle('is_active')"
                                    class="peer inline-flex h-[24px] w-[44px] shrink-0 cursor-pointer items-center rounded-full border-2 border-transparent transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background disabled:cursor-not-allowed disabled:opacity-50 {{ $is_active ? 'bg-primary' : 'bg-input' }}">
                                    <span
                                        class="pointer-events-none block h-5 w-5 rounded-full bg-background shadow-lg ring-0 transition-transform {{ $is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                </button>
                                <label
                                    class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 cursor-pointer"
                                    wire:click="$toggle('is_active')">
                                    Active (Visible to customers)
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center justify-end p-6 border-t border-border bg-muted/20 gap-3 shrink-0">
                            <button type="button" wire:click="$set('isModalOpen', false)"
                                class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background border border-input hover:bg-accent hover:text-accent-foreground h-10 py-2 px-4">
                                Cancel
                            </button>
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background bg-primary text-primary-foreground hover:bg-primary/90 h-10 py-2 px-4">
                                Save changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
