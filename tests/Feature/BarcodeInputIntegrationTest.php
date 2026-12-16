<?php

use Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire\TestBarcodeFormComponent;
use Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire\TestBarcodeRepeaterFormComponent;

use function Pest\Livewire\livewire;

describe('BarcodeInput Integration Tests', function () {
    describe('Component Rendering', function () {
        it('renders the form component successfully', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk();
        });

        it('renders barcode input field with correct type', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('type="text"', false);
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
        it('renders modal with correct ID based on field ID', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('id="qrcode-scanner-modal-form.barcode"', false)
                ->assertSee('id="qrcode-scanner-modal-form.productCode"', false);
        });

        it('renders modal header with scan label', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('Scan Barcode')
                ->assertSee('Scan Product Code');
        });

        it('renders scanner container div', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('id="reader-form.barcode"', false)
                ->assertSee('id="reader-form.productCode"', false);
        });

        it('renders close button in modal', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('Close');
        });

        it('renders modal with correct ARIA attributes', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('aria-modal="true"', false)
                ->assertSee('role="dialog"', false);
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
        it('renders x-data attribute for Alpine component', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('x-data', false);
        });

        it('renders x-load-js attribute for QR scanner library', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('x-load-js', false)
                ->assertSee('html5-qrcode', false);
        });

        it('renders x-on directive for modal events', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('x-on:close-modal', false);
        });

        it('renders Alpine methods in x-data', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('openScannerModal', false)
                ->assertSee('closeScannerModal', false)
                ->assertSee('onScanSuccess', false);
        });

        it('guards scanner handlers against disabled and read-only fields in the browser', function () {
            $html = livewire(TestBarcodeFormComponent::class)->html();

            $document = new DOMDocument;
            @$document->loadHTML($html);
            $xpath = new DOMXPath($document);

            $alpineDataFor = fn (string $inputId): string => $xpath->query(
                '//input[@id="' . $inputId . '"]/ancestor::*[@x-data][1]'
            )->item(0)->getAttribute('x-data');

            $methodBody = function (string $source, string $method): string {
                expect(preg_match('/' . preg_quote($method, '/') . '\([^)]*\)\s*\{(.*?)\n {8}\},?/s', $source, $matches))->toBe(1, "No match for {$method} in: {$source}");

                return $matches[1];
            };

            $guard = 'if (this.isFieldLocked())';

            foreach (['barcode', 'disabledCode', 'readOnlyCode'] as $field) {
                $alpineData = $alpineDataFor('form.' . $field);

                expect($alpineData)
                    ->toContain('isFieldLocked()')
                    ->toContain('input.disabled')
                    ->toContain('input.readOnly')
                    ->and($alpineData)->toContain("\$wire.set('{$field}', decodedText)");

                $openBody = $methodBody($alpineData, 'openScannerModal');
                $scanBody = $methodBody($alpineData, 'onScanSuccess');
                $cameraBody = $methodBody($alpineData, 'startCamera');

                expect(strpos($openBody, $guard))->not->toBeFalse()
                    ->and(strpos($openBody, $guard))->toBeLessThan(strpos($openBody, '$dispatch'))
                    ->and(strpos($scanBody, $guard))->not->toBeFalse()
                    ->and(strpos($scanBody, $guard))->toBeLessThan(strpos($scanBody, '$wire.set'))
                    ->and(strpos($cameraBody, $guard))->not->toBeFalse()
                    ->and(strpos($cameraBody, $guard))->toBeLessThan(strpos($cameraBody, 'new Html5QrcodeScanner'));
            }
        });
    });

    describe('Form Integration', function () {
        it('renders within Filament form wrapper', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('fi-fo-text-input-wrp', false);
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

            // Should have two different input fields with wire:model
            $component->assertSee('wire:model="barcode"', false)
                ->assertSee('wire:model="productCode"', false);

            // Should have two different modals
            $component->assertSee('qrcode-scanner-modal-form.barcode', false)
                ->assertSee('qrcode-scanner-modal-form.productCode', false);
        });

        it('renders separate scanner containers for each instance', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('id="reader-form.barcode"', false)
                ->assertSee('id="reader-form.productCode"', false);
        });

        it('renders separate Alpine x-data contexts', function () {
            livewire(TestBarcodeFormComponent::class)
                ->assertOk()
                ->assertSee('qrcode-scanner-modal-form.barcode', false)
                ->assertSee('qrcode-scanner-modal-form.productCode', false);
        });
    });

    describe('Repeater Instances', function () {
        it('renders unique reader and modal ids for repeated fields with the same name', function () {
            $html = livewire(TestBarcodeRepeaterFormComponent::class)
                ->assertOk()
                ->html();

            preg_match_all('/id="(reader-[^"]+)"/', $html, $readers);
            // Filament's modal template renders its id more than once (plus a .heading suffix)
            preg_match_all('/id="(qrcode-scanner-modal-[^"]+)"/', $html, $modals);

            expect($readers[1])->toHaveCount(2)
                ->and(array_unique($readers[1]))->toHaveCount(2)
                ->and(array_values(array_unique($modals[1])))->toBe([
                    'qrcode-scanner-modal-form.items.0.code',
                    'qrcode-scanner-modal-form.items.0.code.heading',
                    'qrcode-scanner-modal-form.items.1.code',
                    'qrcode-scanner-modal-form.items.1.code.heading',
                ]);
        });

        it('does not render duplicate static ids', function () {
            $html = livewire(TestBarcodeRepeaterFormComponent::class)
                ->assertOk()
                ->html();

            preg_match_all('/id="(scanner-container[^"]*)"/', $html, $ids);

            expect($ids[1])->toBeEmpty();
        });
    });
});
