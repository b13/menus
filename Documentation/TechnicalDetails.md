# Caching and Technical Details

## Caching

Fetching the records is cached in a cache entry (with proper cache tags) within "cache_hash",
and the rendering is also cached in a separated cache entry within "cache_pages" for each page (regular),
where active state is applied.

## FAQ

This extension refrains from handling options `addQueryParams`, or `ADD_GET_PARAM`, or the `target` property
in order to deal with the pages as "native" as possible, like any other link.

## ToDos

- add `includeSpacer` option
- extract stdWrap functionality out of caching parameters
