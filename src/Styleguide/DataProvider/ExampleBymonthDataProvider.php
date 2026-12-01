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
 * The open issues by the month they were created. The shades are computed
 * here: one of five steps, relative to the busiest month.
 */
final class ExampleBymonthDataProvider implements DemoDataProviderInterface
{
    private const SHADES = 5;

    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    private const STATUSES = ['New', 'Accepted', 'Under Review', 'Needs Feedback', 'On Hold'];

    public static function getKey(): string
    {
        return 'example/bymonth';
    }

    public function getData(): array
    {
        $rows = [];
        $maximum = 0;
        // Newest year first: the typical open issues per month, the older the year the fewer are left
        $bases = [2026 => 27, 2025 => 24, 2024 => 18, 2023 => 14, 2022 => 11, 2021 => 9, 2020 => 7, 2019 => 5];
        foreach ($bases as $year => $base) {
            $values = [];
            foreach (range(1, 12) as $month) {
                $noise = (($year * 7 + $month * 13) % 11) - 3;
                $value = $year === 2019 && $month < 5 ? 0 : max(0, $base + $noise - ($month % 5 === 0 ? 6 : 0));
                $values[$month] = $value;
                $maximum = max($maximum, $value);
            }
            $rows[$year] = $values;
        }

        $result = [];
        $total = 0;
        foreach ($rows as $year => $values) {
            $cells = [];
            foreach ($values as $month => $value) {
                $cells[] = [
                    'total' => $value,
                    'heat' => $value > 0 ? max(1, (int)ceil($value / $maximum * self::SHADES)) : 0,
                    'title' => self::MONTHS[$month - 1] . ' ' . $year . ': ' . $this->statuses($value),
                ];
            }
            $yearTotal = array_sum($values);
            $total += $yearTotal;
            $result[] = ['year' => $year, 'months' => $cells, 'total' => $yearTotal];
        }

        return [
            'monthNames' => self::MONTHS,
            'trackers' => [
                ['label' => 'Bugs', 'included' => true],
                ['label' => 'Features', 'included' => true],
                ['label' => 'Tasks', 'included' => true],
                ['label' => 'Stories', 'included' => false],
                ['label' => 'Epics', 'included' => false],
            ],
            'rows' => $result,
            'total' => $total,
            'shades' => range(1, self::SHADES),
        ];
    }

    /**
     * Splits a count into the states, as the title of a cell names them.
     */
    private function statuses(int $count): string
    {
        $parts = [];
        $left = $count;
        foreach (self::STATUSES as $index => $status) {
            $part = $index === count(self::STATUSES) - 1 ? $left : (int)round($left * 0.55);
            if ($part > 0) {
                $parts[] = $status . ' ' . $part;
            }
            $left -= $part;
        }

        return implode(', ', $parts);
    }
}
