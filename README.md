# Laravel DevTools

Foodineers company-standard Laravel development toolkit. One `--dev` dependency that wires Pest, Pint, PHPStan/Larastan, Rector, and related tooling into every app the same way.

## Requirements

- PHP 8.5+
- Laravel 11, 12, or 13

## Installation

```bash
composer require foodineers/laravel-devtools --dev
php artisan devtools:install
```

`devtools:install` publishes the standard configs. Existing files are skipped.

- `--force` — overwrite existing config files
- `--ask` — confirm before overwriting each config file

`publish:devtools` does the same publish step.

## What you get

| Tool | Role |
| --- | --- |
| Pest (+ Laravel, Arch, Type Coverage, Browser, Agent, Evals, PHPStan, Rector plugins) | Testing |
| Laravel Pint | Code style |
| Larastan / PHPStan | Static analysis |
| Rector (+ Laravel & Pest sets) | Automated refactors |
| Collision | Pretty CLI errors |
| Laravel Boost | AI-assisted Laravel development |
| Laravel Pail | Log tailing |
| Laravel PAO | Compact tool output when an AI agent is detected |
| Spatie Ray | Local debugging |
| llm/skills | Shared LLM skills (`extra.skills.discover`) |

## Published files

| Source stub | Destination |
| --- | --- |
| `pint.json` | `pint.json` |
| `phpstan.neon` | `phpstan.neon` |
| `rector.php` | `rector.php` |
| `Pest.php` | `tests/Pest.php` |
| `phpunit.xml` | `phpunit.xml` |
| `github-workflow.yml` | `.github/workflows/tests.yml` |

The published GitHub workflow runs Pint, Rector, PHPStan, Pest type coverage, Pest with 100% coverage, and the arch tests.

## Daily commands

```bash
vendor/bin/pint --parallel
vendor/bin/rector
vendor/bin/pest
vendor/bin/pest --type-coverage --min=100
vendor/bin/phpstan
php artisan pail
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Open an issue or pull request on [GitHub](https://github.com/foodineers/laravel-devtools).

## Security Vulnerabilities

Please review [our security policy](https://github.com/foodineers/laravel-devtools/security/policy) on how to report security vulnerabilities.

## Credits

- [Azzarip](https://github.com/Azzarip)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
