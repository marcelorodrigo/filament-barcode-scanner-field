<?php

use Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components\BarcodeInput;

describe('BarcodeInput Unit Tests', function () {
    describe('Creation and Basic Configuration', function () {
        it('creates a barcode input instance', function () {
            $component = BarcodeInput::make('barcode');

            expect($component)->toBeInstanceOf(BarcodeInput::class);
        });

        it('returns the correct name', function () {
            $component = BarcodeInput::make('barcode');

            expect($component->getName())->toBe('barcode');
        });

        it('uses text input semantics with a numeric keyboard hint', function () {
            $component = BarcodeInput::make('barcode');

            expect($component->getType())->toBe('text')
                ->and($component->getInputMode())->toBe('numeric');
        });
    });

    describe('Icon Configuration', function () {
        it('sets icon via icon method', function () {
            $component = BarcodeInput::make('barcode')
                ->icon('heroicon-o-sparkles');

            expect($component->getIcon())->toBe('heroicon-o-sparkles');
        });

        it('returns static instance for method chaining', function () {
            $component = BarcodeInput::make('barcode');
            $result = $component->icon('heroicon-o-sparkles');

            expect($result)->toBeInstanceOf(BarcodeInput::class);
            expect($result)->toBe($component);
        });

        it('supports multiple icon changes', function () {
            $component = BarcodeInput::make('barcode')
                ->icon('heroicon-o-sparkles')
                ->icon('heroicon-o-check-circle');

            expect($component->getIcon())->toBe('heroicon-o-check-circle');
        });

        it('returns default icon when none set', function () {
            $component = BarcodeInput::make('barcode');

            expect($component->getIcon())->toBe('heroicon-m-qr-code');
        });

        it('icon method does not affect extra attributes', function () {
            $component = BarcodeInput::make('barcode')
                ->extraAttributes(['class' => 'custom-class'])
                ->icon('heroicon-o-sparkles');

            $attributes = $component->getExtraAttributes();
            expect($attributes)->not->toHaveKey('icon');
            expect($attributes)->toHaveKey('class', 'custom-class');
        });
    });

    describe('Placeholder Setup', function () {
        it('sets placeholder from label', function () {
            $component = BarcodeInput::make('barcode')
                ->label('Barcode');

            expect($component->getPlaceholder())->toContain('barcode');
        });

        it('sets placeholder from name when no label', function () {
            $component = BarcodeInput::make('barcode');

            expect($component->getPlaceholder())->toContain('barcode');
        });

        it('converts label to lowercase in placeholder', function () {
            $component = BarcodeInput::make('code')
                ->label('Code');

            $placeholder = $component->getPlaceholder();
            expect($placeholder)->toBe('Enter code...');
        });

        it('can override placeholder', function () {
            $component = BarcodeInput::make('barcode')
                ->placeholder('Custom placeholder');

            expect($component->getPlaceholder())->toBe('Custom placeholder');
        });
    });

    describe('Fluent API', function () {
        it('supports chaining multiple configuration methods', function () {
            $component = BarcodeInput::make('barcode')
                ->label('Barcode')
                ->required()
                ->disabled()
                ->icon('heroicon-o-qr-code');

            expect($component->getName())->toBe('barcode');
            expect($component->getLabel())->toBe('Barcode');
            expect($component->isRequired())->toBeTrue();
            expect($component->isDisabled())->toBeTrue();
            expect($component->getIcon())->toBe('heroicon-o-qr-code');
        });
    });

    describe('TextInput Inheritance', function () {
        it('inherits TextInput properties', function () {
            $component = BarcodeInput::make('barcode');

            expect(method_exists($component, 'placeholder'))->toBeTrue();
            expect(method_exists($component, 'required'))->toBeTrue();
            expect(method_exists($component, 'disabled'))->toBeTrue();
            expect(method_exists($component, 'label'))->toBeTrue();
        });

        it('supports TextInput configuration methods', function () {
            $component = BarcodeInput::make('barcode')
                ->minLength(3)
                ->maxLength(50);

            expect($component->getMinLength())->toBe(3);
            expect($component->getMaxLength())->toBe(50);
        });

        it('keeps text input semantics when numeric validation is configured', function () {
            $component = BarcodeInput::make('barcode')
                ->required()
                ->minLength(5)
                ->numeric();

            expect($component->isRequired())->toBeTrue()
                ->and($component->getMinLength())->toBe(5)
                ->and($component->getType())->toBe('text')
                ->and($component->getInputMode())->toBe('numeric');
        });
    });

    describe('Htmlable Label Handling', function () {
        it('handles string labels correctly', function () {
            $component = BarcodeInput::make('barcode')
                ->label('Simple Label');

            expect($component->getLabel())->toBe('Simple Label');
        });
    });

    describe('Scanner Configuration', function () {
        it('uses default scanner settings', function () {
            $component = BarcodeInput::make('barcode');

            expect($component->getFps())->toBe(10)
                ->and($component->getQrbox())->toBe(['width' => 250, 'height' => 250]);
        });

        it('sets frames per second', function () {
            $component = BarcodeInput::make('barcode');

            expect($component->fps(30))->toBe($component)
                ->and($component->getFps())->toBe(30);
        });

        it('sets qrbox width and height', function () {
            $component = BarcodeInput::make('barcode');

            expect($component->qrbox(300, 200))->toBe($component)
                ->and($component->getQrbox())->toBe(['width' => 300, 'height' => 200]);
        });

        it('defaults qrbox height to width when omitted', function () {
            $component = BarcodeInput::make('barcode')
                ->qrbox(300);

            expect($component->getQrbox())->toBe(['width' => 300, 'height' => 300]);
        });

        it('accepts minimum scanner settings', function () {
            $component = BarcodeInput::make('barcode')
                ->fps(1)
                ->qrbox(50);

            expect($component->getFps())->toBe(1)
                ->and($component->getQrbox())->toBe(['width' => 50, 'height' => 50]);
        });

        it('rejects fps below 1', function () {
            expect(fn () => BarcodeInput::make('barcode')->fps(0))
                ->toThrow(InvalidArgumentException::class);
        });

        it('rejects qrbox dimensions below 50', function () {
            expect(fn () => BarcodeInput::make('barcode')->qrbox(49))
                ->toThrow(InvalidArgumentException::class)
                ->and(fn () => BarcodeInput::make('barcode')->qrbox(100, 49))
                ->toThrow(InvalidArgumentException::class);
        });
    });

    describe('Extra Attributes Management', function () {
        it('gets extra attributes', function () {
            $component = BarcodeInput::make('barcode')
                ->extraAttributes(['data-test' => 'value']);

            $attributes = $component->getExtraAttributes();
            expect($attributes['data-test'])->toBe('value');
        });

        it('icon is stored separately from extra attributes', function () {
            $component = BarcodeInput::make('barcode')
                ->extraAttributes(['class' => 'custom-class'])
                ->icon('heroicon-o-pencil');

            expect($component->getIcon())->toBe('heroicon-o-pencil');
            expect($component->getExtraAttributes())->not->toHaveKey('icon');
            expect($component->getExtraAttributes())->toHaveKey('class', 'custom-class');
        });
    });
});
