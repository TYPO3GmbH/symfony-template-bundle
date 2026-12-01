<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class FormLayoutDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'formlayout';
    }

    public function getData(): array
    {
        return [
            'title' => 'Board',
            'hint' => 'An issue is on the board if it matches every filter you set. Within a filter, any value is enough.',
            'name' => 'Sprint 2026-48',
            'categories' => ['Core Team', 'Content Types', 'Documentation'],
            'trackers' => [
                ['value' => 'bug', 'label' => 'Bug', 'checked' => true],
                ['value' => 'feature', 'label' => 'Feature', 'checked' => true],
                ['value' => 'task', 'label' => 'Task', 'checked' => false],
                ['value' => 'epic', 'label' => 'Epic', 'checked' => false],
            ],
            'versions' => ['14.0', '13.4 LTS', '12.4 ELTS'],
            'sorts' => ['Last update', 'Priority', 'Number'],
            'preview' => [
                'total' => 42,
                'columns' => [
                    ['key' => 'blocked', 'label' => 'Blocked', 'count' => 2],
                    ['key' => 'open', 'label' => 'Open', 'count' => 18],
                    ['key' => 'wip', 'label' => 'In progress', 'count' => 9],
                    ['key' => 'review', 'label' => 'In review', 'count' => 0],
                    ['key' => 'done', 'label' => 'Done', 'count' => 13],
                ],
                'issues' => [
                    ['id' => 105824, 'subject' => 'Allow to configure the default sorting of the record list', 'meta' => 'Feature · Under Review · In review'],
                    ['id' => 105811, 'subject' => 'Page tree loses its state after a drag and drop', 'meta' => 'Bug · New · Open'],
                    ['id' => 105790, 'subject' => 'Migrate the FormEngine to web components', 'meta' => 'Task · Accepted · In progress'],
                ],
                'more' => 39,
            ],
            'access' => [
                ['value' => '0', 'restricted' => false, 'icon' => 'actions-users', 'title' => 'Everybody', 'text' => 'Anyone who opens the application, also without a login.'],
                ['value' => '1', 'restricted' => true, 'icon' => 'actions-lock', 'title' => 'Restricted', 'text' => 'Only the people you pick, the managers and the admins.'],
            ],
            'members' => ['Benni Mack', 'Lina Wolf'],
        ];
    }
}
