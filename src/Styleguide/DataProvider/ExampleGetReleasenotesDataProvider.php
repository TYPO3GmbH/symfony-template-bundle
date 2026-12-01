<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetReleasenotesDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/get-releasenotes';
    }

    public function getData(): array
    {
        return [
            'current' => [
                'release' => '13.4.22',
                'text' => 'TYPO3 13.4.22 is a maintenance release of the TYPO3 13 LTS line. It contains bug fixes and small improvements. All users of TYPO3 13 LTS are advised to update.',
            ],
            'versions' => ['14.0.1', '14.0.0', '13.4.22', '13.4.21', '13.4.20', '12.4.38'],
            'news' => 'This release fixes problems in the page tree, the form framework and the file abstraction layer. It also brings updated translations and improved compatibility with PHP 8.4.',
            'upgrading' => 'Update with "composer update" and run the upgrade wizards and the database analyzer afterwards. Clear all caches. No manual steps are needed when you come from TYPO3 13.4.21.',
            'changes' => [
                ['type' => 'feature', 'subject' => 'Add a filter to the redirects module', 'hash' => '3f9a1c2'],
                ['type' => 'bugfix', 'subject' => 'Fix an exception in the page tree with deleted pages', 'hash' => 'b71d04e'],
                ['type' => 'bugfix', 'subject' => 'Respect language fallbacks in the site settings', 'hash' => '9c0e5a8'],
                ['type' => 'task', 'subject' => 'Update the Italian translations', 'hash' => '5d2f7b1'],
                ['type' => 'bugfix', 'subject' => 'Do not lose the selection when sorting in the file list', 'hash' => 'e4a86c3'],
                ['type' => 'feature', 'subject' => 'Allow custom icons for backend layouts', 'hash' => '12bc9fd'],
                ['type' => 'task', 'subject' => 'Raise the minimum version of symfony/yaml', 'hash' => 'a05d3e6'],
                ['type' => 'bugfix', 'subject' => 'Escape the label of select items in the form editor', 'hash' => '78e1d40'],
                ['type' => 'task', 'subject' => 'Streamline the documentation of the scheduler', 'hash' => 'c3b9027'],
                ['type' => 'bugfix', 'subject' => 'Fix the preview of images with an alpha channel', 'hash' => '6fa42d9'],
            ],
        ];
    }
}
