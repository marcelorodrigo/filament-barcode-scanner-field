<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField;

use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentBarcodeScannerFieldServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-barcode-scanner-field';

    public static string $viewNamespace = 'filament-barcode-scanner-field';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command->askToStarRepoOnGitHub('marcelorodrigo/filament-barcode-scanner-field');
            })
            ->hasTranslations()
            ->hasViews(static::$viewNamespace);
    }
}
