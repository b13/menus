<?php

declare(strict_types=1);

namespace B13\Menus\Tests\Functional\DataProcessing;

/*
 * This file is part of TYPO3 CMS-based extension "menus" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\Menus\DataProcessing\TreeMenu;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\Page\PageInformation;

class TreeMenuProcessorTest extends DataProcessing
{
    /**
     * @return array
     */
    public static function setupDataProvider()
    {
        return [
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 2],
                'expected' => [
                    [
                        'uid' => 2,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => true,
                        'subpages' => [
                            [
                                'uid' => 3,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                    [
                        'uid' => 4,
                        'hasSubpages' => false,
                        'level' => 1,
                        'isInRootLine' => false,
                        'isCurrentPage' => false,
                    ],
                ],
            ],
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 0, 'includeRootPages' => true],
                'expected' => [
                    [
                        'uid' => 1,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => false,
                        'subpages' => [
                            [
                                'uid' => 2,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => true,
                                'isCurrentPage' => true,
                            ],
                            [
                                'uid' => 4,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 2, 'includeRootPages' => true],
                'expected' => [
                    [
                        'uid' => 1,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => false,
                        'subpages' => [
                            [
                                'uid' => 2,
                                'hasSubpages' => true,
                                'level' => 2,
                                'isInRootLine' => true,
                                'isCurrentPage' => true,
                                'subpages' => [
                                    [
                                        'uid' => 3,
                                        'hasSubpages' => false,
                                        'level' => 3,
                                        'isInRootLine' => false,
                                        'isCurrentPage' => false,
                                    ],
                                ],
                            ],
                            [
                                'uid' => 4,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'tsfe' => ['id' => 5, 'rootLine' => [['uid' => 1], ['uid' => 2], ['uid' => 5]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 2],
                'expected' => [
                    [
                        'uid' => 2,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => false,
                        'subpages' => [
                            [
                                'uid' => 3,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                    [
                        'uid' => 4,
                        'hasSubpages' => false,
                        'level' => 1,
                        'isInRootLine' => false,
                        'isCurrentPage' => false,
                    ],
                ],
            ],
            // includeNotInMenu option tests
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 2, 'includeNotInMenu' => 1],
                'expected' => [
                    [
                        'uid' => 2,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => true,
                        'subpages' => [
                            [
                                'uid' => 3,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                            [
                                'uid' => 5,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                    [
                        'uid' => 4,
                        'hasSubpages' => false,
                        'level' => 1,
                        'isInRootLine' => false,
                        'isCurrentPage' => false,
                    ],
                    [
                        'uid' => 6,
                        'hasSubpages' => false,
                        'level' => 1,
                        'isInRootLine' => false,
                        'isCurrentPage' => false,
                    ],
                ],
            ],
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 0, 'includeRootPages' => true, 'includeNotInMenu' => 1],
                'expected' => [
                    [
                        'uid' => 1,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => false,
                        'subpages' => [
                            [
                                'uid' => 2,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => true,
                                'isCurrentPage' => true,
                            ],
                            [
                                'uid' => 4,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                            [
                                'uid' => 6,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 2, 'includeRootPages' => true, 'includeNotInMenu' => 1],
                'expected' => [
                    [
                        'uid' => 1,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => false,
                        'subpages' => [
                            [
                                'uid' => 2,
                                'hasSubpages' => true,
                                'level' => 2,
                                'isInRootLine' => true,
                                'isCurrentPage' => true,
                                'subpages' => [
                                    [
                                        'uid' => 3,
                                        'hasSubpages' => false,
                                        'level' => 3,
                                        'isInRootLine' => false,
                                        'isCurrentPage' => false,
                                    ],
                                    [
                                        'uid' => 5,
                                        'hasSubpages' => false,
                                        'level' => 3,
                                        'isInRootLine' => false,
                                        'isCurrentPage' => false,
                                    ],
                                ],
                            ],
                            [
                                'uid' => 4,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                            [
                                'uid' => 6,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'tsfe' => ['id' => 5, 'rootLine' => [['uid' => 1], ['uid' => 2], ['uid' => 5]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 2, 'includeRootPages' => true, 'includeNotInMenu' => 1],
                'expected' => [
                    [
                        'uid' => 1,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => false,
                        'subpages' => [
                            [
                                'uid' => 2,
                                'hasSubpages' => true,
                                'level' => 2,
                                'isInRootLine' => true,
                                'isCurrentPage' => false,
                                'subpages' => [
                                    [
                                        'uid' => 3,
                                        'hasSubpages' => false,
                                        'level' => 3,
                                        'isInRootLine' => false,
                                        'isCurrentPage' => false,
                                    ],
                                    [
                                        'uid' => 5,
                                        'hasSubpages' => false,
                                        'level' => 3,
                                        'isInRootLine' => true,
                                        'isCurrentPage' => true,
                                    ],
                                ],
                            ],
                            [
                                'uid' => 4,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                            [
                                'uid' => 6,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'tsfe' => ['id' => 6, 'rootLine' => [['uid' => 1], ['uid' => 6]]],
                'configuration' => ['as' => 'my-tree', 'entryPoints' => 1, 'depth' => 2, 'includeRootPages' => true, 'includeNotInMenu' => 1],
                'expected' => [
                    [
                        'uid' => 1,
                        'hasSubpages' => true,
                        'level' => 1,
                        'isInRootLine' => true,
                        'isCurrentPage' => false,
                        'subpages' => [
                            [
                                'uid' => 2,
                                'hasSubpages' => true,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                                'subpages' => [
                                    [
                                        'uid' => 3,
                                        'hasSubpages' => false,
                                        'level' => 3,
                                        'isInRootLine' => false,
                                        'isCurrentPage' => false,
                                    ],
                                    [
                                        'uid' => 5,
                                        'hasSubpages' => false,
                                        'level' => 3,
                                        'isInRootLine' => false,
                                        'isCurrentPage' => false,
                                    ],
                                ],
                            ],
                            [
                                'uid' => 4,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => false,
                                'isCurrentPage' => false,
                            ],
                            [
                                'uid' => 6,
                                'hasSubpages' => false,
                                'level' => 2,
                                'isInRootLine' => true,
                                'isCurrentPage' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    #[Test]
    #[DataProvider('setupDataProvider')]
    public function processTest(array $tsfe, array $configuration, array $expected): void
    {
        $site = GeneralUtility::makeInstance(Site::class, 'main', $tsfe['id'], []);
        $request = GeneralUtility::makeInstance(ServerRequest::class);
        $request = $request->withAttribute('site', $site);
        $request = $request->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE);
        if (GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion() > 12) {
            $cacheDataCollector = new CacheDataCollector();
            $request = $request->withAttribute('frontend.cache.collector', $cacheDataCollector);
            $pageInformation = new PageInformation();
            $pageInformation->setRootLine($tsfe['rootLine']);
            $pageInformation->setId($tsfe['id']);
            $request = $request->withAttribute('frontend.page.information', $pageInformation);
        } else {
            $GLOBALS['TSFE'] = $this->getTypoScriptFrontendController($site, $tsfe['id']);
            $GLOBALS['TSFE']->rootLine = $tsfe['rootLine'];
            $GLOBALS['TSFE']->id = $tsfe['id'];
        }
        $GLOBALS['TYPO3_REQUEST'] = $request;

        $treeMenuProccessor = GeneralUtility::makeInstance(TreeMenu::class);
        $contentObjectRenderer = GeneralUtility::makeInstance(ContentObjectRenderer::class);
        $contentObjectRenderer->setRequest($request);
        $treeMenu = $treeMenuProccessor->process($contentObjectRenderer, [], $configuration, []);
        $this->reduceResultsRecursive($treeMenu['my-tree']);
        self::assertSame($expected, $treeMenu['my-tree']);
    }

    /**
     * @return array
     */
    public static function cacheDataProvider()
    {
        return [
            // entry point 2
            [
                'tsfe' => ['id' => 1, 'rootLine' => [['uid' => 1]]],
                'entryPoints' => 2,
                'expectedTags' => ['menuId_2', 'menuId_3'],
            ],
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'entryPoints' => 2,
                'expectedTags' => ['menuId_2', 'menuId_3'],
            ],
            [
                'tsfe' => ['id' => 3, 'rootLine' => [['uid' => 1], ['uid' => 2], ['uid' => 3]]],
                'entryPoints' => 2,
                'expectedTags' => ['menuId_2', 'menuId_3'],
            ],
            // entry point 1
            [
                'tsfe' => ['id' => 1, 'rootLine' => [['uid' => 1]]],
                'entryPoints' => 1,
                'expectedTags' => ['menuId_1', 'menuId_2', 'menuId_4'],
            ],
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2]]],
                'entryPoints' => 1,
                'expectedTags' => ['menuId_1', 'menuId_2', 'menuId_4'],
            ],
            [
                'tsfe' => ['id' => 2, 'rootLine' => [['uid' => 1], ['uid' => 2], ['uid' => 3]]],
                'entryPoints' => 1,
                'expectedTags' => ['menuId_1', 'menuId_2', 'menuId_4'],
            ],
            // menuId_3 is not added for entry point 1, because its subpages are beyond the depth
        ];
    }

    #[Test]
    #[DataProvider('cacheDataProvider')]
    public function menuIdTagsAreAddedToPageCache(array $tsfe, int $entryPoints, array $expectedTags): void
    {
        $site = GeneralUtility::makeInstance(Site::class, 'main', $tsfe['id'], []);
        $request = GeneralUtility::makeInstance(ServerRequest::class);
        $request = $request->withAttribute('site', $site);
        $request = $request->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE);
        if (GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion() > 12) {
            $cacheDataCollector = new CacheDataCollector();
            $request = $request->withAttribute('frontend.cache.collector', $cacheDataCollector);
            $pageInformation = new PageInformation();
            $pageInformation->setRootLine($tsfe['rootLine']);
            $pageInformation->setId($tsfe['id']);
            $request = $request->withAttribute('frontend.page.information', $pageInformation);
        } else {
            $GLOBALS['TSFE'] = $this->getTypoScriptFrontendController($site, $tsfe['id']);
            $GLOBALS['TSFE']->rootLine = $tsfe['rootLine'];
            $GLOBALS['TSFE']->id = $tsfe['id'];
        }
        $GLOBALS['TYPO3_REQUEST'] = $request;

        $configuration = ['as' => 'my-tree', 'entryPoints' => $entryPoints, 'depth' => 2];

        $treeMenuProccessor = GeneralUtility::makeInstance(TreeMenu::class);
        $contentObjectRenderer = GeneralUtility::makeInstance(ContentObjectRenderer::class);
        $contentObjectRenderer->setRequest($request);
        $treeMenuProccessor->process($contentObjectRenderer, [], $configuration, []);
        if (GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion() > 12) {
            $pageCacheTags = array_map(fn (CacheTag $cacheTag) => $cacheTag->name, $cacheDataCollector->getCacheTags());
        } else {
            $pageCacheTags = $GLOBALS['TSFE']->getPageCacheTags();
        }

        self::assertSame(count($expectedTags), count($pageCacheTags));
        foreach ($expectedTags as $expectedTag) {
            self::assertTrue(in_array($expectedTag, $pageCacheTags, true));
        }
    }
}
