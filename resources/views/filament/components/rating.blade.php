<div class="flex items-center gap-1" role="img" aria-label="{{ $getState() }} out of 5 stars">
    @for ($star = 1; $star <= 5; $star++)
        <x-filament::icon
            :icon="$star <= $getState() ? 'heroicon-s-star' : 'heroicon-o-star'"
            class="size-4 text-primary-500"
        />
    @endfor
</div>
