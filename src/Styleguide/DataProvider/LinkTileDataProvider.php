<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class LinkTileDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'linktile';
    }

    public function getData(): array
    {
        return [
            'tiles' => [
                ['icon' => 'actions-search', 'title' => 'Search', 'text' => 'Find issues and reviews by words or numbers.', 'url' => '#'],
                ['icon' => 'actions-chart-bar', 'title' => 'Statistics', 'text' => 'How many issues were opened and closed.', 'url' => '#'],
                ['icon' => 'actions-users', 'title' => 'Contributors', 'text' => 'Who merged changes for 13.4 this month.', 'url' => '#'],
                ['icon' => 'actions-cog', 'title' => 'Settings', 'text' => 'Only for administrators, no link yet.', 'url' => null],
            ],
        ];
    }
}
