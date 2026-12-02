<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class DropdownDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'dropdown';
    }

    public function getData(): array
    {
        return [
            'items' => ['Action', 'Another action', 'Something else here'],
            'long' => [
                'header' => 'Organizations you can purchase for in this account',
                'name' => 'Max-Planck-Institut für Innovation und Wettbewerb & Max-Planck-Institut für Steuerrecht und Öffentliche Finanzen',
                'short' => 'Example Agency',
            ],
            'versions' => ['14.0', '13.4', '13.3', '13.2', '13.1', '13.0', '12.4', '12.3', '12.2', '12.1', '12.0', '11.5', '10.4', '9.5'],
            'groups' => [
                ['label' => 'Sort by', 'items' => ['Last update', 'Created', 'Priority']],
                ['label' => 'Show', 'items' => ['All issues', 'Only mine', 'Only unassigned']],
                ['label' => 'Version', 'items' => ['14.0', '13.4', '12.4']],
            ],
        ];
    }
}
