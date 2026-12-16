# Changelog

All notable changes to `b13/menus` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.0.2] — 2026-12-16

### Fixed
- **TREEMENU renders each level with its own configuration.** Subpages now
  use `renderObj.level<n+1>`, and all pages of one level use
  `renderObj.level<n>`. Before, subpages were rendered with the configuration
  of their parent level, and every sibling after a page with subpages used the
  configuration of the next level, or was dropped if that level had none.

### Changed
- **The extension icon has no CSS.** It uses presentation attributes only, so
  the backend can render it inline. It looks the same.

### Documentation
- **Documentation moved to the `Documentation` folder.** The README is now a
  short overview with compatibility, installation, and a chapter list. The full
  documentation is also available at
  [b13.com/typo3-extensions/menus/documentation](https://b13.com/typo3-extensions/menus/documentation?utm_source=changelog&utm_medium=referral&utm_campaign=menus).
- **Language menus keep route arguments.** The Language Menu chapter shows how
  to use `addQueryString` so that a language switcher on a page with route
  arguments, such as a news detail page, links to the same record in the other
  language.

### Tests
- **TYPO3 v12 is no longer tested in CI.** v12 LTS has reached its end of life.
  The version constraints still allow v12.4.

## [2.0.1] — 2026-04-24

### Changed
- **Release workflow updated.** CI and the TER publishing workflow were
  updated. No changes to the extension code.

## [2.0.0] — 2026-04-22

### Added
- **TYPO3 v14 support.** Menus runs on TYPO3 v12.4 LTS, v13.4 LTS, and v14.3.

### Removed
- **TYPO3 v11 support.** Use 1.x for TYPO3 v11.
- **PHP below 8.3.** Menus now requires PHP 8.3 or higher.

## [1.1.3] — 2025-11-07

### Fixed
- **Menu cache tags on TYPO3 v13.** In v13, cache tags are passed by
  reference into the DataHandler hook. Menus now adds its menu tags to that
  list instead of flushing them itself, so TYPO3 clears them together with the
  page caches.

## [1.1.2] — 2025-02-18

### Fixed
- **No PHP 8.4 warnings.**

## [1.1.1] — 2024-11-19

### Fixed
- **TYPO3 v13 in `ext_emconf.php`.** The version constraints now match
  `composer.json`, so the Extension Manager accepts v13.

## [1.1.0] — 2024-11-19

### Added
- **TYPO3 v13 support.**
- **`CacheIdentifierForMenuEvent`.** Listeners can change the cache identifier
  of a menu, for example to cache menus per user group or per context.

### Removed
- **TYPO3 v10 support.** Use 1.0.x for TYPO3 v10.

### Fixed
- **Language menu cache identifier** now uses the cache prefix of the current
  site language.

## [1.0.3] and earlier

See the [README](README.md) and the [documentation](Documentation/Index.md)
for features. Versions up to 1.0.3 support TYPO3 v10 to v12.
