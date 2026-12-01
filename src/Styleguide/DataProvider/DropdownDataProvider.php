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
            'groups' => [
                ['label' => 'Sort by', 'items' => ['Last update', 'Created', 'Priority']],
                ['label' => 'Show', 'items' => ['All issues', 'Only mine', 'Only unassigned']],
                ['label' => 'Version', 'items' => ['14.0', '13.4', '12.4']],
            ],
        ];
    }
}
