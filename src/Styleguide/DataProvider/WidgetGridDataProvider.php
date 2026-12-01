<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class WidgetGridDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'widgetgrid';
    }

    public function getData(): array
    {
        return [
            'sizes' => [
                ['size' => 's', 'title' => 'Small', 'text' => '.is-s: one column.'],
                ['size' => 's', 'title' => 'Small', 'text' => '.is-s: one column.'],
                ['size' => 's', 'title' => 'Small', 'text' => '.is-s: one column.'],
                ['size' => 's', 'title' => 'Small', 'text' => '.is-s: one column.'],
                ['size' => 'm', 'title' => 'Medium', 'text' => '.is-m: two columns.'],
                ['size' => 'l', 'title' => 'Large', 'text' => '.is-l: three columns.'],
                ['size' => 'xl', 'title' => 'Extra large', 'text' => '.is-xl: four columns.'],
                ['size' => 'm', 'title' => 'Medium', 'text' => '.is-m: two columns.'],
                ['size' => 'full', 'title' => 'Full', 'text' => '.is-full: all columns, also without a size class.'],
            ],
            'tiles' => [
                ['label' => 'Open issues', 'value' => '1,284', 'note' => '32 new this week'],
                ['label' => 'Open reviews', 'value' => '216', 'note' => '18 ready to merge'],
                ['label' => 'Merged', 'value' => '71', 'note' => 'in the last 30 days'],
                ['label' => 'Contributors', 'value' => '48', 'note' => '6 for the first time'],
            ],
            'bars' => [35, 50, 42, 8, 62, 71, 55, 80, 66, 25, 90, 74, 58, 100, 47, 69, 52, 12, 85, 60],
            'categories' => [
                ['name' => 'Backend', 'count' => 312, 'share' => 100],
                ['name' => 'Frontend', 'count' => 205, 'share' => 66],
                ['name' => 'Indexed Search', 'count' => 118, 'share' => 38],
                ['name' => 'DataHandler', 'count' => 87, 'share' => 28],
            ],
        ];
    }
}
