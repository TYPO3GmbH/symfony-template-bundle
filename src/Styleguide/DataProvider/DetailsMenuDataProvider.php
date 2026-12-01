<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class DetailsMenuDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'detailsmenu';
    }

    public function getData(): array
    {
        return [
            'sort' => [
                'label' => 'Recently updated',
                'active' => false,
                'options' => [
                    ['label' => 'Recently updated', 'hint' => 'Newest activity first', 'active' => true],
                    ['label' => 'Newest', 'hint' => 'By creation date', 'active' => false],
                    ['label' => 'Most commented', 'hint' => null, 'active' => false],
                    ['label' => 'Priority', 'hint' => null, 'active' => false],
                ],
            ],
            'filter' => [
                'label' => '3 kinds',
                'active' => true,
                'kinds' => [
                    ['label' => 'Created', 'count' => 214, 'active' => true],
                    ['label' => 'Commented', 'count' => 1032, 'active' => true],
                    ['label' => 'Changed', 'count' => 587, 'active' => false],
                    ['label' => 'Uploaded patch set', 'count' => 342, 'active' => true],
                    ['label' => 'Voted', 'count' => 96, 'active' => false],
                    ['label' => 'Merged', 'count' => 71, 'active' => false],
                ],
            ],
            'window' => [
                'label' => 'Last 30 days',
                'options' => [
                    ['label' => 'Last 24 hours', 'icon' => 'actions-clock', 'active' => false],
                    ['label' => 'Last 7 days', 'icon' => 'actions-calendar', 'active' => false],
                    ['label' => 'Last 30 days', 'icon' => 'actions-calendar', 'active' => true],
                    ['label' => 'Last 12 months', 'icon' => 'actions-calendar', 'active' => false],
                ],
            ],
            'people' => [
                'picked' => 'Lina Wolf',
                'following' => 4,
                'followed' => [
                    ['name' => 'Benni Mack', 'active' => false],
                    ['name' => 'Lina Wolf', 'active' => true],
                    ['name' => 'Oliver Hader', 'active' => false],
                    ['name' => 'Sybille Peters', 'active' => false],
                ],
            ],
            'year' => [
                'label' => '2024',
                'years' => [2026, 2025, 2024, 2023, 2022, 2021, 2020, 2019, 2018, 2017, 2016, 2015, 2014, 2013],
            ],
            'days' => [
                'label' => 'Nov 10 – Nov 18',
                'from' => '2026-11-10',
                'to' => '2026-11-18',
                'max' => '2026-12-01',
            ],
        ];
    }
}
