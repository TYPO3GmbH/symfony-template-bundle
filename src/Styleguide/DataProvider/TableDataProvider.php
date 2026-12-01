<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TableDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'table';
    }

    public function getData(): array
    {
        return [
            'trackers' => ['Bug', 'Feature', 'Task'],
            'categories' => [
                ['name' => 'Backend', 'counts' => [12, 4, 0], 'muted' => false],
                ['name' => 'Frontend', 'counts' => [7, 2, 1], 'muted' => false],
                ['name' => 'Indexed Search', 'counts' => [5, 0, 2], 'muted' => false],
                ['name' => 'Without category', 'counts' => [3, 0, 0], 'muted' => true],
            ],
            'dots' => [
                ['name' => 'bug', 'label' => 'Bug'],
                ['name' => 'feature', 'label' => 'Feature'],
                ['name' => 'task', 'label' => 'Task'],
                ['name' => 'story', 'label' => 'Story'],
                ['name' => 'epic', 'label' => 'Epic'],
                ['name' => null, 'label' => 'Other'],
            ],
            'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'years' => [
                ['year' => 2025, 'values' => [41, 58, 77, 96, 130, 62], 'shades' => [1, 2, 3, 4, 5, 2]],
                ['year' => 2026, 'values' => [75, 30, 55, 128, 99, 24], 'shades' => [3, 1, 2, 5, 4, 1]],
            ],
            'week' => [
                'hours' => range(0, 23),
                'levels' => range(0, 7),
                'days' => [
                    ['name' => 'Mon', 'levels' => [1, 1, 1, 1, 1, 1, 2, 3, 4, 4, 3, 4, 4, 3, 3, 4, 4, 2, 3, 3, 3, 2, 1, 1]],
                    ['name' => 'Tue', 'levels' => [1, 1, 1, 1, 1, 2, 2, 3, 7, 5, 4, 5, 3, 3, 4, 3, 3, 2, 2, 3, 3, 2, 1, 1]],
                    ['name' => 'Wed', 'levels' => [1, 1, 1, 1, 1, 1, 2, 3, 4, 4, 4, 4, 3, 4, 4, 4, 3, 2, 2, 3, 3, 2, 1, 1]],
                    ['name' => 'Thu', 'levels' => [1, 1, 1, 1, 1, 1, 2, 3, 4, 3, 3, 3, 3, 3, 3, 3, 3, 2, 2, 3, 3, 3, 2, 1]],
                    ['name' => 'Fri', 'levels' => [1, 1, 1, 1, 1, 2, 2, 3, 4, 4, 4, 4, 4, 4, 3, 3, 2, 2, 2, 2, 2, 2, 1, 1]],
                    ['name' => 'Sat', 'levels' => [1, 1, 1, 1, 1, 1, 1, 2, 2, 2, 2, 2, 2, 2, 1, 2, 1, 1, 2, 1, 1, 1, 1, 1]],
                    ['name' => 'Sun', 'levels' => [1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 2, 2, 1, 1, 2, 1, 1, 2, 1, 1, 1, 1, 1, 1]],
                ],
            ],
            'rows' => [
                ['month' => 'January', 'opened' => 52, 'closed' => 41],
                ['month' => 'February', 'opened' => 47, 'closed' => 50],
                ['month' => 'March', 'opened' => 63, 'closed' => null],
                ['month' => 'April', 'opened' => 58, 'closed' => 61],
                ['month' => 'May', 'opened' => 71, 'closed' => 66],
                ['month' => 'June', 'opened' => 44, 'closed' => 49],
                ['month' => 'July', 'opened' => 39, 'closed' => 52],
                ['month' => 'August', 'opened' => 56, 'closed' => 47],
            ],
        ];
    }
}
