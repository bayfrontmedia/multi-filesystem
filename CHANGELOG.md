# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

- `Added` for new features.
- `Changed` for changes in existing functionality.
- `Deprecated` for soon-to-be removed features.
- `Removed` for now removed features.
- `Fixed` for any bug fixes.
- `Security` in case of vulnerabilities

## [1.1.0] - 2026.12.09

### Added

- Tested up to PHP v8.5.
- Added PHPUnit tests, PHPStan analysis and a GitHub Actions workflow.
- Added `CLOUDFLARE_R2` and `DIGITALOCEAN_SPACES` disk names to `DiskName` class.

### Changed

- `getNames()` always returns disk names as strings, including numeric names.
- `exists()` checks disk names with a direct key lookup instead of searching an array.

### Removed

- Removed unused `league/flysystem-aws-s3-v3` dev dependency.

### Fixed

- Fixed `exists()` matching loosely equal disk names (such as `10.0` for a disk named `10`),
which caused `get()` to throw a `TypeError` instead of `DiskNotFoundException`.
- Fixed typo in README.

## [1.0.1] - 2024.12.23

### Added

- Tested up to PHP v8.4.
- Updated GitHub issue templates.

## [1.0.0] - 2023.08.15

### Added

- Initial release.