<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetSitepackageDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/get-sitepackage';
    }

    public function getData(): array
    {
        return [
            'basePackages' => [
                ['value' => 'bootstrap_package', 'label' => 'Bootstrap Package'],
                ['value' => 'fluid_styled_content', 'label' => 'Fluid Styled Content'],
                ['value' => 'site_package_tutorial', 'label' => 'Site Package Tutorial (Educational)'],
            ],
            'typo3Versions' => ['14.3', '13.4', '12.4'],
        ];
    }
}
