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
 * The open issues per category and tracker, with sums computed here.
 */
final class ExampleBycategoryDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/bycategory';
    }

    public function getData(): array
    {
        $trackers = [
            ['label' => 'Bugs', 'dot' => 'bug'],
            ['label' => 'Features', 'dot' => 'feature'],
            ['label' => 'Tasks', 'dot' => 'task'],
            ['label' => 'Stories', 'dot' => 'story'],
            ['label' => 'Epics', 'dot' => 'epic'],
        ];

        // Bug, Feature, Task, Story, Epic, Other
        $source = [
            'Backend User Interface' => [214, 38, 41, 4, 1, 6],
            'Frontend' => [97, 22, 19, 2, 0, 3],
            'DataHandler' => [88, 9, 17, 1, 0, 2],
            'Indexed Search' => [61, 7, 12, 0, 0, 4],
            'Extension Manager' => [43, 5, 9, 1, 0, 1],
            'Fluid' => [39, 11, 14, 0, 1, 2],
            'Install Tool' => [36, 3, 8, 0, 0, 5],
            'File Abstraction Layer' => [34, 6, 7, 2, 0, 0],
            'Form Framework' => [29, 8, 6, 0, 0, 1],
            'Workspaces' => [17, 2, 3, 0, 0, 0],
            'Documentation' => [0, 0, 5, 0, 0, 9],
        ];
        $withoutCategory = [172, 24, 31, 3, 0, 12];

        $rows = [];
        $sums = array_fill(0, 6, 0);
        foreach ($source as $name => $counts) {
            $rows[] = $this->row($name, $counts);
        }
        foreach ([...array_values($source), $withoutCategory] as $counts) {
            foreach ($counts as $index => $count) {
                $sums[$index] += $count;
            }
        }

        return [
            'trackers' => $trackers,
            'rows' => $rows,
            'withoutCategory' => $this->row('Without category', $withoutCategory),
            'sums' => [
                'counts' => array_slice($sums, 0, 5),
                'other' => $sums[5],
                'total' => array_sum($sums),
            ],
            'categoryCount' => count($rows),
        ];
    }

    /**
     * @param list<int> $counts
     *
     * @return array<string, mixed>
     */
    private function row(string $name, array $counts): array
    {
        return [
            'name' => $name,
            'counts' => array_slice($counts, 0, 5),
            'other' => $counts[5],
            'total' => array_sum($counts),
        ];
    }
}
