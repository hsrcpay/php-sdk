# Changelog

## [4.1.0](https://github.com/hsrcpay/php-sdk/compare/v4.0.0...v4.1.0) (2026-12-30)


### Features

* unknown outcomes, longer payment timeouts and the current API ([#18](https://github.com/hsrcpay/php-sdk/issues/18)) ([efd4f58](https://github.com/hsrcpay/php-sdk/commit/efd4f588c795ca2144b90f99479e6b64ec574a2a))

## [4.0.0](https://github.com/hsrcpay/php-sdk/compare/v3.0.0...v4.0.0) (2026-12-28)


### ⚠ BREAKING CHANGES

* ConnectionToken and the actor type CONNECTOR ([#15](https://github.com/hsrcpay/php-sdk/issues/15))

### Features

* ConnectionToken and the actor type CONNECTOR ([#15](https://github.com/hsrcpay/php-sdk/issues/15)) ([3ed7afe](https://github.com/hsrcpay/php-sdk/commit/3ed7afe3919806a28d973dc2bcb295cd95bcac10))

## [3.0.0](https://github.com/hsrcpay/php-sdk/compare/v2.0.0...v3.0.0) (2026-12-26)


### ⚠ BREAKING CHANGES

* (1) amounts on checkoutSessions->updateAmount, customer credits, pending invoice items and invoice lines are integers in minor units, not text; (2) payment link amounts are strings of digits, such as "2900"; (3) include_stats and include_archived are booleans; (4) guest and has_active_subscription take only "true" or "false"; (5) a query flag set to false is sent as false, leave it out to send nothing; (6) address, city, state and zip are gone from customers->update, use customers->addresses; (7) billing_cycle_anchor, period_start and period_end are ISO 8601 text with Z or a UTC offset; (8) preferences.card has its own type on payments->confirm, with a required authentication; (9) the enum class RetrievePaymentProviderParamsSandboxMode is now BooleanText; (10) account->update returns AccountUpdateResult, without the requirement fields.

### Features

* follow the current API, with account requirements and card lookup ([#13](https://github.com/hsrcpay/php-sdk/issues/13)) ([7780623](https://github.com/hsrcpay/php-sdk/commit/7780623bc5a6d9bc65da68363b1edbcaf61208f7))
* regenerate from the HSRCPay API 2026-12-19 ([3d7cfc9](https://github.com/hsrcpay/php-sdk/commit/3d7cfc975ffd8cb51bc74323c58bb1bdb2d60af3))
* regenerate from the HSRCPay API 2026-12-19 ([a31b299](https://github.com/hsrcpay/php-sdk/commit/a31b299029b211d57f4fb7c5e50788b7b0c933dd))

## [2.0.0](https://github.com/hsrcpay/php-sdk/compare/v1.1.0...v2.0.0) (2026-12-22)


### ⚠ BREAKING CHANGES

* names and signatures change. UPGRADING.md lists each one.

### Features

* generate the SDK from the OpenAPI document with sdkgen ([#9](https://github.com/hsrcpay/php-sdk/issues/9)) ([b380926](https://github.com/hsrcpay/php-sdk/commit/b3809266eb6dcf2667f67b1c34c1ef0e8107bc6c))

## [1.1.0](https://github.com/hsrcpay/php-sdk/compare/v1.0.0...v1.1.0) (2026-12-11)


### Features

* license the SDK under MIT ([9a1c26d](https://github.com/hsrcpay/php-sdk/commit/9a1c26d25e28b9153291644dea72328b8fbb3122))
* OAuth for plugins (PKCE, code exchange, refresh, revoke) and HsrcpayClient::withAccessToken ([652a59b](https://github.com/hsrcpay/php-sdk/commit/652a59b0bfb0f36911d5b11f078a6813199913c8))
* OAuth for plugins and HsrcpayClient::withAccessToken, MIT license ([7eab3ec](https://github.com/hsrcpay/php-sdk/commit/7eab3ecc73ca011d5dcdd801e7d48ed93b7d7986))

## [1.0.0](https://github.com/hsrcpay/php-sdk/compare/v1.0.0-rc.1...v1.0.0) (2026-12-11)


### chore

* release stable 1.0.0 ([79b141c](https://github.com/hsrcpay/php-sdk/commit/79b141cbcd6d57493d70793bbfd166bd439c9a05))

## 1.0.0-rc.1 (2026-12-11)


### Features

* initial HSRC Pay PHP SDK ([c9426e2](https://github.com/hsrcpay/php-sdk/commit/c9426e274545a1f71b5f5268eda319e1ccee8bcd))
