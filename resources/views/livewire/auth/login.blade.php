<div class="bg-card  border border-border shadow-sm rounded-xl p-8">
    <div class="text-center space-y-2 mb-8">
        <h1 class="text-2xl font-semibold tracking-tight text-foreground">Welcome back</h1>
        <p class="text-sm text-muted-foreground">Enter your credentials to access your account</p>
    </div>

    <form wire:submit="login" class="space-y-5">

        <!-- Email Input -->
        <div class="space-y-2">
            <label for="email" class="text-sm font-medium leading-none text-foreground">Email</label>
            <input wire:model="email" id="email" type="email" required autofocus
                class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 transition-all duration-200"
                placeholder="name@example.com">
            @error('email')
                <span class="text-xs text-destructive">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password Input -->
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label for="password" class="text-sm font-medium leading-none text-foreground">Password</label>
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-primary hover:underline">Forgot password?</a>
            </div>
            <input wire:model="password" id="password" type="password" required
                class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 transition-all duration-200">
            @error('password')
                <span class="text-xs text-destructive">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit"
            class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 w-full mt-2">
            <span wire:loading.remove wire:target="login">Sign In</span>
            <span wire:loading wire:target="login" class="flex items-center gap-2">
                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                Signing in...
            </span>
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-muted-foreground">
        Don't have an account? <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">Sign up</a>
    </div>
</div>
