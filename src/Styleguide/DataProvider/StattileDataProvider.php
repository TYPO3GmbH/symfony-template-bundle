<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class StattileDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'stattile';
    }

    public function getData(): array
    {
        return [
            'tiles' => [
                ['label' => 'Open issues', 'value' => '1,284', 'note' => '32 new this week', 'accent' => 'primary'],
                ['label' => 'Open reviews', 'value' => '216', 'note' => '18 ready to merge', 'accent' => 'info'],
                ['label' => 'Needs attention', 'value' => '47', 'note' => 'Stale for more than 30 days', 'accent' => 'warning'],
                ['label' => 'Merged this month', 'value' => '389', 'note' => '12% more than last month', 'accent' => 'success'],
            ],
            'plainTiles' => [
                ['label' => 'Contributors', 'value' => '312', 'note' => 'In the last 90 days'],
                ['label' => 'Releases', 'value' => '6', 'note' => 'Since January'],
            ],
            'segments' => [
                ['label' => 'Ready', 'color' => 'info', 'count' => 120],
                ['label' => 'Merge conflict', 'color' => 'danger', 'count' => 36],
                ['label' => 'Work in progress', 'color' => 'warning', 'count' => 60],
            ],
            'total' => 216,
            'versions' => [
                ['name' => 'TYPO3 14.0', 'tone' => 'info', 'status' => 'In development', 'value' => 84, 'label' => 'issues open', 'done' => 61, 'done_label' => 'fixed'],
                ['name' => 'TYPO3 13.4', 'tone' => 'success', 'status' => 'Supported', 'value' => 203, 'label' => 'issues open', 'done' => 78, 'done_label' => 'fixed'],
                ['name' => 'TYPO3 12.4', 'tone' => 'warning', 'status' => 'Security only', 'value' => 41, 'label' => 'issues open', 'done' => 92, 'done_label' => 'fixed'],
            ],
        ];
    }
}
