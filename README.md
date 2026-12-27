# Filament Barcode Scanner Field

[![Latest Version on Packagist](https://img.shields.io/packagist/v/marcelorodrigo/filament-barcode-scanner-field.svg?style=flat-square)](https://packagist.org/packages/marcelorodrigo/filament-barcode-scanner-field)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/marcelorodrigo/filament-barcode-scanner-field/run-tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/marcelorodrigo/filament-barcode-scanner-field/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/marcelorodrigo/filament-barcode-scanner-field/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/marcelorodrigo/filament-barcode-scanner-field/actions?query=workflow%3A"Fix+PHP+code+styling"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/marcelorodrigo/filament-barcode-scanner-field.svg?style=flat-square)](https://packagist.org/packages/marcelorodrigo/filament-barcode-scanner-field)

![filament-barcode-scanner-field](https://socialify.git.ci/marcelorodrigo/filament-barcode-scanner-field/image?custom_description=Filament+QR%2FBarcode+scanner+field&description=1&font=Raleway&language=1&name=1&owner=1&pattern=Floating+Cogs&theme=Auto)

## Overview

A powerful barcode scanner input field for Filament applications. This package provides an intuitive interface that allows users to scan barcodes using their device's camera directly from your Filament forms. Built with [html5-qrcode](https://github.com/mebjas/html5-qrcode) for reliable cross-browser barcode scanning.

### Features

- **Modal Scanner Interface**: Opens a clean modal popup for barcode scanning without cluttering your forms
- **Real-time Camera Scanning**: Uses device camera to scan barcodes instantly
- **Customizable Icons**: Customize the input suffix icon with any Heroicon
- **Responsive Design**: Works seamlessly across desktop and mobile devices
- **Filament Native**: Preserves the native `TextInput` renderer, including datalist options, autocomplete, masks, copy actions, and prefix/suffix content
- **Livewire Integration**: Automatically updates form state when barcode is scanned
- **String Barcode Semantics**: Renders `type="text"` with `inputmode="numeric"` and preserves leading zeroes
- **Filament v4 & v5 Compatible**: Works with both Filament versions
### Screenshot

![Filament Barcode Scanner Field](assets/screenshot-barcode.png)

*Barcode input field with scan button in dark mode*

## Installation

Install the package via Composer:

```bash
composer require marcelorodrigo/filament-barcode-scanner-field
```

The package will automatically register itself.

## Compatibility

The CI matrix tests every combination below on each push and weekly:

| PHP | Laravel | Testbench | Filament | Livewire |
|-----|---------|-----------|----------|----------|
| 8.3–8.5 | 12.* | 10.* | 4.* | 3.* |
| 8.3–8.5 | 12.* | 10.* | 5.* | 4.* |
| 8.3–8.5 | 13.* | 11.* | 4.* | 3.* |
| 8.3–8.5 | 13.* | 11.* | 5.* | 4.* |
| 8.6 | 13.* | 11.* | 5.* | 4.* |

The package declares `php: ^8.3` and `filament/forms: ^4.0 || ^5.0`. Livewire comes in through Filament (3.x with Filament 4, 4.x with Filament 5) and is not declared here.

PHP 8.6 with Laravel 12 or Filament 4 is not tested because the test tooling cannot install there: PHP 8.6 needs Pest 5, which requires Laravel 13, and Filament 4 needs Livewire 3, which pins Pest 4 (capped at PHP 8.5). Runtime compatibility for those combinations is governed by Laravel's and Filament's own Composer constraints.

### Publishing Assets (Optional)

You can publish the views using:

```bash
php artisan vendor:publish --tag="filament-barcode-scanner-field-views"
```

## Usage

Use the `BarcodeInput` component in your Filament forms:

```php
use Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components\BarcodeInput;

public function form(Form $form): Form
{
    return $form
        ->schema([
            BarcodeInput::make('barcode')
                ->label('Product Barcode')
                ->required(),
        ]);
}
```

### Basic Example

```php
use Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components\BarcodeInput;

// Simple usage
BarcodeInput::make('sku')
    ->label('SKU Code')
    ->placeholder('Scan or enter barcode...')
    ->required();
```

### With Custom Icon

```php
use Marcelorodrigo\FilamentBarcodeScannerField\Forms\Components\BarcodeInput;

// Customize with a different Heroicon
BarcodeInput::make('barcode')
    ->icon('heroicon-o-qr-code')
    ->label('Scan Product');
```

### Barcode string semantics

Barcode values are identifiers, not numeric quantities. The field therefore:

- stores the value as a digit string and preserves leading zeroes from scanned or manually entered values;
- renders a `type="text"` input with `inputmode="numeric"` so mobile devices show a numeric keyboard;
- validates that the value contains only ASCII digits (`0-9`) without converting the Livewire state to a number;
- never renders `type="number"`.

`numeric()` and `integer()` are supported for compatibility with Filament, but they keep the string state and only apply the digits-only validation. Pass `false` (for example `->numeric(false)`) to disable the digits-only validation and the numeric keyboard hint when a field needs to accept alphanumeric payloads.

### Available Methods

| Method | Description | Default |
|--------|-------------|---------|
| `icon(string $icon)` | Set a custom [Heroicon](https://heroicons.com/) for the scan button | `heroicon-m-qr-code` |
| `label(string \| Htmlable \| null $label)` | Set the field label | `null` |
| `placeholder(string \| Htmlable \| null $placeholder)` | Set input placeholder | `"Enter {label}..."` |
| `required(bool \| string $condition = true)` | Make the field required | `false` |
| `numeric(bool \| Closure $condition = true)` | Restrict input to digit characters while keeping string state | enabled |
| `integer(bool \| Closure $condition = true)` | Alias of digit-string validation | enabled |
| `fps(?int $fps)` | Set scanner frames per second | `10` |
| `qrbox(int $width, ?int $height = null)` | Set scanning box dimensions; height defaults to width | `250x250` |

The scanner is registered as a Filament suffix action, so it composes with configured prefix/suffix content, suffix icons, copy actions, and additional suffix actions.

### Supported TextInput features

Because `BarcodeInput` keeps the native `TextInput` renderer, the following `TextInput` configuration renders and behaves through Filament's public API:

```php
BarcodeInput::make('barcode')
    ->label('Product Barcode')
    ->icon('heroicon-o-arrow-right')
    ->datalist(['0012345678905', '4006381333931'])
    ->autocomplete('off')
    ->mask('9999999999999')
    ->copyable()
    ->prefix('SKU')
    ->suffix('digits')
    ->suffixAction(Action::make('extra')->label('Extra action'))
    ->unique('products', 'barcode')
    ->rules(['min:8', 'max:50'])
    ->helperText('Scan the barcode on the product packaging')
    ->hint('Required')
    ->live()
    ->afterStateUpdated(fn ($state) => $this->lookupProduct($state));
```

APIs unrelated to barcode entry, such as `email()` and `password()`, are outside the supported contract even though they are inherited from `TextInput`.

### Custom Livewire form components

When `BarcodeInput` is used outside a Filament page, the hosting Livewire component must implement Filament's `HasActions` contract (using `InteractsWithActions`) and render the action modals in its view, because the scanner opens through a Filament action modal:

```blade
{{ $this->form }}
<x-filament-actions::modals />
```

### Supported Languages

This package includes translations for **31 languages**:

**📝 Translation Structure**

All translations follow this structure:
- `actions.scan_qrcode` - Scan button aria-label
- `modal.title` - Modal header with `:label` placeholder
- `modal.default_label` - Default "Barcode" text
- `modal.close_button` - Close button text
- `field.placeholder_prefix/suffix` - Placeholder construction
- `field.default_label` - Field label fallback

**🇪🇺 European (21)**
- 🇬🇧 English (`en`)
- 🇩🇰 Danish (`da`)
- 🇳🇱 Dutch (`nl`)
- 🇫🇮 Finnish (`fi`)
- 🇫🇷 French (`fr`)
- 🇩🇪 German (`de`)
- 🇬🇷 Greek (`el`)
- 🇭🇺 Hungarian (`hu`)
- 🇮🇹 Italian (`it`)
- 🇳🇴 Norwegian (`no`)
- 🇵🇱 Polish (`pl`)
- 🇵🇹 Portuguese (`pt`)
- 🇧🇷 Portuguese Brazil (`pt_BR`)
- 🇷🇴 Romanian (`ro`)
- 🇷🇺 Russian (`ru`)
- 🇸🇰 Slovak (`sk`)
- 🇪🇸 Spanish (`es`)
- 🇸🇪 Swedish (`sv`)
- 🇹🇷 Turkish (`tr`)
- 🇺🇦 Ukrainian (`uk`)
- 🇨🇿 Czech (`cs`)

**🇨🇳 Asian (7)**
- 🇨🇳 Chinese Simplified (`zh_CN`)
- 🇹🇼 Chinese Traditional (`zh_TW`)
- 🇮🇩 Indonesian (`id`)
- 🇯🇵 Japanese (`ja`)
- 🇰🇷 Korean (`ko`)
- 🇹🇭 Thai (`th`)
- 🇻🇳 Vietnamese (`vi`)

**🌍 Middle Eastern & South Asian (3)**
- 🇸🇦 Arabic (`ar`)
- 🇮🇱 Hebrew (`he`)
- 🇮🇳 Hindi (`hi`)

### Publishing Translations

To customize translations or add new languages:

```bash
php artisan vendor:publish --tag="filament-barcode-scanner-field-translations"
```

Translation files will be published to `resources/lang/vendor/filament-barcode-scanner-field/`.

## Advanced Usage

### Customizing the Scanner Experience

The scanner uses the html5-qrcode library with default settings optimized for common barcodes:

- **FPS**: 10 frames per second for smooth scanning
- **QR Box**: 250x250px scanning area

Both can be configured per field:

```php
BarcodeInput::make('barcode')
    ->fps(30)
    ->qrbox(300, 200);
```

Passing only a width to `qrbox()` makes the scanning box square, e.g. `->qrbox(300)`. FPS must be at least 1 and QR box dimensions at least 50 pixels.

### Handling Scan Results

The barcode value is automatically set to the form field when a barcode is successfully scanned. You can add Livewire event listeners to handle the scanned value:

```php
BarcodeInput::make('barcode')
    ->live()
    ->afterStateUpdated(function ($state, Set $set) {
        // Lookup product by barcode
        $product = Product::where('barcode', $state)->first();
        
        if ($product) {
            $set('product_name', $product->name);
            $set('price', $product->price);
        }
    });
```

### Form Validation with Scanned Barcodes

```php
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

public function form(Form $form): Form
{
    return $form
        ->schema([
            BarcodeInput::make('barcode')
                ->label('Product Barcode')
                ->required()
                ->rules(['exists:products,barcode'])
                ->validationMessages([
                    'exists' => 'Product with this barcode not found.',
                ]),
            
            TextInput::make('quantity')
                ->numeric()
                ->required()
                ->default(1),
        ]);
}
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on recent changes.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

### Requirements

- Follow [PSR-2 Coding Standard](https://github.com/php-fig/fig-standards/blob/master/accepted/PSR-2-coding-style-guide.md)
- Add tests for your changes
- Use [Conventional Commits](https://www.conventionalcommits.org/) for commit messages
- Document any behavioral changes

### Running Tests

```bash
composer test
```

## Security Vulnerabilities

Please review [our security policy](https://github.com/marcelorodrigo/filament-barcode-scanner-field/security) on how to report security vulnerabilities.

## Credits

- [Marcelo Wiebbelling](https://github.com/marcelorodrigo)
- [All Contributors](../../contributors)

### Inspiration

This package was inspired by [jeffersongoncalves/filament-qrcode-field](https://github.com/jeffersongoncalves/filament-qrcode-field) - a QR code field plugin for Filament. Thank you for the great work!

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
