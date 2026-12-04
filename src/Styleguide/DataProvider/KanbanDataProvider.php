<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class KanbanDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'kanban';
    }

    public function getData(): array
    {
        return [
            'columns' => [
                [
                    'title' => 'New',
                    'cards' => [
                        ['id' => 105432, 'category' => 'Backend', 'title' => 'Record list shows no pagination for translated records', 'tracker' => 'Bug', 'version' => '13.4', 'assignee' => 'Jane Doe'],
                        ['id' => 105471, 'category' => 'Frontend', 'title' => 'Add a content block for accessible image galleries with captions and a lightbox', 'tracker' => 'Feature', 'version' => '14.0', 'assignee' => 'Lukas Berger'],
                    ],
                ],
                [
                    'title' => 'In Progress',
                    'cards' => [
                        ['id' => 105298, 'category' => 'DataHandler', 'title' => 'Copying a page with workspaces keeps the wrong language overlay', 'tracker' => 'Bug', 'version' => '12.4', 'assignee' => 'Mira Svensson'],
                        ['id' => 105366, 'category' => 'Indexed Search', 'title' => 'Migrate the search form to Fluid components', 'tracker' => 'Task', 'version' => '14.0', 'assignee' => 'Tomas Novak'],
                        ['id' => 105390, 'category' => 'Backend', 'title' => 'Show the version in the toolbar', 'tracker' => 'Story', 'version' => null, 'assignee' => 'Jane Doe'],
                    ],
                ],
                [
                    'title' => 'Under Review',
                    'cards' => [
                        ['id' => 105201, 'category' => 'Frontend', 'title' => 'Fix the sitemap priority for hidden pages', 'tracker' => 'Bug', 'version' => '13.4', 'assignee' => 'Anna Keller'],
                    ],
                ],
                [
                    'title' => 'Needs Feedback',
                    'cards' => [],
                ],
                [
                    'title' => 'Resolved',
                    'cards' => [
                        ['id' => 105120, 'category' => 'Backend', 'title' => 'Drop the deprecated TCA option in the file abstraction layer', 'tracker' => 'Task', 'version' => '14.0', 'assignee' => 'Lukas Berger'],
                        ['id' => 105088, 'category' => 'Install Tool', 'title' => 'Environment check misses the new PHP limit', 'tracker' => 'Bug', 'version' => '13.4', 'assignee' => 'Mira Svensson'],
                    ],
                ],
            ],
            'states' => [
                ['title' => 'Blocked', 'tone' => 'danger', 'count' => 3],
                ['title' => 'Open', 'tone' => 'info', 'count' => 35],
                ['title' => 'In progress', 'tone' => 'purple', 'count' => 1],
                ['title' => 'In review', 'tone' => 'warning', 'count' => 28],
                ['title' => 'Done', 'tone' => 'success', 'count' => 18],
            ],
            'cards' => [
                ['id' => 105298, 'category' => 'DataHandler', 'title' => 'Copying a page with workspaces keeps the wrong language overlay', 'tracker' => 'Bug', 'status' => 'In progress', 'tone' => 'info', 'assignee' => 'Mira Svensson', 'updated' => '2 hours ago', 'change' => null],
                ['id' => 105366, 'category' => 'Indexed Search', 'title' => 'Migrate the search form to Fluid components', 'tracker' => 'Task', 'status' => 'Under review', 'tone' => 'warning', 'assignee' => 'Tomas Novak', 'updated' => 'yesterday', 'change' => ['state' => 'Ready to merge', 'tone' => 'info', 'id' => '#88214']],
                ['id' => 105201, 'category' => 'Frontend', 'title' => 'Fix the sitemap priority for hidden pages', 'tracker' => 'Bug', 'status' => 'Needs feedback', 'tone' => 'purple', 'assignee' => 'Anna Keller', 'updated' => '3 days ago', 'change' => ['state' => 'Conflict', 'tone' => 'danger', 'id' => '#88107']],
            ],
            // The cards that move: "fails" sends them to the address that
            // answers with an error, to show what happens then
            'move' => [
                ['key' => 'DRAFT', 'title' => 'Draft', 'tone' => 'warning', 'cards' => [
                    ['id' => 105432, 'category' => 'Backend', 'title' => 'Record list shows no pagination for translated records', 'fails' => false],
                    ['id' => 105471, 'category' => 'Frontend', 'title' => 'Add a content block for accessible image galleries with captions and a lightbox', 'fails' => true],
                ]],
                ['key' => 'READY', 'title' => 'Ready', 'tone' => 'info', 'cards' => [
                    ['id' => 105298, 'category' => 'DataHandler', 'title' => 'Copying a page with workspaces keeps the wrong language overlay', 'fails' => false],
                ]],
                ['key' => 'DONE', 'title' => 'Done', 'tone' => 'success', 'cards' => []],
            ],
            // The cards in an order: the columns follow the state of the
            // issue, the people set the order in each column
            'sort' => [
                ['key' => 'OPEN', 'title' => 'Open', 'tone' => 'info', 'cards' => [
                    ['id' => 105432, 'category' => 'Backend', 'title' => 'Record list shows no pagination for translated records', 'fails' => false],
                    ['id' => 105471, 'category' => 'Frontend', 'title' => 'Add a content block for accessible image galleries with captions and a lightbox', 'fails' => true],
                    ['id' => 105366, 'category' => 'Indexed Search', 'title' => 'Migrate the search form to Fluid components', 'fails' => false],
                ]],
                ['key' => 'REVIEW', 'title' => 'In review', 'tone' => 'warning', 'cards' => [
                    ['id' => 105298, 'category' => 'DataHandler', 'title' => 'Copying a page with workspaces keeps the wrong language overlay', 'fails' => false],
                    ['id' => 105201, 'category' => 'Frontend', 'title' => 'Fix the sitemap priority for hidden pages', 'fails' => false],
                ]],
                ['key' => 'DONE', 'title' => 'Done', 'tone' => 'success', 'cards' => []],
            ],
            'head' => [
                'title' => 'Sprint 2026-48',
                'tools' => [
                    ['icon' => 'actions-open', 'title' => 'Edit the board', 'danger' => false],
                    ['icon' => 'actions-delete', 'title' => 'Delete the board', 'danger' => true],
                ],
            ],
        ];
    }
}
