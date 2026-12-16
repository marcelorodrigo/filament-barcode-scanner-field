<?php

describe('Blade view contract', function () {
    it('uses no tailwind utility classes in the barcode input view', function () {
        $blade = file_get_contents(__DIR__ . '/../../resources/views/components/barcode-input.blade.php');

        preg_match_all('/\bclass="([^"]*)"/', $blade, $matches);

        $tokens = collect($matches[1])
            ->flatMap(fn (string $value): array => preg_split('/\s+/', trim($value)))
            ->filter()
            ->unique()
            ->values();

        expect($tokens->reject(fn (string $token): bool => str_starts_with($token, 'fi-'))->all())->toBeEmpty();
    });

    it('uses no directional utility classes', function () {
        $blade = file_get_contents(__DIR__ . '/../../resources/views/components/barcode-input.blade.php');

        expect($blade)->not->toMatch('/\b(?:p[lr]|m[lr])-\d/');
    });
});
