<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components;

use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;

class BarcodeInput extends TextInput
{
    protected ?string $icon = null;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->inputMode('numeric');
        $this->numeric();

        $label = $this->getLabel() ?? __('filament-barcode-scanner-field::barcode-scanner-field.field.default_label');
        if ($label instanceof Htmlable) {
            $label = $label->toHtml();
        }

        // __() is typed string|array for all keys; a leaf label key is always a string.
        $label = is_string($label) ? strtolower($label) : '';
        $this->placeholder(
            __('filament-barcode-scanner-field::barcode-scanner-field.field.placeholder_prefix')
            . $label
            . __('filament-barcode-scanner-field::barcode-scanner-field.field.placeholder_suffix')
        );

        $scanLabel = __('filament-barcode-scanner-field::barcode-scanner-field.actions.scan_qrcode');
        $closeLabel = __('filament-barcode-scanner-field::barcode-scanner-field.modal.close_button');

        $this->suffixAction(
            Action::make('scanBarcode')
                ->icon(fn (BarcodeInput $component): string => $component->getIcon())
                ->label(is_string($scanLabel) ? $scanLabel : '')
                ->disabled(fn (BarcodeInput $component): bool => $component->isDisabled() || $component->isReadOnly())
                ->modalHeading(function (BarcodeInput $component): string {
                    $label = $component->getLabel() ?? __('filament-barcode-scanner-field::barcode-scanner-field.modal.default_label');
                    if ($label instanceof Htmlable) {
                        $label = $label->toHtml();
                    }

                    $heading = __('filament-barcode-scanner-field::barcode-scanner-field.modal.title', [
                        'label' => is_string($label) ? $label : '',
                    ]);

                    return is_string($heading) ? $heading : '';
                })
                ->modalWidth('lg')
                ->modalSubmitAction(false)
                ->modalCancelActionLabel(is_string($closeLabel) ? $closeLabel : '')
                ->modalContent(fn (BarcodeInput $component): View => view('filament-barcode-scanner-field::components.scanner-modal', [
                    'id' => $component->getId(),
                    'statePath' => $component->getStatePath(),
                ])),
        );
    }

    /**
     * Barcode identifiers are digit strings, not numbers. Keep the text state and
     * only restrict accepted characters; never coerce the value to a number.
     */
    #[\Override]
    public function numeric(bool | Closure $condition = true): static
    {
        $this->rule('regex:/^[0-9]*$/', $condition);

        return $this;
    }

    #[\Override]
    public function integer(bool | Closure $condition = true): static
    {
        return $this->numeric($condition);
    }

    public function icon(string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function getIcon(): string
    {
        return $this->icon ?? 'heroicon-m-qr-code';
    }
}
