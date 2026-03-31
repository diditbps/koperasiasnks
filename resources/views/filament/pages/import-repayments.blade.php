<x-filament-panels::page>
    <form wire:submit.prevent="submit">
        {{ $this->form }}

        <div class="mt-6 flex items-center gap-3">
            <x-filament::button type="submit" color="success">
                Mulai Import
            </x-filament::button>

            <x-filament::button :href="\App\Filament\Resources\LoanRepaymentResource::getUrl('index')" tag="a" color="gray">
                Batal
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
