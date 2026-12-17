<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire;

use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components\BarcodeInput;

class TestBarcodeBehaviorFormComponent extends Component implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    public string $barcode = '';

    public string $numericBarcode = '';

    public string $configuredBarcode = '';

    public string $alphanumericBarcode = '';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                BarcodeInput::make('barcode')
                    ->label('Barcode')
                    ->required(),
                BarcodeInput::make('numericBarcode')
                    ->label('Numeric Code')
                    ->numeric(),
                BarcodeInput::make('alphanumericBarcode')
                    ->label('Alphanumeric Code')
                    ->numeric(false),
                BarcodeInput::make('configuredBarcode')
                    ->label('Configured Code')
                    ->datalist(['0012345678905', '4006381333931'])
                    ->autocomplete('off')
                    ->mask('9999999999999')
                    ->copyable()
                    ->prefix('SKU')
                    ->suffix('digits')
                    ->suffixAction(
                        Action::make('extraSuffix')
                            ->label('Extra action')
                    ),
            ]);
    }

    public function submitForm(): void
    {
        $this->form->validate();
    }

    public function render(): View
    {
        return view('livewire.test-barcode-form-component');
    }
}
