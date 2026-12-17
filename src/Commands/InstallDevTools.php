<?php

declare(strict_types=1);

namespace Foodineers\DevTools\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Install Foodineers Laravel standard configs')]
#[Signature('devtools:install {--force : Overwrite existing files without asking} {--ask : Ask before overwriting config files}')]
final class InstallDevTools extends Command
{
    public function handle(): int
    {
        return $this->call('publish:devtools', array_filter([
            '--force' => (bool) $this->option('force'),
            '--ask' => (bool) $this->option('ask'),
        ]));
    }
}
