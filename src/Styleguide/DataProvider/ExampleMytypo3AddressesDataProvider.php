<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMytypo3AddressesDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mytypo3-addresses';
    }

    public function getData(): array
    {
        return [
            'addresses' => [
                ['title' => 'Office Hamburg', 'lines' => ['Example Agency GmbH', 'Jane Doe', 'Beispielweg 12', '20095 Hamburg', 'Germany'], 'types' => ['Invoice', 'Postal']],
                ['title' => 'Home office', 'lines' => ['Jane Doe', 'Musterstrasse 3', '10115 Berlin', 'Germany'], 'types' => ['Delivery']],
                ['title' => 'Warehouse', 'lines' => ['Example Agency GmbH', 'Lagerhalle 2', 'Hafenstrasse 41', '28217 Bremen', 'Germany'], 'types' => ['Delivery', 'Location']],
            ],
        ];
    }
}
