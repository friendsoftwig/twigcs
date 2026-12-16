# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

For a full diff see [`6.7.0...main`][6.7.0...main].

### Changed

- Dropped support for PHP 8.0 and PHP 8.1
- Dropped support for `symfony/console`, `symfony/filesystem`, and `symfony/finder` versions older than `6.4.0`
- Added `void` return types to methods that do not return a value, including `ReporterInterface::report()` implementations and `AbstractRule::skip()`, `AbstractRule::skipTo()`, and `AbstractRule::skipToOneOf()`

### Fixed

- Avoided the deprecated `Application::add()` call when registering default commands with `symfony/console:^7.4.0`

## [`6.7.0`][6.7.0]

For a full diff see [`6.6.1...6.7.0`][6.6.1...6.7.0].

### Added

- Added support for PHP 8.6 ([#355]), by [@Ruesa18]

## [`6.6.1`][6.6.1]

For a full diff see [`6.6.0...6.6.1`][6.6.0...6.6.1].

### Fixed

- Adjusted registration of commands to support `symfony/console:^8.0.0` ([#353]), by [@romainguerrero]

## [`6.6.0`][6.6.0]

For a full diff see [`6.5.0...6.6.0`][6.5.0...6.6.0].

### Added

- Added support for PHP 8.5 ([#350]), by [@zll600]
- Added support for `symfony/console:^8.0.0`, `symfony/filesystem:^8.0.0`, and `symfony/finder:^8.0.0` ([#351]), by [@stof]

## [`6.5.0`][6.5.0]

For a full diff see [`6.4.0...6.5.0`][6.4.0...6.5.0].

### Added

- Added support for PHP 8.4 ([#332]), by [@cedric-anne]

## [`6.4.0`][6.4.0]

For a full diff see [`6.3.0...6.4.0`][6.3.0...6.4.0].

### Added

- Added support for `symfony/console:^7.0.0`, `symfony/filesystem:^7.0.0`, and `symfony/finder:^7.0.0` ([#314]), by [@kristoftorfs]

## [`6.3.0`][6.3.0]

For a full diff see [`6.2.0...6.3.0`][6.2.0...6.3.0].

### Added

- Added support for PHP 8.3 ([#296]), by [@rajeshreeputra]

## [`6.2.0`][6.2.0]

For a full diff see [`6.1.0...6.2.0`][6.1.0...6.2.0].

### Changed

- Dropped support for PHP 7.4 ([#270]), by [@localheinz]

## [`6.1.0`][6.1.0]

For a full diff see [`6.0.0...6.1.0`][6.0.0...6.1.0].

## [`6.0.0`][6.0.0]

For a full diff see [`5.2.0...6.0.0`][5.2.0...6.0.0].

## [`5.2.0`][5.2.0]

For a full diff see [`5.1.0...5.2.0`][5.1.0...5.2.0].

## [`5.1.0`][5.1.0]

For a full diff see [`5.0.0...5.1.0`][5.0.0...5.1.0].

## [`5.0.0`][5.0.0]

For a full diff see [`4.1.0...5.0.0`][4.1.0...5.0.0].

## [`4.1.0`][4.1.0]

For a full diff see [`4.0.0...4.1.0`][4.0.0...4.1.0].

## [`4.0.0`][4.0.0]

For a full diff see [`3.2.2...4.0.0`][3.2.2...4.0.0].

## [`3.2.2`][3.2.2]

For a full diff see [`3.2.1...3.2.2`][3.2.1...3.2.2].

## [`3.2.1`][3.2.1]

For a full diff see [`3.2.0...3.2.1`][3.2.0...3.2.1].

## [`3.2.0`][3.2.0]

For a full diff see [`3.1.3...3.2.0`][3.1.3...3.2.0].

## [`3.1.3`][3.1.3]

For a full diff see [`3.1.2...3.1.3`][3.1.2...3.1.3].

## [`3.1.2`][3.1.2]

For a full diff see [`3.1.1...3.1.2`][3.1.1...3.1.2].

## [`3.1.1`][3.1.1]

For a full diff see [`3.1.0...3.1.1`][3.1.0...3.1.1].

## [`3.1.0`][3.1.0]

For a full diff see [`3.0.1...3.1.0`][3.0.1...3.1.0].

## [`3.0.1`][3.0.1]

For a full diff see [`3.0.0...3.0.1`][3.0.0...3.0.1].

## [`3.0.0`][3.0.0]

For a full diff see [`2.1.0...3.0.0`][2.1.0...3.0.0].

## [`2.1.0`][2.1.0]

For a full diff see [`2.0.3...2.1.0`][2.0.3...2.1.0].

## [`2.0.3`][2.0.3]

For a full diff see [`2.0.2...2.0.3`][2.0.2...2.0.3].

## [`2.0.2`][2.0.2]

For a full diff see [`2.0.1...2.0.2`][2.0.1...2.0.2].

## [`2.0.1`][2.0.1]

For a full diff see [`2.0.0...2.0.1`][2.0.0...2.0.1].

## [`2.0.0`][2.0.0]

For a full diff see [`1.0.0...2.0.0`][1.0.0...2.0.0].

## [`1.0.0`][1.0.0]

For a full diff see [`b139b06...1.0.0`][b139b06...1.0.0].

[1.0.0]: https://github.com/friendsoftwig/twigcs/releases/tag/1.0.0
[2.0.0]: https://github.com/friendsoftwig/twigcs/releases/tag/2.0.0
[2.0.1]: https://github.com/friendsoftwig/twigcs/releases/tag/2.0.1
[2.0.2]: https://github.com/friendsoftwig/twigcs/releases/tag/2.0.2
[2.0.3]: https://github.com/friendsoftwig/twigcs/releases/tag/v2.0.3
[2.1.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v2.1.0
[3.0.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.0.0
[3.0.1]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.0.1
[3.1.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.1.0
[3.1.1]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.1.1
[3.1.2]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.1.2
[3.1.3]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.1.3
[3.2.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.2.0
[3.2.1]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.2.1
[3.2.2]: https://github.com/friendsoftwig/twigcs/releases/tag/v3.2.2
[4.0.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v4.0.0
[4.1.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v4.1.0
[5.0.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v5.0.0
[5.1.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v5.1.0
[5.2.0]: https://github.com/friendsoftwig/twigcs/releases/tag/5.2.0
[6.0.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v6.0.0
[6.1.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v6.1.0
[6.2.0]: https://github.com/friendsoftwig/twigcs/releases/tag/6.2.0
[6.3.0]: https://github.com/friendsoftwig/twigcs/releases/tag/6.3.0
[6.4.0]: https://github.com/friendsoftwig/twigcs/releases/tag/6.4.0
[6.5.0]: https://github.com/friendsoftwig/twigcs/releases/tag/6.5.0
[6.6.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v6.6.0
[6.6.1]: https://github.com/friendsoftwig/twigcs/releases/tag/v6.6.1
[6.7.0]: https://github.com/friendsoftwig/twigcs/releases/tag/v6.7.0

[b139b06...1.0.0]: https://github.com/friendsoftwig/twigcs/compare/b139b06...1.0.0
[1.0.0...2.0.0]: https://github.com/friendsoftwig/twigcs/compare/1.0.0...2.0.0
[2.0.0...2.0.1]: https://github.com/friendsoftwig/twigcs/compare/2.0.0...2.0.1
[2.0.1...2.0.2]: https://github.com/friendsoftwig/twigcs/compare/2.0.1...2.0.2
[2.0.2...2.0.3]: https://github.com/friendsoftwig/twigcs/compare/2.0.2...v2.0.3
[2.0.3...2.1.0]: https://github.com/friendsoftwig/twigcs/compare/v2.0.3...v2.1.0
[2.1.0...3.0.0]: https://github.com/friendsoftwig/twigcs/compare/v2.1.0...v3.0.0
[3.0.0...3.0.1]: https://github.com/friendsoftwig/twigcs/compare/v3.0.0...v3.0.1
[3.0.1...3.1.0]: https://github.com/friendsoftwig/twigcs/compare/v3.0.1...v3.1.0
[3.1.0...3.1.1]: https://github.com/friendsoftwig/twigcs/compare/v3.1.0...v3.1.1
[3.1.1...3.1.2]: https://github.com/friendsoftwig/twigcs/compare/v3.1.1...v3.1.2
[3.1.2...3.1.3]: https://github.com/friendsoftwig/twigcs/compare/v3.1.2...v3.1.3
[3.1.3...3.2.0]: https://github.com/friendsoftwig/twigcs/compare/v3.1.3...v3.2.0
[3.2.0...3.2.1]: https://github.com/friendsoftwig/twigcs/compare/v3.2.0...v3.2.1
[3.2.1...3.2.2]: https://github.com/friendsoftwig/twigcs/compare/v3.2.1...v3.2.2
[3.2.2...4.0.0]: https://github.com/friendsoftwig/twigcs/compare/v3.2.2...v4.0.0
[4.0.0...4.1.0]: https://github.com/friendsoftwig/twigcs/compare/v4.0.0...v4.1.0
[4.1.0...5.0.0]: https://github.com/friendsoftwig/twigcs/compare/v4.1.0...5.0.0
[5.0.0...5.1.0]: https://github.com/friendsoftwig/twigcs/compare/5.0.0...v5.1.0
[5.1.0...5.2.0]: https://github.com/friendsoftwig/twigcs/compare/v5.1.0...5.2.0
[5.2.0...6.0.0]: https://github.com/friendsoftwig/twigcs/compare/5.2.0...v6.0.0
[6.0.0...6.1.0]: https://github.com/friendsoftwig/twigcs/compare/v6.0.0...v6.1.0
[6.1.0...6.2.0]: https://github.com/friendsoftwig/twigcs/compare/v6.1.0...6.2.0
[6.2.0...6.3.0]: https://github.com/friendsoftwig/twigcs/compare/6.2.0...6.3.0
[6.3.0...6.4.0]: https://github.com/friendsoftwig/twigcs/compare/6.3.0...6.4.0
[6.4.0...6.5.0]: https://github.com/friendsoftwig/twigcs/compare/6.4.0...6.5.0
[6.5.0...6.6.0]: https://github.com/friendsoftwig/twigcs/compare/6.5.0...v6.6.0
[6.6.0...6.6.1]: https://github.com/friendsoftwig/twigcs/compare/v6.6.0...v6.6.1
[6.6.1...6.7.0]: https://github.com/friendsoftwig/twigcs/compare/v6.6.1...v6.7.0
[6.7.0...main]: https://github.com/friendsoftwig/twigcs/compare/v6.7.0...main

[#270]: https://github.com/friendsoftwig/twigcs/pull/270
[#296]: https://github.com/friendsoftwig/twigcs/pull/296
[#314]: https://github.com/friendsoftwig/twigcs/pull/314
[#332]: https://github.com/friendsoftwig/twigcs/pull/332
[#350]: https://github.com/friendsoftwig/twigcs/pull/350
[#351]: https://github.com/friendsoftwig/twigcs/pull/351
[#353]: https://github.com/friendsoftwig/twigcs/pull/353
[#355]: https://github.com/friendsoftwig/twigcs/pull/355

[@cedric-anne]: https://github.com/cedric-anne
[@kristoftorfs]: https://github.com/kristoftorfs
[@localheinz]: https://github.com/localheinz
[@rajeshreeputra]: https://github.com/rajeshreeputra
[@romainguerrero]: https://github.com/romainguerrero
[@Ruesa18]: https://github.com/Ruesa18
[@stof]: https://github.com/stof
[@zll600]: https://github.com/zll600
