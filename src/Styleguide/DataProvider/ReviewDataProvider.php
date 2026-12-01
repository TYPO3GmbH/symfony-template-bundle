<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;
use T3G\Bundle\TemplateBundle\ThemeConstants;

final class ReviewDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'review';
    }

    public function getData(): array
    {
        return [
            'colors' => ThemeConstants::getReviewColors(),
            'review' => [
                'id' => 105432,
                'title' => 'Respect language fallback in indexed search results',
                'topic' => 'no topic',
                'branches' => [
                    ['label' => 'main', 'class' => 'success'],
                    ['label' => '13.4', 'class' => 'danger'],
                    ['label' => '12.4', 'class' => 'info'],
                ],
                'files' => 6,
                'patchsets' => 2,
                'created' => '1 hour ago',
                'updated' => '27 minutes ago',
            ],
            'notes' => [
                ['color' => 'warning', 'text' => 'Needs rebase'],
                ['color' => 'danger', 'text' => 'Merge conflict'],
                ['color' => 'success', 'text' => 'Ready to merge'],
                ['color' => 'info', 'text' => 'Waiting for CI'],
            ],
            'board' => [
                [
                    'title' => 'Unchecked',
                    'reviews' => [
                        ['id' => 88541, 'type' => 'bugfix', 'title' => '[BUGFIX] Invoke correct 404 / 403 error action', 'author' => 'Sybille Peters', 'updated' => '1 month ago', 'files' => 5, 'patchsets' => 10, 'branch' => null],
                        ['id' => 92672, 'type' => 'bugfix', 'title' => '[BUGFIX] Handle _TRANSLATION_SOURCE for usages of menu processors', 'author' => 'Georg Ringer', 'updated' => '13 days ago', 'files' => 2, 'patchsets' => 2, 'branch' => '13.4'],
                    ],
                ],
                [
                    'title' => 'Under review',
                    'reviews' => [
                        ['id' => 104871, 'type' => 'feature', 'title' => '[FEATURE] Add dark mode support to the backend', 'author' => 'Mira Svensson', 'updated' => '2 days ago', 'files' => 14, 'patchsets' => 4, 'branch' => null],
                        ['id' => 103310, 'type' => 'task', 'title' => '[TASK] Streamline DataHandler error messages', 'author' => 'Lukas Berger', 'updated' => '5 days ago', 'files' => 3, 'patchsets' => 1, 'branch' => '12.4'],
                    ],
                ],
            ],
        ];
    }
}
