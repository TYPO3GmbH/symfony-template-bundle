<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ChangeListDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'changelist';
    }

    public function getData(): array
    {
        return [
            'changes' => [
                ['type' => 'feature', 'label' => 'Feature', 'subject' => 'Allow site sets to declare the content area of a page', 'hash' => 'a1b2c3d'],
                ['type' => 'bugfix', 'label' => 'Bugfix', 'subject' => 'Keep the sorting of file lists after an upload', 'hash' => 'e4f5a6b'],
                ['type' => 'bugfix', 'label' => 'Bugfix', 'subject' => 'Escape the title of a content element in the page module preview', 'hash' => '7c8d9e0'],
                ['type' => 'task', 'label' => 'Task', 'subject' => 'Raise the minimum version of doctrine/dbal', 'hash' => 'f1a2b3c'],
                ['type' => 'task', 'label' => 'Release', 'subject' => 'Release of TYPO3 13.4.22', 'hash' => 'd4e5f6a'],
            ],
        ];
    }
}
