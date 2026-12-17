<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components\BarcodeInput;

class TestBarcodeRepeaterFormComponent extends Component implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    /** @var array<int, array<string, string>> */
    public array $items = [
        ['code' => ''],
        ['code' => ''],
    ];

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Repeater::make('items')
                    ->schema([
                        BarcodeInput::make('code'),
                    ]),
            ]);
    }

    public function render(): View
    {
        return view('livewire.test-barcode-form-component');
    }
}
