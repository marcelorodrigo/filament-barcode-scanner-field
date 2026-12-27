<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components;

use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use InvalidArgumentException;

class BarcodeInput extends TextInput
{
    protected ?string $icon = null;

    protected bool | Closure $acceptsDigitsOnly = true;

    protected ?int $fps = null;

    protected ?int $qrboxWidth = null;

    protected ?int $qrboxHeight = null;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->inputMode(fn (BarcodeInput $component): ?string => $component->acceptsDigitsOnly() ? 'numeric' : null);
        $this->rule('regex:/^[0-9]*\z/', fn (BarcodeInput $component): bool => $component->acceptsDigitsOnly());

        $label = strtolower($this->labelText('filament-barcode-scanner-field::barcode-scanner-field.field.default_label'));
        $this->placeholder(
            $this->translation('filament-barcode-scanner-field::barcode-scanner-field.field.placeholder_prefix')
            . $label
            . $this->translation('filament-barcode-scanner-field::barcode-scanner-field.field.placeholder_suffix')
        );

        $this->suffixAction(
            Action::make('scanBarcode')
                ->icon(fn (BarcodeInput $component): string => $component->getIcon())
                ->label($this->translation('filament-barcode-scanner-field::barcode-scanner-field.actions.scan_qrcode'))
                ->disabled(fn (BarcodeInput $component): bool => $component->isDisabled() || $component->isReadOnly())
                ->modalHeading(function (BarcodeInput $component): string {
                    return $this->translation(
                        'filament-barcode-scanner-field::barcode-scanner-field.modal.title',
                        ['label' => $component->labelText('filament-barcode-scanner-field::barcode-scanner-field.modal.default_label')],
                    );
                })
                ->modalWidth('lg')
                ->modalSubmitAction(false)
                ->modalCancelActionLabel($this->translation('filament-barcode-scanner-field::barcode-scanner-field.modal.close_button'))
                ->modalContent(fn (BarcodeInput $component): View => view('filament-barcode-scanner-field::components.scanner-modal', [
                    'id' => $component->getId(),
                    'statePath' => $component->getStatePath(),
                    'fps' => $component->getFps(),
                    'qrbox' => $component->getQrbox(),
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
        $this->acceptsDigitsOnly = $condition;

        return $this;
    }

    #[\Override]
    public function integer(bool | Closure $condition = true): static
    {
        return $this->numeric($condition);
    }

    protected function acceptsDigitsOnly(): bool
    {
        return (bool) $this->evaluate($this->acceptsDigitsOnly);
    }

    protected function labelText(string $defaultKey): string
    {
        $label = $this->getLabel() ?? $this->translation($defaultKey);
        if ($label instanceof Htmlable) {
            $label = $label->toHtml();
        }

        return $label;
    }

    /**
     * @param  array<string, string>  $replace
     */
    protected function translation(string $key, array $replace = []): string
    {
        // __() is typed string|array for all keys; leaf translation keys are always strings.
        $translation = __($key, $replace);

        return is_string($translation) ? $translation : '';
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

    public function fps(?int $fps): static
    {
        if ($fps !== null && $fps < 1) {
            throw new InvalidArgumentException('FPS must be at least 1.');
        }

        $this->fps = $fps;

        return $this;
    }

    public function getFps(): int
    {
        return $this->fps ?? 10;
    }

    public function qrbox(int $width, ?int $height = null): static
    {
        $height ??= $width;

        if ($width < 50 || $height < 50) {
            throw new InvalidArgumentException('QR box dimensions must be at least 50 pixels.');
        }

        $this->qrboxWidth = $width;
        $this->qrboxHeight = $height;

        return $this;
    }

    /**
     * @return array<string, int>
     */
    public function getQrbox(): array
    {
        return [
            'width' => $this->qrboxWidth ?? 250,
            'height' => $this->qrboxHeight ?? 250,
        ];
    }
}
