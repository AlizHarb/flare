{{-- Flare Toasts Component - Wrapper for Livewire component --}}
<livewire:flare-toasts
    :position="$position ?? config('flare.position', 'bottom end')"
    :expanded="$expanded ?? (bool) config('flare.stack_expanded', false)"
    :max-visible="$maxVisible ?? (int) config('flare.max_visible', 3)"
>
    {{ $slot ?? '' }}
</livewire:flare-toasts>
