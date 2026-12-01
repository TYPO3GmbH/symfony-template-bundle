<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class NavigationDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'navigation';
    }

    public function getData(): array
    {
        return [
            'fillerCounts' => [0, 4, 8, 12, 30],
        ];
    }
}
