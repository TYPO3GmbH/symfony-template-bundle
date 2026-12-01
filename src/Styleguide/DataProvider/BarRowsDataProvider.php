<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class BarRowsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'barrows';
    }

    public function getData(): array
    {
        $people = [
            ['name' => 'Lukas Berger', 'count' => 184],
            ['name' => 'Mira Svensson', 'count' => 141],
            ['name' => 'Jane Doe', 'count' => 96],
            ['name' => 'Tomas Novak', 'count' => 62],
            ['name' => 'Anna Keller', 'count' => 27],
        ];
        $categories = [
            ['name' => 'Backend', 'count' => 312, 'color' => 'var(--chart-1)'],
            ['name' => 'Frontend', 'count' => 205, 'color' => 'var(--chart-3)'],
            ['name' => 'Indexed Search', 'count' => 118, 'color' => 'var(--chart-4)'],
            ['name' => 'DataHandler', 'count' => 87, 'color' => 'var(--chart-2)'],
            ['name' => 'Install Tool', 'count' => 34, 'color' => 'var(--chart-8)'],
        ];
        $bands = [
            ['label' => 'Under 1 hour', 'count' => 38],
            ['label' => '1 to 4 hours', 'count' => 71],
            ['label' => '4 to 24 hours', 'count' => 54],
            ['label' => '1 to 3 days', 'count' => 29],
            ['label' => '3 to 7 days', 'count' => 12],
            ['label' => 'Over a week', 'count' => 0],
        ];
        $kinds = [
            ['key' => 'merged', 'label' => 'Merged', 'color' => 'var(--chart-6)'],
            ['key' => 'abandoned', 'label' => 'Abandoned', 'color' => '#9ca3af'],
            ['key' => 'conflict', 'label' => 'Conflict', 'color' => '#c5221f'],
        ];
        $segmented = [
            ['label' => 'Under 1 hour', 'counts' => [30, 5, 3]],
            ['label' => '1 to 4 hours', 'counts' => [52, 11, 8]],
            ['label' => '4 to 24 hours', 'counts' => [31, 14, 9]],
            ['label' => '1 to 3 days', 'counts' => [12, 10, 7]],
            ['label' => '3 to 7 days', 'counts' => [3, 6, 3]],
        ];
        $largest = max(array_map(array_sum(...), array_column($segmented, 'counts')));

        return [
            'people' => $this->shares($people),
            'categories' => $this->shares($categories),
            'bands' => $this->shares($bands),
            'kinds' => $kinds,
            'segmentedBands' => array_map(
                static function (array $band) use ($kinds, $largest): array {
                    $count = array_sum($band['counts']);
                    $parts = [];
                    foreach ($kinds as $index => $kind) {
                        $parts[] = ['label' => $kind['label'], 'count' => $band['counts'][$index], 'color' => $kind['color']];
                    }

                    return ['label' => $band['label'], 'count' => $count, 'share' => round($count / $largest * 100, 1), 'parts' => $parts];
                },
                $segmented,
            ),
        ];
    }

    /**
     * Adds the share of the largest count, in percent, for the length of a bar.
     *
     * @param list<array<string, mixed>> $rows
     *
     * @return list<array<string, mixed>>
     */
    private function shares(array $rows): array
    {
        $largest = max(1, ...array_column($rows, 'count'));

        return array_map(
            static fn (array $row): array => $row + ['share' => round($row['count'] / $largest * 100, 1)],
            $rows,
        );
    }
}
