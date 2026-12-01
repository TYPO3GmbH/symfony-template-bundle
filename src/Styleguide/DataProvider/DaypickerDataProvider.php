<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class DaypickerDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'daypicker';
    }

    public function getData(): array
    {
        return [
            'today' => date('Y-m-d'),
            'from' => '2026-11-10',
            'to' => '2026-11-18',
        ];
    }
}
