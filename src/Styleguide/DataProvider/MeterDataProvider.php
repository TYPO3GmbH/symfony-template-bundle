<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class MeterDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'meter';
    }

    public function getData(): array
    {
        return [
            'crews' => [
                ['label' => 'Merges', 'carriers' => 2, 'people' => 9, 'shares' => [31.5, 22.4], 'work' => 'merges'],
                ['label' => 'Votes', 'carriers' => 4, 'people' => 31, 'shares' => [16.8, 13.1, 11.9, 9.7], 'work' => 'votes'],
            ],
            'meters' => [
                ['percent' => 80, 'tint' => null, 'small' => false],
                ['percent' => 45, 'tint' => 'success', 'small' => false],
                ['percent' => 62, 'tint' => 'warning', 'small' => false],
                ['percent' => 20, 'tint' => 'danger', 'small' => true],
            ],
            'categories' => [
                ['name' => 'Backend', 'count' => 128, 'percent' => 100, 'color' => 'var(--chart-2)'],
                ['name' => 'Frontend', 'count' => 74, 'percent' => 58, 'color' => 'var(--chart-1)'],
                ['name' => 'Indexed Search', 'count' => 31, 'percent' => 24, 'color' => '#0f8a7e'],
                ['name' => 'DataHandler', 'count' => 12, 'percent' => 9, 'color' => '#7c3aed'],
            ],
            'segments' => [
                ['label' => 'Done', 'class' => 'success', 'color' => null, 'count' => 5],
                ['label' => 'Open', 'class' => 'warning', 'color' => null, 'count' => 3],
                ['label' => 'Custom', 'class' => null, 'color' => '#7c3aed', 'count' => 2],
            ],
            'history' => [
                ['at' => '2026-11-30 10:00', 'label' => 'Success', 'tone' => 'success', 'skipped' => false],
                ['at' => '2026-11-30 10:05', 'label' => 'Success', 'tone' => 'success', 'skipped' => false],
                ['at' => '2026-11-30 10:10', 'label' => 'Success with warnings', 'tone' => 'warning', 'skipped' => false],
                ['at' => '2026-11-30 10:15', 'label' => 'Success', 'tone' => 'success', 'skipped' => false],
                ['at' => '2026-11-30 10:20', 'label' => 'Failed', 'tone' => 'danger', 'skipped' => false],
                ['at' => '2026-11-30 10:25', 'label' => 'Interrupted', 'tone' => 'purple', 'skipped' => false],
                ['at' => '2026-11-30 10:30', 'label' => 'Skipped, locked', 'tone' => 'neutral', 'skipped' => true],
                ['at' => '2026-11-30 10:35', 'label' => 'Skipped, locked', 'tone' => 'neutral', 'skipped' => true],
                ['at' => '2026-11-30 10:40', 'label' => 'Success', 'tone' => 'success', 'skipped' => false],
                ['at' => '2026-11-30 10:45', 'label' => 'Running', 'tone' => 'info', 'skipped' => false],
            ],
            'boardColumns' => [
                ['key' => 'blocked', 'label' => 'Blocked', 'count' => 2],
                ['key' => 'open', 'label' => 'Open', 'count' => 18],
                ['key' => 'wip', 'label' => 'In progress', 'count' => 9],
                ['key' => 'review', 'label' => 'In review', 'count' => 0],
                ['key' => 'done', 'label' => 'Done', 'count' => 13],
            ],
        ];
    }
}
