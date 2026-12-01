<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class OptionswitchDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'optionswitch';
    }

    public function getData(): array
    {
        return [
            'terms' => [
                ['value' => 1, 'title' => '1 Year', 'subline' => '', 'multiplier' => null],
                ['value' => 2, 'title' => '2 Years', 'subline' => 'save 10%', 'multiplier' => '0.9'],
                ['value' => 3, 'title' => '3 Years', 'subline' => 'save 15%', 'multiplier' => '0.85'],
            ],
        ];
    }
}
