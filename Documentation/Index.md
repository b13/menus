# Menus for TYPO3

Menus builds navigation for TYPO3 frontends without HMENU: tree menus, language
menus, list menus, and breadcrumbs. It fetches the pages once, caches the
result, and applies active states afterwards, so the cached data stays small.
Each menu type comes as a TypoScript cObject and as a DataProcessor for
Fluid-based page templates.

## Compatibility

TYPO3 v12.4 LTS, v13.4 LTS, and v14.3, PHP 8.3+.

## Contents

| Chapter | What It Covers |
|---|---|
| [Introduction](Introduction.md) | Why HMENU is slow for large sites, features, common options for menus and items |
| [Installation](Installation.md) | Composer or Extension Manager, requirements |
| [Tree Menu](TreeMenu.md) | Mega menus, mobile menus, sitemaps with `TREEMENU` or the `TreeMenu` DataProcessor |
| [Language Menu](LanguageMenu.md) | Language switchers with `LANGUAGEMENU` or the `LanguageMenu` DataProcessor |
| [List Menu](ListMenu.md) | Link lists of selected pages with `LISTMENU` or the `ListMenu` DataProcessor |
| [Breadcrumbs](Breadcrumbs.md) | Rootline menus with `BREADCRUMBS` or the `BreadcrumbsMenu` DataProcessor |
| [Dynamic Configuration (stdWrap)](DynamicConfiguration.md) | Menu properties computed per page, such as the siblings of the current page |
| [Caching and Technical Details](TechnicalDetails.md) | How records and rendering are cached, options the extension leaves out |
| [Migrating from MenuProcessor](FluidMigration.md) | Moving TypoScript and Fluid templates from the Core `MenuProcessor` |

## Where to Start

**Installing it for the first time?** Read [Installation](Installation.md), then
the chapter of the menu type you need: [Tree Menu](TreeMenu.md),
[Language Menu](LanguageMenu.md), [List Menu](ListMenu.md), or
[Breadcrumbs](Breadcrumbs.md).

**Coming from the Core MenuProcessor?** Read
[Migrating from MenuProcessor](FluidMigration.md) for the TypoScript and template
changes.
