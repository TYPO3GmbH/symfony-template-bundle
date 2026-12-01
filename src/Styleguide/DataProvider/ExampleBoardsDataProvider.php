<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

/**
 * The overview of the sprint boards of Forger at /boards, by category, with
 * the figures of the live page.
 */
final class ExampleBoardsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/boards';
    }

    public function getData(): array
    {
        return [
            'categories' => [
                [
                    'identifier' => 'initiatives',
                    'name' => 'Initiatives',
                    'icon' => 'actions-rocket',
                    'boards' => [
                        ['name' => 'Accessibility', 'count' => ['blocked' => 3, 'open' => 33, 'review' => 22, 'closed' => 9, 'total' => 67]],
                        ['name' => 'EXT:form', 'count' => ['blocked' => 2, 'open' => 19, 'review' => 28, 'closed' => 62, 'total' => 111]],
                        ['name' => 'EXT:form Sprint', 'count' => ['blocked' => 0, 'open' => 8, 'review' => 6, 'closed' => 0, 'total' => 14]],
                    ],
                ],
                [
                    'identifier' => 'reviews',
                    'name' => 'Reviews',
                    'icon' => 'actions-code-pull-request',
                    'boards' => [
                        ['name' => 'Bugfixes', 'changes' => ['missesBoth' => 90, 'missesCodeReview' => 4, 'missesTesting' => 4, 'hasPlusOne' => 41, 'mergeConflict' => 49, 'blocked' => 36]],
                        ['name' => 'Tasks', 'changes' => ['missesBoth' => 36, 'missesCodeReview' => 1, 'missesTesting' => 1, 'hasPlusOne' => 12, 'mergeConflict' => 37, 'blocked' => 15]],
                        ['name' => 'Features', 'changes' => ['missesBoth' => 24, 'missesCodeReview' => 3, 'missesTesting' => 3, 'hasPlusOne' => 5, 'mergeConflict' => 39, 'blocked' => 20]],
                    ],
                ],
                [
                    'identifier' => 'core',
                    'name' => 'TYPO3 Core',
                    'icon' => 'actions-brand-typo3',
                    'boards' => [
                        ['name' => 'Contribution Night 2026', 'count' => ['blocked' => 1, 'open' => 21, 'review' => 32, 'closed' => 0, 'total' => 54]],
                        ['name' => 'Next Patchlevel', 'count' => ['blocked' => 2, 'open' => 19, 'review' => 20, 'closed' => 0, 'total' => 41]],
                    ],
                ],
            ],
        ];
    }
}
