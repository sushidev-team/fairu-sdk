# Changelog

## [1.5.0](https://github.com/sushidev-team/fairu-sdk/compare/v1.4.0...v1.5.0) (2026-11-28)


### Features

* add sub-tenant deletion mutation (FAIRU-55) ([b0c8dfe](https://github.com/sushidev-team/fairu-sdk/commit/b0c8dfe1a74f75184ca8cdb2930d80c767f43352))
* add sub-tenant deletion mutation (FAIRU-55) ([a7f94cc](https://github.com/sushidev-team/fairu-sdk/commit/a7f94ccf893906927de4e15204cf23c53b773929))
* sync Fairu API and add Laravel-tested contract fixtures ([4dc646a](https://github.com/sushidev-team/fairu-sdk/commit/4dc646a832129ed428b7a49541a6e27631b0f897))
* sync Fairu API with Laravel-tested offline fixtures ([b694076](https://github.com/sushidev-team/fairu-sdk/commit/b694076b281e342f1989ed416f73f87380745749))


### Bug Fixes

* preserve provisioning secrets and make schema refreshes reliable ([d62b73f](https://github.com/sushidev-team/fairu-sdk/commit/d62b73f797900f47a76284d7dd03b79810f9aac1))

## [1.4.0](https://github.com/sushidev-team/fairu-sdk/compare/v1.3.0...v1.4.0) (2026-11-04)


### Features

* **file-proxy:** add withoutWatermark() signed placements ([e2da6ce](https://github.com/sushidev-team/fairu-sdk/commit/e2da6cef02db8672e3362af1801ad8e5c615d224))
* **watermark:** add signed placements and visible watermark mutations ([f6e3ecf](https://github.com/sushidev-team/fairu-sdk/commit/f6e3ecf81da8a79ef5c5deeac275212812ccedf3))
* **watermark:** set the visible watermark through GraphQL ([04c03fe](https://github.com/sushidev-team/fairu-sdk/commit/04c03fee0d0618cc2721112df7d857c773491681))


### Bug Fixes

* **file-proxy:** always separate proxy URL params with & ([7840194](https://github.com/sushidev-team/fairu-sdk/commit/7840194614408b0bda0663e650d7e6b8da6cdf04))
* **file-proxy:** pin separator only for signed URLs, sign lower-case IDs ([61430b0](https://github.com/sushidev-team/fairu-sdk/commit/61430b07a15e4e55b52f421110c9d02e6c690ddd))

## [1.3.0](https://github.com/sushidev-team/fairu-sdk/compare/v1.2.0...v1.3.0) (2026-08-07)


### Features

* **deps:** support Laravel 13 ([fdbb15b](https://github.com/sushidev-team/fairu-sdk/commit/fdbb15b03c86e21fce4ef5b96352a93fb736b97b))
* **deps:** support Laravel 13 ([1dcbda9](https://github.com/sushidev-team/fairu-sdk/commit/1dcbda9c856b79f6ed5249b1f0ab4de48b597c76))


### Bug Fixes

* **ci:** drop the Laravel 10 and 11 matrix legs ([2474f39](https://github.com/sushidev-team/fairu-sdk/commit/2474f39b74db36d759272bae5dd84799e5b7bf19))

## [1.2.0](https://github.com/sushidev-team/fairu-sdk/compare/v1.1.3...v1.2.0) (2026-04-11)


### Features

* added sub-tenants logic ([ff3daf2](https://github.com/sushidev-team/fairu-sdk/commit/ff3daf2693f2b3f1d68d963d8d3056401d3116ba))
* added sub-tenants logic ([396ca15](https://github.com/sushidev-team/fairu-sdk/commit/396ca158a8896e93a3ec67bdf171afc8b9ea16e0))


### Bug Fixes

* add missing queries ([6eec595](https://github.com/sushidev-team/fairu-sdk/commit/6eec595b3f0823d929aa456e8be7ba4ebede7914))
* added test case, updated README ([6d94854](https://github.com/sushidev-team/fairu-sdk/commit/6d948540b86af27015eb4e4ad73cbbc1cedde1ff))
* improve test ([cf75550](https://github.com/sushidev-team/fairu-sdk/commit/cf75550d26c2baa30f4bee4cf8ea90b76d935a43))

## [1.1.3](https://github.com/sushidev-team/fairu-sdk/compare/v1.1.2...v1.1.3) (2026-01-21)


### Bug Fixes

* remove updated_at / created_at with different type ([6e36272](https://github.com/sushidev-team/fairu-sdk/commit/6e36272b7bce4faf72d1111f4fa9d1d028abd8a0))

## [1.1.2](https://github.com/sushidev-team/fairu-sdk/compare/v1.1.1...v1.1.2) (2026-01-21)


### Bug Fixes

* inconsistencies to the fairu API ([1c7643a](https://github.com/sushidev-team/fairu-sdk/commit/1c7643a5a6a2fe1c1f3f5ae8dc3883c4dbf9fda0))

## [1.1.1](https://github.com/sushidev-team/fairu-sdk/compare/v1.1.0...v1.1.1) (2026-01-21)


### Bug Fixes

* add support for laravel 9 ([17301e8](https://github.com/sushidev-team/fairu-sdk/commit/17301e89e4316595871d810650b6d5f87aa12809))
* correct upload_url ([08c3ac9](https://github.com/sushidev-team/fairu-sdk/commit/08c3ac90220c9d0a3833466bf719ad5a76f4fff7))
* issue gha ([0597641](https://github.com/sushidev-team/fairu-sdk/commit/0597641377dcf8412cd13c0070ee962c479f7d8f))
* issue with laravel 9 pipeline ([b948f43](https://github.com/sushidev-team/fairu-sdk/commit/b948f4332bb64ea0c13036dfbdd6770caa9868f3))
* remove laravel 9 support ([e477bfe](https://github.com/sushidev-team/fairu-sdk/commit/e477bfed9e650b20dff93469ee1ae6c56c3e0abd))

## [1.1.0](https://github.com/sushidev-team/fairu-sdk/compare/v1.0.0...v1.1.0) (2025-12-30)


### Features

* add file proxy support ([bafd4a6](https://github.com/sushidev-team/fairu-sdk/commit/bafd4a6af83998e73b1ebbe54537033de0a2d88d))

## 1.0.0 (2025-12-30)


### Features

* init commit of the sdk ([217c393](https://github.com/sushidev-team/fairu-sdk/commit/217c393682473b0283c68ae19bd7da8ae520193a))


### Bug Fixes

* add support for laravel 12 ([506f0a8](https://github.com/sushidev-team/fairu-sdk/commit/506f0a8b1cf6c6b6a5d6e64d9a702728a2d61253))
* gha ([954e3c5](https://github.com/sushidev-team/fairu-sdk/commit/954e3c58ce62ce0bffc104f6f8cbe43028f91ff3))
* pest workflow ([9ef50f7](https://github.com/sushidev-team/fairu-sdk/commit/9ef50f7cfadc5b487d4ff4e0bb08040685c999c8))
* switch to gha release please ([d6dabe8](https://github.com/sushidev-team/fairu-sdk/commit/d6dabe8715f8620f8da41cecb7db73891d9d6688))
* test script ([0d8ba38](https://github.com/sushidev-team/fairu-sdk/commit/0d8ba381e09d4bc7da1f7db63b8a3249fddb7cbc))
