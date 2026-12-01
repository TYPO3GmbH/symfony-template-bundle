<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class AvatarDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'avatar';
    }

    public function getData(): array
    {
        return [
            'sizes' => [24, 32, 40, 48],
            'people' => [
                ['name' => 'Jane Doe', 'count' => 42],
                ['name' => 'Lukas Berger', 'count' => 17],
                ['name' => 'Mira Svensson', 'count' => 9],
            ],
            'stack' => ['Benni Mack', 'Lina Wolf', 'Oliver Hader', 'Sybille Peters', 'Stefan Bürk', 'Torben Hansen', 'Wouter Wolters'],
            'following' => ['count' => 7, 'events' => '1,284 events in this time window'],
        ];
    }
}
