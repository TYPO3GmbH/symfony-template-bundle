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
 * Boards as Forger shows them on its overview: the issues of a board by
 * state, the open changes of a board of reviews by what they still need.
 */
final class BoardCardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'boardcard';
    }

    public function getData(): array
    {
        return [
            'issueBoards' => [
                ['name' => 'Accessibility', 'count' => ['blocked' => 3, 'open' => 33, 'review' => 22, 'closed' => 9, 'total' => 67]],
                ['name' => 'EXT:form', 'count' => ['blocked' => 2, 'open' => 19, 'review' => 28, 'closed' => 62, 'total' => 111]],
                ['name' => 'EXT:form Sprint', 'count' => ['blocked' => 0, 'open' => 8, 'review' => 6, 'closed' => 0, 'total' => 14]],
            ],
            'reviewBoards' => [
                ['name' => 'Bugfixes', 'changes' => ['missesBoth' => 90, 'missesCodeReview' => 4, 'missesTesting' => 4, 'hasPlusOne' => 41, 'mergeConflict' => 49, 'blocked' => 36]],
                ['name' => 'Tasks', 'changes' => ['missesBoth' => 36, 'missesCodeReview' => 1, 'missesTesting' => 1, 'hasPlusOne' => 12, 'mergeConflict' => 37, 'blocked' => 15]],
                ['name' => 'Features', 'changes' => ['missesBoth' => 24, 'missesCodeReview' => 3, 'missesTesting' => 3, 'hasPlusOne' => 5, 'mergeConflict' => 39, 'blocked' => 20]],
            ],
            'stateBoards' => [
                ['name' => 'Next Major', 'count' => ['blocked' => 0, 'open' => 0, 'review' => 0, 'closed' => 0, 'total' => 0], 'members' => 0],
                ['name' => 'Old query', 'count' => null, 'members' => 0],
                ['name' => 'Security team', 'count' => ['blocked' => 1, 'open' => 4, 'review' => 2, 'closed' => 5, 'total' => 12], 'members' => 5],
            ],
        ];
    }
}
