# Contributing to hsrcpay/hsrcpay-php

Thanks for helping improve the HSRCPay PHP SDK. Please read the [Code of Conduct](CODE_OF_CONDUCT.md) first.

## Ground rules

- **Tests required.** Bug fixes need a regression test, features need tests. Tests never call the real API: unit
  tests use `tests/Support/MockHttpClient.php`, e2e tests use the scripted local server in `tests/E2E/`.
- **Same behavior as the Node SDK.** Request shapes, retries, idempotency, errors and webhook verification follow
  [hsrcpay/node-sdk](https://github.com/hsrcpay/node-sdk). A change to one SDK's API surface goes to the others too.
- **Generated code.** Everything under `src/` is written by [sdkgen](https://github.com/hsrcpay/sdk-generator) from the
  HSRCPay OpenAPI document and `sdkgen.yaml`; never edit it by hand. A missing feature goes into the generator, the
  spec, or (for `src/OAuth`) `.sdkgen/templates`. The "Regenerate SDK" workflow does this every day.
- **Wire fixtures.** `tests/fixtures/wire-fixtures.json` holds real API payloads shared with the Node SDK.
- **Minimal dependencies.** Runtime dependencies stay Guzzle and the PSR HTTP interfaces. Do not widen the PHP or
  dependency floor without a reason: plugin platforms (WooCommerce, WHMCS, OpenCart, PrestaShop, Magento) install the
  SDK next to their own packages.
- **Conventional commits**: `feat:`, `fix:`, `docs:`, `test:`, `chore:`, `refactor:`. Breaking changes use `feat!:` or a
  `BREAKING CHANGE:` footer.

## Development

```sh
composer install
composer check   # lint, PHPStan (max level), unit and e2e tests
composer fix     # apply php-cs-fixer to the tests and examples
HSRCPAY_OPENAPI=openapi.json sdkgen generate   # regenerate src/
```

## Branching and releases

`main` is the only long-lived branch. Open pull requests against `main`.

- Pushes and pull requests run CI only: lint, PHPStan, and the tests on PHP 8.1 to 8.4, plus the lowest allowed
  dependency versions on PHP 8.1.
- Pull request titles must be conventional commits; squash merge uses the title as the commit message and release-please
  reads it.
- release-please keeps one release pull request up to date (version in `src/Internal/HttpClient.php`, `CHANGELOG.md`). Merging it
  creates the `vX.Y.Z` tag and the GitHub release. Packagist picks the tag up through its GitHub hook: there is no
  publish job and no registry token.
- Versions follow semver from conventional commits: `fix:` bumps the patch, `feat:` the minor, a breaking change
  the major. A `Release-As: X.Y.Z` commit footer forces a version.

### One-time Packagist setup (maintainers)

1. Sign in at [packagist.org](https://packagist.org) with GitHub and submit `https://github.com/hsrcpay/php-sdk`.
2. Packagist names the package from `composer.json`: `hsrcpay/hsrcpay-php`.
3. Keep the GitHub hook on (Packagist sets it up when the account is connected to GitHub with the required access);
   the package page shows a warning if it is missing. Every new tag then appears on Packagist within minutes.

## Pull request process

1. Open an issue first for large changes or new API surface.
2. Fork, create a topic branch from `main`, keep the pull request small and focused.
3. Fill in the pull request template and make sure CI is green.
4. A maintainer review (see `.github/CODEOWNERS`) is required before merge.

## Licensing

This repository is under the [MIT License](LICENSE). By submitting a contribution you confirm that you
have the right to submit it and that it is provided under the same license.

## Security

Do not open public issues for vulnerabilities. See [SECURITY.md](SECURITY.md).
