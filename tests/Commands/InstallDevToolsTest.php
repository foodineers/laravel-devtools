<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

use function Pest\Laravel\artisan;

beforeEach(function (): void {
    $this->tmpBase = storage_path('framework/testing/tmp-' . uniqid('', true));
    File::ensureDirectoryExists($this->tmpBase);
    app()->setBasePath($this->tmpBase);
});

afterEach(function (): void {
    if (property_exists($this, 'tmpBase') && $this->tmpBase !== null && File::exists($this->tmpBase)) {
        File::deleteDirectory($this->tmpBase);
    }
});

it('stops when publishing fails', function (): void {
    File::partialMock()
        ->shouldReceive('isDirectory')
        ->once()
        ->andReturn(false);

    artisan('devtools:install')
        ->expectsOutput('Unable to locate package stubs directory.')
        ->assertFailed();
});

it('publishes configs', function (): void {
    artisan('devtools:install')
        ->assertSuccessful();

    expect(File::exists($this->tmpBase . '/pint.json'))->toBeTrue()
        ->and(File::exists($this->tmpBase . '/phpstan.neon'))->toBeTrue()
        ->and(File::exists($this->tmpBase . '/rector.php'))->toBeTrue()
        ->and(File::exists($this->tmpBase . '/tests/Pest.php'))->toBeTrue()
        ->and(File::exists($this->tmpBase . '/phpunit.xml'))->toBeTrue()
        ->and(File::exists($this->tmpBase . '/.github/workflows/tests.yml'))->toBeTrue();
});

it('respects --force', function (): void {
    File::put($this->tmpBase . '/pint.json', 'old');

    artisan('devtools:install --force')
        ->assertSuccessful();

    expect(File::get($this->tmpBase . '/pint.json'))->not->toBe('old');
});
