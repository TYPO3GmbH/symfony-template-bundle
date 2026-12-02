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

final class FrameDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'frame';
    }

    public function getData(): array
    {
        return [
            'colors' => ThemeConstants::getFrameColors(),
            'backgroundColors' => ['white', 'secondary', ...ThemeConstants::getBackgroundColors()],
            'gradientColors' => ['default', 'white', 'primary', 'secondary', 'blue', 'red', 'green-light'],
            'layouts' => ['default', 'embedded'],
            'sizes' => ['default', 'small'],
            'heights' => ['auto', 'small', 'medium', 'max'],
            'innerWidths' => ['default', 'full', 'large', 'medium', 'small'],
        ];
    }
}
