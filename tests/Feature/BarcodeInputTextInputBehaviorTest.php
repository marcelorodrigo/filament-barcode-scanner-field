<?php

use Marcelorodrigo\FilamentBarcodeScannerField\Tests\Livewire\TestBarcodeBehaviorFormComponent;

use function Pest\Livewire\livewire;

describe('BarcodeInput TextInput behavior', function () {
    it('renders native text inputs with a numeric keyboard hint and no number inputs', function () {
        $html = livewire(TestBarcodeBehaviorFormComponent::class)
            ->assertOk()
            ->html();

        $document = new DOMDocument;
        @$document->loadHTML($html);
        $xpath = new DOMXPath($document);

        foreach (['barcode', 'numericBarcode', 'configuredBarcode'] as $field) {
            $input = $xpath->query('//input[@id="form.' . $field . '"]')->item(0);

            expect($input)->not->toBeNull()
                ->and($input->getAttribute('type'))->toBe('text')
                ->and($input->getAttribute('inputmode'))->toBe('numeric');
        }

        expect($html)->not->toContain('type="number"');
    });

    it('composes configured TextInput features with the scanner suffix action', function () {
        $html = livewire(TestBarcodeBehaviorFormComponent::class)
            ->assertOk()
            ->html();

        $document = new DOMDocument;
        @$document->loadHTML($html);
        $xpath = new DOMXPath($document);

        $wrapper = $xpath->query(
            '//input[@id="form.configuredBarcode"]/ancestor::div[contains(concat(" ", normalize-space(@class), " "), " fi-input-wrp ")][1]'
        )->item(0);

        expect($wrapper)->not->toBeNull();

        $wrapperHtml = $document->saveHTML($wrapper);

        expect($wrapperHtml)
            ->toContain('autocomplete="off"')
            ->toContain('list="form.configuredBarcode-list"')
            ->toContain('x-mask="9999999999999"')
            ->toContain('<datalist id="form.configuredBarcode-list">')
            ->toContain('<option value="0012345678905">')
            ->toContain('<option value="4006381333931">')
            ->toContain('SKU')
            ->toContain('digits');

        $labels = [];

        foreach ($xpath->query('.//button', $wrapper) as $button) {
            $labels[] = $button->getAttribute('aria-label');
        }

        expect($labels)->toContain('Scan QrCode', 'Copy', 'Extra action');
    });

    it('preserves leading zeroes from manually entered barcodes', function () {
        livewire(TestBarcodeBehaviorFormComponent::class)
            ->set('barcode', '0012345678905')
            ->assertSet('barcode', '0012345678905')
            ->call('submitForm')
            ->assertHasNoErrors();
    });

    it('preserves leading zeroes when numeric validation is configured', function () {
        livewire(TestBarcodeBehaviorFormComponent::class)
            ->set('barcode', '123')
            ->set('numericBarcode', '000123')
            ->assertSet('numericBarcode', '000123')
            ->call('submitForm')
            ->assertHasNoErrors();
    });

    it('rejects non-digit barcode values without coercing the state to a number', function () {
        livewire(TestBarcodeBehaviorFormComponent::class)
            ->set('barcode', '12AB')
            ->call('submitForm')
            ->assertHasErrors(['barcode']);

        livewire(TestBarcodeBehaviorFormComponent::class)
            ->set('barcode', '123')
            ->set('numericBarcode', '12AB')
            ->call('submitForm')
            ->assertHasErrors(['numericBarcode']);
    });

    it('rejects barcode values with a trailing newline', function () {
        livewire(TestBarcodeBehaviorFormComponent::class)
            ->set('barcode', "0012345678905\n")
            ->call('submitForm')
            ->assertHasErrors(['barcode']);
    });

    it('allows disabling digit-only validation while keeping string state', function () {
        livewire(TestBarcodeBehaviorFormComponent::class)
            ->set('barcode', '123')
            ->set('alphanumericBarcode', 'AB-12')
            ->assertSet('alphanumericBarcode', 'AB-12')
            ->call('submitForm')
            ->assertHasNoErrors();
    });
});
