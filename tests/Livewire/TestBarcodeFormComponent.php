<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Livewire\Component;
use Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components\BarcodeInput;

class TestBarcodeFormComponent extends Component implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    public string $barcode = '';

    public string $productCode = '';

    public string $disabledCode = '';

    public string $readOnlyCode = '';

    public string $configuredCode = '';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                BarcodeInput::make('barcode')
                    ->label('Barcode')
                    ->required(),
                BarcodeInput::make('productCode')
                    ->label('Product Code')
                    ->icon('heroicon-o-check-circle'),
                BarcodeInput::make('disabledCode')
                    ->label('Disabled Code')
                    ->disabled(),
                BarcodeInput::make('readOnlyCode')
                    ->label('Read Only Code')
                    ->readOnly(),
                BarcodeInput::make('configuredCode')
                    ->label('Configured Code')
                    ->fps(30)
                    ->qrbox(300, 200),
            ]);
    }

    public function submitForm(): void
    {
        $this->form->validate();
    }

    public function render()
    {
        return view('livewire.test-barcode-form-component');
    }
}
