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

That publishes the standard configs. Useful flags:

- `--force` — overwrite existing config files
- `--ask` — confirm before overwriting each config file

## What you get

| Tool | Role |
| --- | --- |
| Pest (+ Laravel, Arch, Type Coverage, Browser, Agent, Evals, PHPStan, Rector plugins) | Testing |
| Laravel Pint | Code style |
| Larastan / PHPStan | Static analysis |
| Rector (+ Laravel & Pest sets) | Automated refactors |
| Collision | Pretty CLI errors |
| Laravel Boost | AI-assisted Laravel development |
| Laravel Pao | Laravel PAO tooling |
| Spatie Ray | Local debugging |
| llm/skills | Shared LLM skills |

## Published files

| Source stub | Destination |
| --- | --- |
| `pint.json` | `pint.json` |
| `phpstan.neon` | `phpstan.neon` |
| `rector.php` | `rector.php` |
| `Pest.php` | `tests/Pest.php` |
| `phpunit.xml` | `phpunit.xml` |
| `github-workflow.yml` | `.github/workflows/tests.yml` |

## Daily commands

```bash
vendor/bin/pint --parallel
vendor/bin/rector
vendor/bin/pest
vendor/bin/phpstan
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Azzarip](https://github.com/Azzarip)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
