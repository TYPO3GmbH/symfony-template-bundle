<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ViewtabsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'viewtabs';
    }

    public function getData(): array
    {
        return [
            'tabs' => [
                ['accent' => 'blue', 'icon' => 'actions-code-pull-request', 'long' => 'Reviews', 'short' => 'Rev.', 'count' => 24],
                ['accent' => 'orange', 'icon' => 'actions-list', 'long' => 'Issues', 'short' => 'Iss.', 'count' => 131],
                ['accent' => 'purple', 'icon' => 'actions-users', 'long' => 'People', 'short' => 'People', 'count' => null],
                ['accent' => 'teal', 'icon' => 'actions-document', 'long' => 'Documentation', 'short' => 'Docs', 'count' => 8],
                ['accent' => 'red', 'icon' => 'actions-chart-bar', 'long' => 'Statistics', 'short' => 'Stats', 'count' => null],
            ],
        ];
    }
}
