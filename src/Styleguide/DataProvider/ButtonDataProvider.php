<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;
use T3G\Bundle\TemplateBundle\ThemeConstants;

final class ButtonDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'button';
    }

    public function getData(): array
    {
        return [
            'colors' => ThemeConstants::getThemeColors(),
            'backgroundColors' => array_values(array_diff(ThemeConstants::getBackgroundColors(), ['orange'])),
            'backgroundOutlineColors' => ['blue', 'red', 'green', 'violet'],
            'busy' => [
                'action' => 'Run now',
                'pending' => 'Stopping within seconds: paused by mmuster',
                'swap' => 'Refresh',
            ],
            'follow' => [
                'name' => 'Jane Doe',
                'meta' => 'jdoe · 312 events in this time window',
            ],
        ];
    }
}
