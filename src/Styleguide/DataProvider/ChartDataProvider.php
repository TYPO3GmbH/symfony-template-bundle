<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ChartDataProvider implements DemoDataProviderInterface
{
    /**
     * Per day: the label, changes and issues.
     */
    private const array DAYS = [
        ['Mon', 14, 6], ['Tue', 18, 9], ['Wed', 11, 4], ['Thu', 21, 8], ['Fri', 16, 5], ['Sat', 3, 1], ['Sun', 2, 0],
    ];

    public static function getKey(): string
    {
        return 'chart';
    }

    public function getData(): array
    {
        $days = [];
        $top = max(array_map(static fn (array $day): int => $day[1] + $day[2], self::DAYS));
        foreach (self::DAYS as [$label, $changes, $issues]) {
            $days[] = [
                'label' => $label,
                'height' => round(($changes + $issues) / $top * 100, 1),
                'tip' => \sprintf("%s\nChanges: %d\nIssues: %d", $label, $changes, $issues),
                'parts' => [
                    ['color' => '--chart-1', 'count' => $changes],
                    ['color' => '--chart-2', 'count' => $issues],
                ],
            ];
        }

        return [
            'tooltip' => [
                'top' => $top,
                'days' => $days,
                'shown' => $days[3]['tip'],
            ],
            'categorical' => [
                ['property' => '--chart-1', 'hex' => '#2a78d6', 'name' => 'Blue'],
                ['property' => '--chart-2', 'hex' => '#eb6834', 'name' => 'Orange'],
                ['property' => '--chart-3', 'hex' => '#1baf7a', 'name' => 'Green'],
                ['property' => '--chart-4', 'hex' => '#eda100', 'name' => 'Yellow'],
                ['property' => '--chart-5', 'hex' => '#e87ba4', 'name' => 'Pink'],
                ['property' => '--chart-6', 'hex' => '#008300', 'name' => 'Dark green'],
                ['property' => '--chart-7', 'hex' => '#0088a8', 'name' => 'Teal'],
                ['property' => '--chart-8', 'hex' => '#6250d6', 'name' => 'Violet'],
            ],
            'sequential' => [
                ['property' => '--chart-seq-1', 'hex' => '#184f95', 'name' => 'Now'],
                ['property' => '--chart-seq-2', 'hex' => '#3987e5', 'name' => 'A year before'],
                ['property' => '--chart-seq-3', 'hex' => '#86b6ef', 'name' => 'Two years before'],
            ],
        ];
    }
}
