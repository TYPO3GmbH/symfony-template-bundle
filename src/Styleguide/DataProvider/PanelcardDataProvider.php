<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class PanelcardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'panelcard';
    }

    public function getData(): array
    {
        $changes = [
            ['id' => 90412, 'kind' => 'change', 'title' => '[BUGFIX] Respect language fallback in indexed search results', 'user' => 'Lukas Berger', 'status' => ['label' => 'Ready', 'tone' => 'info'], 'time' => '2 hours ago'],
            ['id' => 90377, 'kind' => 'change', 'title' => '[TASK] Migrate DataHandler hooks to PSR-14 events', 'user' => 'Mira Svensson', 'status' => ['label' => 'WIP', 'tone' => 'warning'], 'time' => 'yesterday'],
            ['id' => 90351, 'kind' => 'change', 'title' => '[FEATURE] Add keyboard navigation to the Backend page tree', 'user' => 'Jane Doe', 'status' => ['label' => 'Merge conflict', 'tone' => 'danger'], 'time' => '3 days ago'],
        ];
        $issues = [
            ['id' => 105432, 'kind' => 'issue', 'title' => 'Indexed Search ignores hidden pages after upgrade', 'user' => 'Jane Doe', 'status' => ['label' => 'New', 'tone' => 'danger'], 'time' => '1 hour ago'],
            ['id' => 105398, 'kind' => 'issue', 'title' => 'Frontend rendering breaks with empty content element', 'user' => 'Lukas Berger', 'status' => ['label' => 'Accepted', 'tone' => 'teal'], 'time' => '5 hours ago'],
            ['id' => 105377, 'kind' => 'issue', 'title' => 'DataHandler copies workspace versions twice', 'user' => 'Mira Svensson', 'status' => ['label' => 'Needs Feedback', 'tone' => 'purple'], 'time' => '2 days ago'],
        ];

        return [
            'changes' => $changes,
            'issues' => $issues,
            'tones' => [
                ['tone' => 'default', 'title' => 'Default', 'count' => 3],
                ['tone' => 'blue', 'title' => 'Blue', 'count' => 12],
                ['tone' => 'orange', 'title' => 'Orange', 'count' => 5],
                ['tone' => 'purple', 'title' => 'Purple', 'count' => 8],
                ['tone' => 'teal', 'title' => 'Teal', 'count' => 21],
                ['tone' => 'red', 'title' => 'Red', 'count' => 2],
            ],
            'merged' => [
                ['id' => 90288, 'title' => '[BUGFIX] Fix flaky DataHandler test on PHP 8.4', 'author' => 'Jane Doe', 'branch' => 'main', 'time' => '1 hour ago',
                    'reviewers' => ['Lukas Berger', 'Mira Svensson', 'Tom Keller', 'Anna Weber', 'Sven Hall']],
                ['id' => 90260, 'title' => '[TASK] Streamline Backend module menu markup', 'author' => 'Lukas Berger', 'branch' => '13.4', 'time' => 'yesterday',
                    'reviewers' => ['Jane Doe', 'Mira Svensson']],
            ],
            'forYou' => [
                [
                    'id' => 'waiting', 'tone' => 'orange', 'title' => 'Waiting for you', 'count' => 4, 'url' => '#',
                    'facts' => ['2 changes need a step', '2 issues assigned'],
                    'rows' => [$changes[2], $issues[1], $changes[1]],
                    'empty' => 'Nothing waits for you.',
                ],
                [
                    'id' => 'interests', 'tone' => 'blue', 'title' => 'Your interests', 'count' => 9, 'url' => '#',
                    'facts' => ['6 changes to review', '3 new issues'],
                    'rows' => [$changes[0], $issues[0], $issues[2]],
                    'empty' => 'Nothing of your interests waits for you. Thank you!',
                ],
                [
                    'id' => 'following', 'tone' => 'teal', 'title' => 'People you follow', 'count' => 0, 'url' => '#',
                    'facts' => [],
                    'rows' => [],
                    'empty' => 'Nobody you follow needs help right now.',
                ],
            ],
        ];
    }
}
