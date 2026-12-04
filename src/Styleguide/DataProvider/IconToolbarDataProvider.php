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
            'labelled' => ['icon' => 'actions-bookmark-add', 'label' => 'Pin', 'title' => 'Pin an issue or a review to this board'],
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
            'editor' => [
                'label' => 'Insert ReST into the current section',
                'groups' => [
                    [
                        'label' => 'Text',
                        'tools' => [
                            ['label' => 'B', 'style' => 'strong', 'title' => 'Bold (Ctrl+B)', 'code' => false],
                            ['label' => 'I', 'style' => 'em', 'title' => 'Italic (Ctrl+I)', 'code' => false],
                            ['label' => '``', 'style' => null, 'title' => 'Inline code', 'code' => true],
                        ],
                    ],
                    [
                        'label' => 'Role',
                        'tools' => [
                            ['label' => ':role:', 'style' => null, 'title' => 'Inline code with a role, the selection becomes its content', 'code' => true],
                        ],
                        'select' => ['label' => 'Role of the inline code', 'options' => ['php', 'file', 'typoscript', 'yaml', 'js', 'html', 'guilabel', 'ref']],
                    ],
                    [
                        'label' => 'Link and list',
                        'tools' => [
                            ['label' => 'Link', 'style' => null, 'title' => 'Link, the selection becomes its text', 'code' => false],
                            ['label' => 'List', 'style' => null, 'title' => 'Bullet list, every selected line becomes an item', 'code' => false],
                        ],
                    ],
                    [
                        'label' => 'Code block',
                        'tools' => [
                            ['label' => 'Code block', 'style' => null, 'title' => 'Code block, the selection becomes its content', 'code' => false],
                        ],
                        'select' => ['label' => 'Language of the code block', 'options' => ['php', 'typoscript', 'yaml', 'html', 'javascript', 'shell', 'xml', 'sql', 'none']],
                    ],
                ],
            ],
        ];
    }
}
