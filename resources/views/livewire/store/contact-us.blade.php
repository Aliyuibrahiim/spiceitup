<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto bg-card border border-border rounded-lg shadow-sm p-8">
        <h1 class="text-3xl font-bold text-foreground mb-6 text-center">Contact Us</h1>
        <p class="text-muted-foreground text-center mb-8">
            Have a question or need assistance? Fill out the form below and we'll get back to you as soon as possible.
        </p>

        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <form wire:submit="submit" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-foreground mb-2">Full Name</label>
                    <input type="text" id="name" wire:model="name" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary disabled:cursor-not-allowed disabled:opacity-50">
                    @error('name') <span class="text-destructive text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-foreground mb-2">Phone Number</label>
                    <input type="text" id="phone" wire:model="phone" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary disabled:cursor-not-allowed disabled:opacity-50">
                    @error('phone') <span class="text-destructive text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-foreground mb-2">Email Address</label>
                <input type="email" id="email" wire:model="email" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary disabled:cursor-not-allowed disabled:opacity-50">
                @error('email') <span class="text-destructive text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Message -->
            <div>
                <label for="message" class="block text-sm font-medium text-foreground mb-2">Message</label>
                <textarea id="message" wire:model="message" rows="5" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary disabled:cursor-not-allowed disabled:opacity-50"></textarea>
                @error('message') <span class="text-destructive text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="w-full inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background bg-primary text-primary-foreground hover:bg-primary/90 h-10 py-2 px-4">
                    <span wire:loading.remove wire:target="submit">Send Message</span>
                    <span wire:loading wire:target="submit">Sending...</span>
                </button>
            </div>
        </form>
    </div>
</div>
