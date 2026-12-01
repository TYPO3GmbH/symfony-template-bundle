<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ColumnChartDataProvider implements DemoDataProviderInterface
{
    private const array SERIES = [
        ['key' => 'created', 'label' => 'Created', 'color' => '#2a78d6', 'off' => false],
        ['key' => 'commented', 'label' => 'Commented', 'color' => '#eb6834', 'off' => false],
        ['key' => 'merged', 'label' => 'Merged', 'color' => '#008300', 'off' => false],
        ['key' => 'voted', 'label' => 'Voted', 'color' => '#e87ba4', 'off' => true],
    ];

    /**
     * Per day: created, commented, merged.
     */
    private const array DAYS = [
        [4, 9, 2], [6, 12, 3], [5, 10, 4], [0, 1, 0], [1, 2, 0], [7, 14, 5], [8, 17, 4],
        [6, 11, 6], [9, 15, 3], [5, 13, 5], [2, 3, 1], [0, 2, 0], [8, 16, 7], [10, 19, 6],
        [7, 12, 4], [6, 14, 5], [9, 18, 8], [3, 4, 1], [1, 2, 0], [11, 21, 6], [9, 17, 7],
        [8, 15, 5], [7, 16, 6], [10, 20, 9], [2, 5, 1], [0, 1, 0], [9, 18, 6], [12, 23, 8],
        [8, 14, 5], [4, 6, 1],
    ];

    public static function getKey(): string
    {
        return 'columnchart';
    }

    public function getData(): array
    {
        $single = [];
        $stacked = [];
        foreach (self::DAYS as $index => $counts) {
            $single[] = [$index, [array_sum($counts)]];
            $stacked[] = [$index, $counts];
        }

        $median = $this->chart($single, [self::SERIES[0]], true);
        $stackedChart = $this->chart($stacked, array_slice(self::SERIES, 0, 3), true);

        return [
            'single' => $this->chart($single, [self::SERIES[0]], false),
            'stacked' => ['series' => self::SERIES] + $stackedChart,
            'median' => $median,
            'pairs' => $this->pairs(
                [352, 389, 411, 398, 372, 405, 361, 347, 418, 436, 402, 121],
                [331, 352, 377, 365, 340, 371, 329, 318, 380, 391, 369, 367],
            ),
        ];
    }

    /**
     * The months of a year beside those of the year before, the heights in
     * percent of the highest value of both.
     *
     * @param list<int> $values
     * @param list<int> $previous
     *
     * @return array{maximum: int, months: list<array<string, mixed>>}
     */
    private function pairs(array $values, array $previous): array
    {
        $names = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $maximum = (int)(ceil(max(max($values), max($previous)) / 50) * 50);
        $months = [];
        foreach ($names as $index => $name) {
            $months[] = [
                'month' => $name,
                'height' => round($values[$index] / $maximum * 100, 1),
                'previousHeight' => round($previous[$index] / $maximum * 100, 1),
                'title' => $name . ': ' . $values[$index] . ' in 2026, ' . $previous[$index] . ' in 2025',
            ];
        }

        return ['maximum' => $maximum, 'months' => $months];
    }

    /**
     * Computes the heights of the columns as shares of the highest one.
     *
     * @param list<array{0: int, 1: list<int>}> $days
     * @param list<array{key: string, label: string, color: string, off: bool}> $series
     *
     * @return array<string, mixed>
     */
    private function chart(array $days, array $series, bool $withMedian): array
    {
        $totals = array_map(static fn (array $day): int => array_sum($day[1]), $days);
        $top = max(1, ...$totals);
        $bars = [];
        foreach ($days as $position => [$index, $counts]) {
            $day = $index + 1;
            $parts = [];
            foreach ($series as $seriesIndex => $one) {
                if (($counts[$seriesIndex] ?? 0) > 0) {
                    $parts[] = ['count' => $counts[$seriesIndex], 'color' => $one['color'], 'label' => $one['label']];
                }
            }
            $bars[] = [
                'title' => sprintf('%d June: %d', $day, $totals[$position]) . (count($series) > 1
                    ? ' (' . implode(', ', array_map(static fn (array $part): string => $part['label'] . ' ' . $part['count'], $parts)) . ')'
                    : ''),
                'height' => round($totals[$position] / $top * 100, 1),
                'tick' => 0 === $index % 5 ? $day . ' Jun' : null,
                'parts' => array_reverse($parts),
                'soFar' => $withMedian && $position === count($days) - 1,
            ];
        }
        // The column of the day that is not over yet counts too little: the median leaves it out
        $sorted = array_slice($totals, 0, -1);
        sort($sorted);
        $middle = intdiv(count($sorted), 2);
        $median = 1 === count($sorted) % 2 ? $sorted[$middle] : ($sorted[$middle - 1] + $sorted[$middle]) / 2;

        return [
            'top' => $top,
            'bars' => $bars,
            'median' => $median,
            'value' => $median,
            'share' => round(min(1, $median / $top), 4),
            'medianShare' => round(min(1, $median / $top), 4),
        ];
    }
}
