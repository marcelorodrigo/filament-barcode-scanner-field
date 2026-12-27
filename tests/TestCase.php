<?php

namespace Marcelorodrigo\FilamentBarcodeScannerField\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\LivewireServiceProvider;
use Marcelorodrigo\FilamentBarcodeScannerField\FilamentBarcodeScannerFieldServiceProvider;
use Marcelorodrigo\FilamentBarcodeScannerField\Tests\Support\CompatArraySessionHandler;
use Orchestra\Testbench\Concerns\WithWorkbench;
use Orchestra\Testbench\TestCase as Orchestra;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;

class TestCase extends Orchestra
{
    use LazilyRefreshDatabase;
    use WithWorkbench;

    protected function setUp(): void
    {
        $this->suppressVendorSplObjectHashDeprecation();

        parent::setUp();

        if (PHP_VERSION_ID >= 80600) {
            $this->app['config']->set('session.driver', 'array_compat');

            $this->app['session']->extend(
                'array_compat',
                fn ($app) => new CompatArraySessionHandler((int) $app['config']->get('session.lifetime'))
            );
        }

        Factory::guessFactoryNamesUsing(
            fn (string $modelName) => 'Marcelorodrigo\\FilamentBarcodeScannerField\\Database\\Factories\\' . class_basename($modelName) . 'Factory'
        );
    }

    /**
     * PHP 8.6 deprecates spl_object_hash(), which Laravel's container still uses
     * while the test application is being created, before Laravel registers its
     * own error handler. Swallow only that vendor deprecation so every test is
     * not marked as deprecated or risky.
     */
    private function suppressVendorSplObjectHashDeprecation(): void
    {
        if (PHP_VERSION_ID < 80600) {
            return;
        }

        $previousHandler = null;

        $previousHandler = set_error_handler(
            static function (int $level, string $message, string $file, int $line) use (&$previousHandler): bool {
                if (
                    $level === E_DEPRECATED
                    && str_contains($message, 'Function spl_object_hash() is deprecated')
                    && str_contains(str_replace('\\', '/', $file), '/vendor/laravel/framework/')
                ) {
                    return true;
                }

                if ($previousHandler === null) {
                    return false;
                }

                return $previousHandler($level, $message, $file, $line) !== false;
            }
        );
    }

    protected function getPackageProviders($app)
    {
        $providers = [
            ActionsServiceProvider::class,
            BladeCaptureDirectiveServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            BladeIconsServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            LivewireServiceProvider::class,
            NotificationsServiceProvider::class,
            SchemasServiceProvider::class,
            SupportServiceProvider::class,
            FilamentBarcodeScannerFieldServiceProvider::class,
        ];

        sort($providers);

        return $providers;
    }

    public function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('view.paths', [
            __DIR__ . '/resources/views',
        ]);
        $app['config']->set('app.key', 'base64:' . base64_encode('ThisIsATestKeyForTestingOnly1234'));
    }
}
