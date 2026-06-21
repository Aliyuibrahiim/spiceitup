<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8">
    <h2 class="text-3xl font-bold tracking-tight text-foreground mb-8">My Profile</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Personal Information -->
        <div class="md:col-span-2">
            <div class="bg-card border border-border shadow-sm rounded-xl p-6">
                <h3 class="text-lg font-medium leading-6 text-foreground mb-4">Personal Information</h3>
                <p class="text-sm text-muted-foreground mb-6">Update your account's profile information and default shipping address.</p>

                @if (session()->has('profile_message'))
                    <div class="mb-4 rounded-md border border-brand-emerald/20 bg-brand-emerald/10 p-4">
                        <p class="text-sm font-medium text-brand-emerald">{{ session('profile_message') }}</p>
                    </div>
                @endif

                <form wire:submit="updateProfile" class="space-y-5">
                    
                    <div>
                        <label class="block text-sm font-medium text-foreground">Email Address</label>
                        <input type="text" disabled value="{{ $email }}" class="mt-1 flex h-10 w-full rounded-md border border-input bg-gray-50 px-3 py-2 text-sm text-muted-foreground cursor-not-allowed">
                        <p class="mt-1 text-xs text-muted-foreground">Your email address cannot be changed.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="name" class="text-sm font-medium leading-none text-foreground">Full Name</label>
                            <input wire:model="name" id="name" type="text"
                                class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                            @error('name') <span class="text-xs text-destructive">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="phone" class="text-sm font-medium leading-none text-foreground">Phone Number</label>
                            <input wire:model="phone" id="phone" type="text"
                                class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                            @error('phone') <span class="text-xs text-destructive">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="address" class="text-sm font-medium leading-none text-foreground">Street Address</label>
                        <input wire:model="address" id="address" type="text"
                            class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                        @error('address') <span class="text-xs text-destructive">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="city" class="text-sm font-medium leading-none text-foreground">City</label>
                            <input wire:model="city" id="city" type="text"
                                class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                            @error('city') <span class="text-xs text-destructive">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="state" class="text-sm font-medium leading-none text-foreground">State</label>
                            <input wire:model="state" id="state" type="text"
                                class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                            @error('state') <span class="text-xs text-destructive">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-border mt-6">
                        <button type="submit"
                            class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                            <span wire:loading.remove wire:target="updateProfile">Save Changes</span>
                            <span wire:loading wire:target="updateProfile">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password -->
        <div class="md:col-span-1">
            <div class="bg-card border border-border shadow-sm rounded-xl p-6">
                <h3 class="text-lg font-medium leading-6 text-foreground mb-4">Update Password</h3>
                <p class="text-sm text-muted-foreground mb-6">Ensure your account is using a long, random password to stay secure.</p>

                @if (session()->has('password_message'))
                    <div class="mb-4 rounded-md border border-brand-emerald/20 bg-brand-emerald/10 p-4">
                        <p class="text-sm font-medium text-brand-emerald">{{ session('password_message') }}</p>
                    </div>
                @endif

                <form wire:submit="updatePassword" class="space-y-5">
                    
                    <div class="space-y-2">
                        <label for="current_password" class="text-sm font-medium leading-none text-foreground">Current Password</label>
                        <input wire:model="current_password" id="current_password" type="password" required
                            class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                        @error('current_password') <span class="text-xs text-destructive">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="new_password" class="text-sm font-medium leading-none text-foreground">New Password</label>
                        <input wire:model="new_password" id="new_password" type="password" required
                            class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                        @error('new_password') <span class="text-xs text-destructive">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="new_password_confirmation" class="text-sm font-medium leading-none text-foreground">Confirm New Password</label>
                        <input wire:model="new_password_confirmation" id="new_password_confirmation" type="password" required
                            class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-all duration-200">
                    </div>

                    <div class="flex justify-end pt-4 border-t border-border mt-6">
                        <button type="submit"
                            class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                            <span wire:loading.remove wire:target="updatePassword">Update Password</span>
                            <span wire:loading wire:target="updatePassword">Updating...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
