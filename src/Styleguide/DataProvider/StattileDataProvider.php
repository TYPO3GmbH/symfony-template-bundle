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
            'inset' => [
                'sides' => [
                    ['label' => 'Given', 'title' => 'Changes of others you reviewed', 'value' => '46', 'tone' => 'better', 'delta' => '15%', 'icon' => 'actions-arrow-up', 'note' => 'changes · 112 votes and comments', 'sparkline' => TrendDataProvider::sparkline([3, 5, 4, 6, 2, 7, 5, 8, 6, 9, 7, 4], 'var(--chart-1)', true)],
                    ['label' => 'Received', 'title' => 'Changes of yours others reviewed', 'value' => '31', 'tone' => 'neutral', 'delta' => '3%', 'icon' => 'actions-arrow-up', 'note' => 'changes · 64 votes and comments', 'sparkline' => TrendDataProvider::sparkline([2, 3, 4, 2, 3, 5, 3, 4, 2, 4, 3, 2], 'var(--chart-1)', true)],
                ],
                'balance' => ['label' => 'Giving', 'text' => 'You review 1.5× as many changes as others review of yours. Thank you!'],
            ],
            'tiles' => [
                ['label' => 'Open issues', 'value' => '1,284', 'note' => '32 new this week'],
                ['label' => 'Open reviews', 'value' => '216', 'note' => '18 ready to merge'],
                ['label' => 'Needs attention', 'value' => '47', 'note' => 'Stale for more than 30 days'],
                ['label' => 'Merged this month', 'value' => '389', 'note' => '12% more than last month'],
            ],
            'five' => [
                ['label' => 'Changes merged', 'value' => 4425, 'delta' => '+1,037', 'tone' => 'better', 'note' => 'Changes merged into any branch'],
                ['label' => 'Merged into main', 'value' => 2613, 'delta' => '+770', 'tone' => 'better', 'note' => 'Changes merged into the development branch'],
                ['label' => 'Features', 'value' => 187, 'delta' => '+86', 'tone' => 'better', 'note' => 'Changes "[FEATURE]" merged into main'],
                ['label' => 'Bugfixes', 'value' => 1057, 'delta' => '+324', 'tone' => 'better', 'note' => 'Changes "[BUGFIX]" merged into main'],
                ['label' => 'Breaking changes', 'value' => 41, 'delta' => '-16', 'tone' => 'neutral', 'note' => 'Changes with the tag "[!!!]"'],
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
            'preview' => ['total' => 42, 'label' => 'issues'],
            'round' => [
                'name' => 'Gerrit changes', 'tone' => 'success', 'status' => 'OK', 'share' => 64, 'label' => 'compared with Gerrit in this round',
                'facts' => [
                    ['label' => 'Started', 'value' => '1 Dec 2026, 09:30'],
                    ['label' => 'Down to', 'value' => '14 Mar 2025'],
                    ['label' => 'Missing', 'value' => '12'],
                    ['label' => 'Removed', 'value' => '3'],
                ],
                'last' => [
                    ['label' => 'Started', 'value' => '30 Nov 2026, 21:00'],
                    ['label' => 'Finished', 'value' => '30 Nov 2026, 21:34'],
                    ['label' => 'Missing', 'value' => '0'],
                    ['label' => 'Removed', 'value' => '0'],
                ],
            ],
        ];
    }
}
