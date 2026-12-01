<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class BreadcrumbDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'breadcrumb';
    }

    public function getData(): array
    {
        return [
            'trail' => [
                ['label' => 'Issues', 'url' => '#'],
                ['label' => '#105432'],
            ],
            'longTrail' => [
                ['label' => 'Tools'],
                ['label' => 'Reports', 'url' => '#'],
                ['label' => 'Issues by month'],
            ],
            'customHome' => ['label' => 'Dashboard', 'url' => '#'],
            'page' => [
                'title' => 'Issue #105432',
                'summary' => 'DataHandler loses the sorting of translated records.',
                'trail' => [
                    ['label' => 'Issues', 'url' => '#'],
                    ['label' => 'DataHandler', 'url' => '#'],
                    ['label' => '#105432'],
                ],
            ],
        ];
    }
}
