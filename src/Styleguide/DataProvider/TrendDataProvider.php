<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TrendDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'trend';
    }

    public function getData(): array
    {
        $tiles = [
            ['label' => 'Issues opened', 'value' => '214', 'tone' => 'neutral', 'delta' => '4%', 'icon' => 'actions-arrow-up', 'values' => [6, 9, 7, 11, 8, 12, 10, 9, 14, 11, 13, 12], 'color' => 'var(--chart-2)', 'open' => false],
            ['label' => 'Issues closed', 'value' => '187', 'tone' => 'better', 'delta' => '12%', 'icon' => 'actions-arrow-up', 'values' => [4, 5, 7, 6, 9, 8, 11, 10, 12, 13, 12, 15], 'color' => '#137333', 'open' => false],
            ['label' => 'Open reviews', 'value' => '73', 'tone' => 'worse', 'delta' => '9%', 'icon' => 'actions-arrow-up', 'values' => [31, 34, 33, 38, 40, 39, 44, 47, 46, 52, 55, 61], 'color' => '#c5221f', 'open' => false],
            ['label' => 'Merged this month', 'value' => '41', 'tone' => 'better', 'delta' => '5%', 'icon' => 'actions-arrow-up', 'values' => [3, 2, 4, 5, 3, 6, 5, 7, 6, 8, 7, 2], 'color' => 'var(--chart-1)', 'open' => true],
        ];

        return [
            'sparklines' => [
                self::sparkline([8, 12, 9, 15, 11, 18, 14, 20, 17, 22], 'var(--chart-1)'),
                self::sparkline([20, 18, 19, 14, 15, 11, 12, 8, 9, 5], '#137333'),
                self::sparkline([4, 6, 3, 7, 5, 9, 6, 10, 8, 3], 'var(--chart-2)', true),
            ],
            'tiles' => array_map(
                fn (array $tile): array => [
                    'label' => $tile['label'],
                    'value' => $tile['value'],
                    'tone' => $tile['tone'],
                    'delta' => $tile['delta'],
                    'icon' => $tile['icon'],
                    'sparkline' => self::sparkline($tile['values'], $tile['color'], $tile['open']),
                ],
                $tiles,
            ),
        ];
    }

    /**
     * Turns values into the points of a 100 x 30 box: the line, the area below
     * it and, for a window that ends now, the dashed last bit. The stat
     * tile demos use it as well.
     *
     * @param list<int> $values
     *
     * @return array{color: string, line: string, area: string, soFar: ?string}
     */
    public static function sparkline(array $values, string $color, bool $soFar = false): array
    {
        $max = max(1, ...$values);
        $min = min(0, ...$values);
        $step = 100 / (count($values) - 1);
        $points = [];
        foreach ($values as $index => $value) {
            $y = 28 - (($value - $min) / ($max - $min ?: 1)) * 26;
            $points[] = sprintf('%.2f,%.2f', $index * $step, $y);
        }
        $lastBit = null;
        if ($soFar) {
            $lastBit = implode(' ', array_slice($points, -2));
            $points = array_slice($points, 0, -1);
        }
        $line = implode(' ', $points);
        $area = sprintf('%s,30 %s %s,30', explode(',', $points[0])[0], $line, explode(',', $points[count($points) - 1])[0]);

        return ['color' => $color, 'line' => $line, 'area' => $area, 'soFar' => $lastBit];
    }
}
