<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class NavigationDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'navigation';
    }

    public function getData(): array
    {
        return [
            'fillerCounts' => [0, 4, 8, 12, 30],
            'groups' => [
                ['label' => 'Overview', 'items' => [
                    ['label' => 'Ready for review', 'icon' => 'actions-code-pull-request', 'active' => true],
                    ['label' => 'Work in progress', 'icon' => 'actions-code-pull-request-draft'],
                ]],
                ['label' => 'Needs action', 'items' => [
                    ['label' => 'Needs review', 'icon' => 'actions-comment'],
                    ['label' => 'Needs verification', 'icon' => 'actions-check-circle'],
                    ['label' => 'Needs rebase', 'icon' => 'actions-refresh'],
                    ['label' => 'Ready to merge', 'icon' => 'actions-code-merge'],
                ]],
            ],
            'buttons' => [
                'link' => 'Documentation',
                'items' => [
                    ['label' => 'Login', 'icon' => 'actions-unlock', 'class' => 'btn-lighter'],
                    ['label' => 'Register', 'icon' => 'actions-user', 'class' => 'btn-primary'],
                ],
            ],
            'sidebar' => [
                'items' => [
                    ['label' => 'Manage profile', 'icon' => 'actions-id-badge'],
                    ['label' => 'Profile', 'icon' => 'actions-document-edit', 'active' => true],
                    ['label' => 'Emails', 'icon' => 'actions-envelope'],
                    ['label' => 'Privacy', 'icon' => 'actions-lock'],
                ],
            ],
            'notification' => [
                'account' => 'Petra Example',
                'text' => '2 unread system messages',
                'items' => [
                    ['label' => 'Manage profile', 'icon' => 'actions-cog'],
                    ['label' => 'System Messages', 'icon' => 'actions-newspaper', 'notification' => true],
                ],
            ],
            'tag' => [
                'items' => [
                    ['label' => 'Petra Example', 'tag' => null, 'active' => false],
                    ['label' => 'Example Agency', 'tag' => 'Partner', 'active' => true],
                    ['label' => 'Max-Planck-Institut für Innovation und Wettbewerb', 'tag' => 'Partner', 'active' => false],
                    ['label' => 'Stadt Musterhausen', 'tag' => null, 'active' => false],
                ],
            ],
            'more' => [
                'items' => [
                    ['label' => 'Petra Example', 'tag' => null, 'active' => true, 'collapsed' => false],
                    ['label' => 'Example Agency', 'tag' => 'Partner', 'active' => false, 'collapsed' => false],
                    ['label' => 'Stadt Musterhausen', 'tag' => null, 'active' => false, 'collapsed' => false],
                    ['label' => 'Max-Planck-Institut für Innovation und Wettbewerb', 'tag' => 'Partner', 'active' => false, 'collapsed' => true],
                    ['label' => 'Verein', 'tag' => null, 'active' => false, 'collapsed' => true],
                ],
            ],
            'search' => [
                'label' => 'Search reviews and issues',
                'help' => 'Words find the open ones, a number the issue and the change with it.',
            ],
        ];
    }
}
