<x-filament-panels::page>
    <form wire:submit.prevent="save">
        <x-filament::actions :actions="$this->getFormActions()" />
    </form>
    {{ $this->form }}
</x-filament-panels::page>
