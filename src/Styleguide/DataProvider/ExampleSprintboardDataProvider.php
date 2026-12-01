<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleSprintboardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/sprintboard';
    }

    public function getData(): array
    {
        $card = static fn (string $tracker, string $id, string $subject, string $category, string $status, string $tone, ?string $assignee, ?array $change = null): array => [
            'tracker' => $tracker,
            'id' => $id,
            'subject' => $subject,
            'category' => $category,
            'status' => $status,
            'tone' => $tone,
            'assignee' => $assignee,
            'change' => $change,
        ];

        return [
            'board' => [
                'title' => 'Sprint 13.4 LTS Stabilization',
                'category' => 'Sprints',
                'restricted' => true,
                'members' => 5,
                'updated' => 'Updated 12:41',
            ],
            'views' => [
                ['label' => 'Issues', 'active' => true],
                ['label' => 'Reviews', 'active' => false],
            ],
            'sorts' => [
                ['label' => 'Last update', 'selected' => true],
                ['label' => 'Newest first', 'selected' => false],
                ['label' => 'Priority', 'selected' => false],
            ],
            'trackers' => [
                ['label' => 'Bug', 'count' => 9, 'active' => true],
                ['label' => 'Task', 'count' => 5, 'active' => true],
                ['label' => 'Feature', 'count' => 2, 'active' => true],
                ['label' => 'Epic', 'count' => 1, 'active' => false],
            ],
            'done' => 6,
            'total' => 17,
            'columns' => [
                [
                    'key' => 'blocked',
                    'title' => 'Blocked',
                    'color' => 'danger',
                    'stuck' => true,
                    'cards' => [
                        $card('Bug', '105210', 'Workspace publish fails for nested translations', 'DataHandler', 'On Hold', 'neutral', 'Lukas Berger'),
                    ],
                ],
                [
                    'key' => 'open',
                    'title' => 'Open',
                    'color' => 'secondary',
                    'stuck' => false,
                    'cards' => [
                        $card('Bug', '105432', 'Image crop fails in the file list for files with spaces', 'Filelist', 'Accepted', 'teal', null),
                        $card('Task', '105398', 'Move the search plugin template to the new namespace', 'Indexed Search', 'Accepted', 'teal', null),
                        $card('Bug', '105377', 'Wrong tooltip for the delete button of a record', 'Backend', 'New', 'danger', null),
                    ],
                ],
                [
                    'key' => 'wip',
                    'title' => 'In progress',
                    'color' => 'info',
                    'stuck' => false,
                    'cards' => [
                        $card('Bug', '105301', 'Slug field resets after changing the page title', 'DataHandler', 'In Progress', 'info', 'Jane Doe'),
                        $card('Feature', '105266', 'Add a filter for the language of a record', 'Backend', 'In Progress', 'info', 'Mira Svensson'),
                    ],
                ],
                [
                    'key' => 'review',
                    'title' => 'In review',
                    'color' => 'warning',
                    'stuck' => false,
                    'cards' => [
                        $card('Bug', '105244', 'Frontend rendering breaks with an empty menu processor', 'Frontend', 'Under Review', 'warning', 'Jane Doe', ['id' => '88412', 'state' => 'Needs code review', 'color' => 'warning', 'cr' => '0', 'cr_tone' => 'neutral', 'v' => '+1', 'v_tone' => 'success', 'branch' => 'main']),
                        $card('Task', '105230', 'Remove the old hook of the backend login', 'Backend', 'Under Review', 'warning', 'Tomas Novak', ['id' => '88397', 'state' => 'Needs testing', 'color' => 'info', 'cr' => '+1', 'cr_tone' => 'success', 'v' => '0', 'v_tone' => 'neutral', 'branch' => '13.4']),
                        $card('Bug', '105199', 'Merge conflict in the site configuration module', 'Backend', 'Under Review', 'warning', 'Anna Keller', ['id' => '88350', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '+2', 'cr_tone' => 'success', 'v' => '+1', 'v_tone' => 'success', 'branch' => 'main']),
                    ],
                ],
                [
                    'key' => 'done',
                    'title' => 'Done',
                    'color' => 'success',
                    'stuck' => false,
                    'cards' => [
                        $card('Bug', '105120', 'Fix the cache of the page tree after a move', 'Backend', 'Resolved', 'success', 'Jonas Weber'),
                        $card('Task', '105101', 'Update the documentation of the TCA types', 'Documentation', 'Resolved', 'success', 'Mira Svensson'),
                    ],
                ],
            ],
            'others' => [
                ['name' => 'Sprint 14.0 Docs Cleanup', 'done' => 11, 'total' => 20, 'segments' => [['color' => 'danger', 'n' => 0], ['color' => 'secondary', 'n' => 3], ['color' => 'warning', 'n' => 6], ['color' => 'success', 'n' => 11]], 'restricted' => false],
                ['name' => 'Initiative: Backend Accessibility', 'done' => 4, 'total' => 12, 'segments' => [['color' => 'danger', 'n' => 1], ['color' => 'secondary', 'n' => 5], ['color' => 'warning', 'n' => 2], ['color' => 'success', 'n' => 4]], 'restricted' => true],
            ],
        ];
    }
}
