<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ToggleDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'toggle';
    }

    public function getData(): array
    {
        return [
            'views' => [
                ['label' => 'Chart', 'active' => true],
                ['label' => 'Table', 'active' => false],
            ],
            'periods' => [
                ['label' => 'Week', 'active' => false],
                ['label' => 'Month', 'active' => true],
                ['label' => 'Year', 'active' => false],
            ],
            'versions' => [
                ['label' => '12.4', 'url' => '#', 'active' => false],
                ['label' => '13.4', 'url' => '#', 'active' => true],
                ['label' => '14.0', 'url' => '#', 'active' => false],
            ],
        ];
    }
}
