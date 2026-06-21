<span
    class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-primary text-[10px] font-bold text-primary-foreground transition-all duration-300 {{ $count > 0 ? 'scale-100 opacity-100' : 'scale-0 opacity-0' }}">
    {{ $count > 0 ? $count : '' }}
</span>
