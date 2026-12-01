<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetSitepackageSuccessDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/get-sitepackage-success';
    }

    public function getData(): array
    {
        return [
            'config' => [
                'base package' => ['TYPO3 version' => '13.4', 'Base package' => 'bootstrap_package'],
                'extension' => [
                    'Title' => 'My Site Package',
                    'Description' => 'A site package for the relaunch of example.org',
                    'Extension key' => 'my_site_package',
                    'Repository' => 'https://github.com/example/my-site-package',
                ],
                'php' => [
                    'Vendor' => 'Example',
                    'Package' => 'MySitePackage',
                    'PSR-4' => 'Example\\MySitePackage',
                    'Composer' => 'example/my-site-package',
                ],
                'author' => [
                    'Name' => 'Jane Doe',
                    'Email' => 'jane.doe@example.org',
                    'Company' => 'Example Agency GmbH',
                    'Homepage' => 'https://example.org',
                ],
            ],
        ];
    }
}
