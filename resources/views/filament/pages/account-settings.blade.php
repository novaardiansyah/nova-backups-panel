<x-filament-panels::page>
  <form wire:submit="save">
    {{ $this->form }}

    <div class="flex justify-end" style="margin-top: 1.5rem;">
      <x-filament::button type="submit">
        {{ __('Save Changes') }}
      </x-filament::button>
    </div>
  </form>
</x-filament-panels::page>
