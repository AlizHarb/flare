<?php

declare(strict_types=1);

namespace AlizHarb\Flare\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Toasts Livewire component for displaying toast notifications.
 *
 * This component manages the display of toast notifications and handles
 * positioning and expansion state based on configuration.
 */
final class Toasts extends Component
{
    /**
     * The position where toasts will be displayed.
     */
    public string $position = 'bottom end';

    /**
     * Whether toasts should be expanded by default.
     */
    public bool $expanded = true;

    /**
     * The maximum number of toasts to display.
     */
    public int $maxVisible = 999;

    /**
     * Initialize the toast component.
     */
    public function mount(?string $position = null, ?bool $expanded = null, ?int $maxVisible = null): void
    {
        $positionConfig = config('flare.position', 'bottom end');
        $maxVisibleConfig = config('flare.max_visible', 3);

        $this->position = $position ?? (is_string($positionConfig) ? $positionConfig : 'bottom end');
        $this->expanded = $expanded ?? (bool) config('flare.stack_expanded', false);
        $this->maxVisible = $maxVisible ?? (is_int($maxVisibleConfig) ? $maxVisibleConfig : 3);
    }

    /**
     * Render the toast component view.
     *
     * @return View The rendered toast view
     */
    public function render(): View
    {
        return view('flare::livewire.toasts');
    }
}
