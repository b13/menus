![CI](https://github.com/b13/menus/actions/workflows/ci.yml/badge.svg)

# Menus for TYPO3—Fast Menus in a Fast Way

> 📖 **Full documentation:** [b13.com/typo3-extensions/menus/documentation](https://b13.com/typo3-extensions/menus/documentation?utm_source=readme&utm_medium=referral&utm_campaign=menus)

TYPO3 CMS is known for handling large websites with lots of content. TYPO3 Core
provides several ways to build navigation / menus in a very flexible way. However,
generating menus with HMENU has been a tedious issue in most of our large-scale
projects: every menu relies on HMENU, its states are cached per page, and
"special" menus need a cryptic syntax.

Menus builds menus once, caches the results, and applies active states
afterwards, which reduces the amount of cached data. It ships TypoScript cObjects
and DataProcessors for Fluid-based page templates for tree menus, language menus,
list menus, and breadcrumbs.

## Compatibility

TYPO3 v12.4 LTS, v13.4 LTS, and v14.3, PHP 8.3+.

Release notes live in [CHANGELOG.md](CHANGELOG.md).

## Installation

```bash
composer req b13/menus
```

Or install it via TYPO3's Extension Manager from the
[TYPO3 Extension Repository](https://extensions.typo3.org) using the extension key `menus`.

## Documentation

Read it [on b13.com](https://b13.com/typo3-extensions/menus/documentation?utm_source=readme&utm_medium=referral&utm_campaign=menus),
or start at [Documentation/Index.md](Documentation/Index.md) in this repository.

| Chapter | What It Covers |
|---|---|
| [Introduction](Documentation/Introduction.md) | Why HMENU is slow for large sites, features, common options |
| [Installation](Documentation/Installation.md) | Composer or Extension Manager, requirements |
| [Tree Menu](Documentation/TreeMenu.md) | Mega menus, mobile menus, sitemaps |
| [Language Menu](Documentation/LanguageMenu.md) | Language switchers |
| [List Menu](Documentation/ListMenu.md) | Link lists of selected pages |
| [Breadcrumbs](Documentation/Breadcrumbs.md) | Rootline menus |
| [Dynamic Configuration (stdWrap)](Documentation/DynamicConfiguration.md) | Menu properties computed per page |
| [Caching and Technical Details](Documentation/TechnicalDetails.md) | Caching, FAQ, ToDos |
| [Migrating from MenuProcessor](Documentation/FluidMigration.md) | Moving from the Core `MenuProcessor` |

## License

The extension is licensed under GPL v2+, same as the TYPO3 Core. For details see the LICENSE file in this repository.

## Open Issues

If you find an issue, feel free to create an issue on GitHub or a pull request.

## Credits

Menus was created by Benni Mack and is maintained by
[b13 GmbH](https://b13.com/?utm_source=readme&utm_medium=referral&utm_campaign=menus), Stuttgart, Germany.

[Find more TYPO3 extensions we have developed](https://b13.com/typo3-extensions?utm_source=readme&utm_medium=referral&utm_campaign=menus)
that help us deliver value in client projects. As part of our work, we focus on
testing and best practices to ensure long-term performance, reliability, and
results in all our code.
