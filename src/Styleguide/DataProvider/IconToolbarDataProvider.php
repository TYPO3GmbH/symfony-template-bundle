<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class IconToolbarDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'icontoolbar';
    }

    public function getData(): array
    {
        return [
            'tools' => [
                ['icon' => 'actions-fullscreen', 'title' => 'Full screen', 'danger' => false, 'manage' => false],
                ['icon' => 'actions-open', 'title' => 'Edit the board', 'danger' => false, 'manage' => true],
                ['icon' => 'actions-delete', 'title' => 'Delete the board', 'danger' => true, 'manage' => true],
            ],
            'category' => [
                'name' => 'Core Team',
                'icon' => 'actions-folder',
                'tools' => [
                    ['icon' => 'actions-arrow-up', 'title' => 'Move the category up', 'danger' => false],
                    ['icon' => 'actions-arrow-down', 'title' => 'Move the category down', 'danger' => false],
                    ['icon' => 'actions-open', 'title' => 'Edit the category', 'danger' => false],
                    ['icon' => 'actions-delete', 'title' => 'Delete the category', 'danger' => true],
                ],
            ],
        ];
    }
}
