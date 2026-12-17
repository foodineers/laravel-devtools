<?php

declare(strict_types=1);

namespace Foodineers\DevTools;

use Foodineers\DevTools\Commands\InstallDevTools;
use Foodineers\DevTools\Commands\PublishDevTools;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class DevToolsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-devtools');
    }

    public function bootingPackage(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallDevTools::class,
                PublishDevTools::class,
            ]);
        }
    }
}
