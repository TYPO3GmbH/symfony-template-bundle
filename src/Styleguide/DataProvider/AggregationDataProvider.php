<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class AggregationDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'aggregation';
    }

    public function getData(): array
    {
        return [
            'aggregations' => [
                [
                    'title' => 'Version',
                    'entries' => [
                        ['label' => '14.0', 'count' => 18],
                        ['label' => '13.4', 'count' => 142],
                        ['label' => '12.4', 'count' => 96],
                    ],
                ],
                [
                    'title' => 'Category',
                    'entries' => [
                        ['label' => 'Backend', 'count' => 64],
                        ['label' => 'Frontend', 'count' => 37],
                        ['label' => 'Indexed Search', 'count' => 9],
                        ['label' => 'DataHandler', 'count' => 21],
                    ],
                ],
                [
                    'title' => 'Tracker',
                    'entries' => [
                        ['label' => 'Bug', 'count' => 112],
                        ['label' => 'Feature', 'count' => 31],
                        ['label' => 'Task', 'count' => 54],
                    ],
                ],
            ],
        ];
    }
}
