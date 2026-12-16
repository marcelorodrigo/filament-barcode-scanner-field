<?php

describe('Blade view contract', function () {
    beforeEach(function () {
        $this->blade = file_get_contents(__DIR__ . '/../../resources/views/components/barcode-input.blade.php');
    });

    it('uses only Filament fi- classes and no tailwind or directional utilities', function () {
        preg_match_all('/class="([^"]*)"/', $this->blade, $attributeMatches);
        preg_match_all('/->class\(\s*\[(.*?)\]\s*\)/s', $this->blade, $bagMatches);
        preg_match_all("/'([^']*)'/", implode(' ', $bagMatches[1]), $bagStrings);

        $tokens = collect([...$attributeMatches[1], ...$bagStrings[1]])
            ->flatMap(fn (string $value): array => preg_split('/\s+/', trim($value)))
            ->filter()
            ->unique()
            ->values();

        expect($tokens->reject(fn (string $token): bool => str_starts_with($token, 'fi-'))->all())->toBeEmpty();
    });
});
