<?php

use Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire\TestBarcodeFormComponent;
use Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire\TestBarcodeRepeaterFormComponent;

use function Pest\Livewire\livewire;

function barcodeScannerModalHtml(string $schemaComponent = 'form.barcode', string $componentClass = TestBarcodeFormComponent::class): string
{
    $component = livewire($componentClass)
        ->call('mountAction', 'scanBarcode', [], ['schemaComponent' => $schemaComponent]);

    return $component->effects['partials']['action-modals'] ?? '';
}

describe('BarcodeInput Integration Tests', function () {
    describe('Component Rendering', function () {
        it('renders the form component successfully', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk();
        });

        it('renders barcode input field with correct type', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('type="text"', false)
                ->assertSee('inputmode="numeric"', false)
                ->assertDontSee('type="number"', false);
        });

        it('renders input with wire:model binding', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('wire:model="barcode"', false)
                ->assertSee('wire:model="productCode"', false);
        });

        it('renders input with correct id attribute', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('id="form.barcode"', false)
                ->assertSee('id="form.productCode"', false);
        });

        it('renders barcode input with label', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('Barcode')
                ->assertSee('Product Code');
        });

        it('renders required field indicator', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('required="required"', false);
        });
    });

    describe('CSS Classes', function () {
        it('renders icon with Filament icon class', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('fi-icon', false);
        });

        it('renders scanner trigger as a Filament icon button', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('fi-icon-btn', false);
        });

        it('disables the scanner trigger for disabled and read-only fields', function () {
            $html = livewire(TestBarcodeFormComponent::class)->html();

            $document = new DOMDocument;
            @$document->loadHTML($html);
            $xpath = new DOMXPath($document);

            $triggerFor = fn (string $id): ?DOMElement => $xpath->query(
                '//div[contains(concat(" ", normalize-space(@class), " "), " fi-input-wrp ")][.//input[@id="' . $id . '"]]//button[contains(@class, "fi-icon-btn")]'
            )->item(0);

            foreach (['form.disabledCode', 'form.readOnlyCode'] as $id) {
                $button = $triggerFor($id);

                expect($button)->not->toBeNull()
                    ->and($button->hasAttribute('disabled'))->toBeTrue();
            }

            $enabledButton = $triggerFor('form.barcode');

            expect($enabledButton)->not->toBeNull()
                ->and($enabledButton->hasAttribute('disabled'))->toBeFalse();
        });
    });

    describe('Modal Structure', function () {
        it('renders the scanner in a Filament action modal', function () {
            $html = barcodeScannerModalHtml();

            expect($html)->toContain('id="fi-')
                ->toContain('role="dialog"')
                ->toContain('aria-modal="true"')
                ->toContain('fi-modal');
        });

        it('renders modal header with scan label', function () {
            $html = barcodeScannerModalHtml();

            expect($html)->toContain('Scan Barcode');
        });

        it('renders scanner container div', function () {
            $html = barcodeScannerModalHtml();

            expect($html)->toContain('id="reader-form.barcode"');
        });

        it('renders close button in modal', function () {
            $html = barcodeScannerModalHtml();

            expect($html)->toContain('Close');
        });

        it('renders default scanner fps and qrbox', function () {
            $html = barcodeScannerModalHtml();

            expect($html)
                ->toContain('fps: 10')
                ->toContain('qrbox: { width: 250, height: 250 }');
        });

        it('renders configured scanner fps and qrbox', function () {
            $html = barcodeScannerModalHtml('form.configuredCode');

            expect($html)
                ->toContain('fps: 30')
                ->toContain('qrbox: { width: 300, height: 200 }');
        });
    });

    describe('Icon Rendering', function () {
        it('renders icon button with correct aria-label', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('aria-label="Scan QrCode"', false);
        });

        it('renders icon as SVG element', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('<svg', false)
                ->assertSee('</svg>', false);
        });

        it('renders icon button with correct styling', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('fi-icon-btn', false)
                ->assertSee('fi-size-md', false);
        });
    });

    describe('Alpine.js Integration', function () {
        it('renders Alpine data with scanner state and methods', function () {
            $html = barcodeScannerModalHtml();

            expect($html)
                ->toContain('x-data')
                ->toContain("inputId: 'form.barcode'")
                ->toContain("statePath: 'barcode'")
                ->toContain('stopScanning()')
                ->toContain('onScanSuccess(decodedText)')
                ->toContain('startCamera()');
        });

        it('renders x-load-js attribute for QR scanner library', function () {
            $html = barcodeScannerModalHtml();

            expect($html)
                ->toContain('x-load-js')
                ->toContain('html5-qrcode')
                ->toContain('barcode-scanner-js');
        });

        it('scopes modal-closed handling to this field modal', function () {
            $html = barcodeScannerModalHtml();

            expect($html)
                ->toContain('x-on:modal-closed.window="if ($event.detail.id === modalId) stopScanning()"')
                ->toContain('this.modalId = this.$root.closest(\'.fi-modal\')?.id ?? null');
        });

        it('runs scanner cleanup when the component element is destroyed', function () {
            $html = barcodeScannerModalHtml();

            expect($html)->toContain("destroy() {\n            this.destroyed = true;\n            this.stopScanning();\n        },");
        });

        it('awaits scanner cleanup after nulling the reference', function () {
            $html = barcodeScannerModalHtml();

            expect($html)
                ->toContain('const scanner = this.html5QrcodeScanner;')
                ->toContain('this.html5QrcodeScanner = null;')
                ->toContain('scanner.pause();')
                ->toContain('await scanner.clear();')
                ->toContain('await this.cleanupPromise;')
                ->toContain('token !== this.startToken')
                ->toContain('!this.$root.isConnected');
        });

        it('guards scanner handlers against disabled and read-only fields in the browser', function () {
            $html = barcodeScannerModalHtml();

            expect($html)
                ->toContain('isFieldLocked()')
                ->toContain('input.disabled')
                ->toContain('input.readOnly')
                ->toContain('if (this.isFieldLocked())')
                ->toContain('$wire.set(this.statePath, decodedText)');
        });
    });

    describe('Form Integration', function () {
        it('renders within Filament form wrapper', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('fi-fo-text-input', false)
                ->assertSee('fi-input-wrp', false);
        });

        it('renders input wrapper with suffix slot', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('fi-input-wrp-suffix', false);
        });

        it('renders wire:model binding attribute', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('wire:model', false);
        });

        it('renders with Filament input styling', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('fi-input', false);
        });
    });

    describe('Accessibility', function () {
        it('renders input with id attribute', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('id="form.', false);
        });

        it('renders button with type attribute', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('type="button"', false);
        });

        it('renders form with submit button', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('type="submit"', false)
                ->assertSee('Submit');
        });

        it('renders labels for form fields', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('for="form.barcode"', false)
                ->assertSee('for="form.productCode"', false);
        });
    });

    describe('Multiple Instances', function () {
        it('renders multiple barcode inputs independently', function () {
            $component = livewire(TestBarcodeFormComponent::class)
                ->assertOk();

            $component->assertSee('wire:model="barcode"', false)
                ->assertSee('wire:model="productCode"', false);
        });

        it('renders separate scanner containers for each instance', function () {
            expect(barcodeScannerModalHtml('form.barcode'))
                ->toContain('id="reader-form.barcode"')
                ->not->toContain('id="reader-form.productCode"');

            expect(barcodeScannerModalHtml('form.productCode'))
                ->toContain('id="reader-form.productCode"')
                ->not->toContain('id="reader-form.barcode"');
        });

        it('renders separate Alpine x-data contexts', function () {
            expect(barcodeScannerModalHtml('form.barcode'))
                ->toContain("inputId: 'form.barcode'")
                ->toContain("statePath: 'barcode'");

            expect(barcodeScannerModalHtml('form.productCode'))
                ->toContain("inputId: 'form.productCode'")
                ->toContain("statePath: 'productCode'");
        });
    });

    describe('Repeater Instances', function () {
        it('renders unique scanner ids for repeated fields with the same name', function () {
            $html = livewire(TestBarcodeRepeaterFormComponent::class)
                ->assertOk()
                ->html();

            expect($html)->toContain('form.items.0.code')
                ->toContain('form.items.1.code')
                ->not->toContain('id="scanner-container"');

            expect(barcodeScannerModalHtml('form.items.0.code', TestBarcodeRepeaterFormComponent::class))
                ->toContain('id="reader-form.items.0.code"')
                ->and(barcodeScannerModalHtml('form.items.1.code', TestBarcodeRepeaterFormComponent::class))
                ->toContain('id="reader-form.items.1.code"');
        });
    });
});
