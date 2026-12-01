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
        ['key' => 'created', 'label' => 'Created', 'color' => 'var(--chart-1)', 'off' => false],
        ['key' => 'commented', 'label' => 'Commented', 'color' => 'var(--chart-2)', 'off' => false],
        ['key' => 'merged', 'label' => 'Merged', 'color' => 'var(--chart-6)', 'off' => false],
        ['key' => 'voted', 'label' => 'Voted', 'color' => 'var(--chart-5)', 'off' => true],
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
            'line' => $this->stock(
                [624, 618, 611, 612, 597, 590, 588, 579, 581, 570, 566, 561, 559, 552],
                [241, 238, 236, 239, 233, 230, 231, 226, 228, 224, 221, 222, 219, 217],
            ),
            'lines' => $this->years([
                2026 => [180, 410, 655, 902, 1120, 1371, 1590, 1803, 2088, 2361, 2640, null],
                2025 => [165, 372, 590, 818, 1045, 1260, 1441, 1652, 1902, 2154, 2401, 2611],
                2024 => [201, 398, 571, 790, 970, 1218, 1460, 1702, 1915, 2190, 2388, 2574],
            ]),
            'net' => $this->net(
                [21, 17, 9, 3, 2, 19, 23, 18, 15, 11, 4, 1, 20, 8],
                [18, 22, 14, 2, 1, 25, 19, 24, 21, 9, 3, 2, 27, 5],
            ),
        ];
    }

    /**
     * A stock over 14 days and a part of it: the points from the lowest to
     * the highest value of both, in the middle of each day.
     *
     * @param list<int> $values
     * @param list<int> $part
     *
     * @return array<string, mixed>
     */
    private function stock(array $values, array $part): array
    {
        $lowest = min([...$values, ...$part]);
        $highest = max([...$values, ...$part]);
        $line = $this->points($values, $lowest, $highest);
        $days = [];
        foreach ($values as $index => $value) {
            $days[] = [
                'title' => sprintf('%d June: %d open, %d of them work in progress', $index + 1, $value, $part[$index]),
                'tick' => 0 === $index % 3 ? ($index + 1) . ' Jun' : null,
            ];
        }

        return [
            'value' => $values[count($values) - 1],
            'difference' => $values[count($values) - 1] - $values[0],
            'part' => $part[count($part) - 1],
            'axis' => [$highest, $lowest],
            'line' => implode(' ', $line),
            'area' => sprintf('%s,100 %s %s,100', explode(',', $line[0])[0], implode(' ', $line), explode(',', $line[count($line) - 1])[0]),
            'partLine' => implode(' ', $this->points($part, $lowest, $highest)),
            'days' => $days,
        ];
    }

    /**
     * The sums of three years month by month from zero, a line each; the
     * current year ends with the last month that has a sum.
     *
     * @param array<int, list<?int>> $years
     *
     * @return array<string, mixed>
     */
    private function years(array $years): array
    {
        $names = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $colors = ['var(--chart-seq-1)', 'var(--chart-seq-2)', 'var(--chart-seq-3)'];
        $highest = max(1, ...array_filter(array_merge(...array_values($years)), static fn (?int $value): bool => null !== $value));
        $lines = [];
        foreach (array_keys($years) as $index => $year) {
            $lines[] = ['year' => $year, 'color' => $colors[$index], 'points' => implode(' ', $this->points($years[$year], 0, $highest))];
        }
        $months = [];
        foreach ($names as $index => $name) {
            $sums = [];
            foreach ($years as $year => $values) {
                if (null !== $values[$index]) {
                    $sums[] = $year . ': ' . $values[$index];
                }
            }
            $months[] = ['title' => 'By the end of ' . $name . "\n" . implode("\n", $sums), 'tick' => 0 === $index % 2 ? $name : null];
        }

        return ['axis' => [$highest, 0], 'legend' => $lines, 'lines' => array_reverse($lines), 'months' => $months];
    }

    /**
     * What came in and went out per day, and the net change: up as a share
     * of the largest rise, down as a share of the largest fall.
     *
     * @param list<int> $ins
     * @param list<int> $outs
     *
     * @return array<string, mixed>
     */
    private function net(array $ins, array $outs): array
    {
        $nets = array_map(static fn (int $in, int $out): int => $in - $out, $ins, $outs);
        $up = max(0, ...$nets);
        $down = max(0, ...array_map(static fn (int $value): int => -$value, $nets));
        $net = array_sum($ins) - array_sum($outs);
        $bars = [];
        foreach ($nets as $index => $value) {
            $bars[] = [
                'up' => $value > 0 ? round($value / $up * 100, 1) : null,
                'down' => $value < 0 ? round(-$value / $down * 100, 1) : null,
                'soFar' => $index === count($nets) - 1,
                'title' => sprintf("%d June\nIn %d\nOut %d\nNet %+d", $index + 1, $ins[$index], $outs[$index], $value),
                'tick' => 0 === $index % 3 ? ($index + 1) . ' Jun' : null,
            ];
        }

        return [
            'in' => array_sum($ins),
            'out' => array_sum($outs),
            'net' => $net,
            'tone' => $net < 0 ? 'better' : ($net > 0 ? 'worse' : 'neutral'),
            'up' => $up,
            'down' => $down,
            'bars' => $bars,
        ];
    }

    /**
     * The points of a line in a box of 100 x 100: x in the middle of its
     * column, y from the lowest (bottom) to the highest value (top).
     *
     * @param list<?int> $values
     *
     * @return list<string>
     */
    private function points(array $values, int $lowest, int $highest): array
    {
        $range = ($highest - $lowest) ?: 1;
        $points = [];
        foreach ($values as $index => $value) {
            if (null !== $value) {
                $points[] = sprintf('%.2f,%.2f', ($index + .5) / count($values) * 100, 100 - ($value - $lowest) / $range * 100);
            }
        }

        return $points;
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
