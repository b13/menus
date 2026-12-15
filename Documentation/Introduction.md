# Introduction

TYPO3 CMS is known for handling large websites with lots of content. TYPO3 Core provides several ways to build
navigation / menus in a very flexible way. However, generating menus has been a tedious issue in most of our
large-scale projects. With TYPO3 v9, the performance of generating menus improved when it comes to URL generation,
but a few conceptual issues within linking and menu generation still exist:

1. All logic relies on HMENU

   Every menu is generated using HMENU, even the MenuDataProcessor for Fluid is using this. Yes, it's powerful, but also
   offers a lot of options we do not need in most circumstances.

2. HMENU saves states for each page

   HMENU offers the possibility to define A LOT of states ("active", "current", "has children"). This information is
   different for each page - obviously - which is then cached in a separate cache entry in `cache_hash` - making
   the cache entries fairly large even though we do not use states.

   We use `expAll` (expand all subpages for all other pages as well) which makes the requests to the pages
   enormously large.

3. HMENU has a cryptic syntax for "special" menus

   Nowadays, it is fairly common to build menus for footer navigation, mega-menus, sitemap-like menus for an additional
   sidebar. Using "special." for language menus, for "directories" or just a simple list of pages, seems rather complex.

This extension tries to overcome these pitfalls by
 * building menus once, then caches the results and afterwards applying active states (reduce amount of cached data).
   This is especially important for Tree-based menus,
 * introducing new cObjects and DataProcessors for the specific use cases making them more understandable for
   non-TYPO3-Gurus.

## Features

The extension ships TypoScript cObjects and TypoScript DataProcessors for Fluid-based page templates.

### Common Options for All Menus

* excludePages - a list of page IDs (and their subpages if Tree Menu or Breadcrumbs is used) to exclude from the page
* excludeDoktypes - a list of doktypes that are not rendered. BE_USER_SECTIONs are excluded by default. SYS_FOLDERs are queried (for subpages etc) but never rendered.
* includeNotInMenu - include pages with nav_hide set to 1, instead of ignoring them

### Common Options for Items

In TypoScript this is available as `field:isSpacer`, in Fluid, this is accessible in `{page.isSpacer}`

```text
- {page.isCurrentPage} (bool)
- {page.isInRootLine} (bool)
- {page.isSpacer} (bool)
- {page.hasSubpages} (bool) - TreeMenu only
- {page.subpages} (array) - TreeMenu only
```
