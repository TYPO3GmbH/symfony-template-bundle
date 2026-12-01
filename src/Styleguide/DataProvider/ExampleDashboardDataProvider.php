<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleDashboardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/dashboard';
    }

    public function getData(): array
    {
        $waitingRows = [
            self::change(105611, 'Fix cache invalidation for translated page tree nodes', 'Jane Doe', 'main', ['13.4'], ['-1', '0'], 'ready', '3 hours ago', 41, 12, true, 2),
            self::change(105548, 'Respect workspace overlay in the Indexed Search crawler', 'Jane Doe', '13.4', [], ['0', '+1'], 'ready', 'yesterday', 18, 3, false, 0),
            self::issue(105402, 'Backend user module lists disabled groups twice', 'Bug', 'bug', 'In Progress', 'info', 'Backend', '13.4', 'Mira Svensson', '2 days ago'),
        ];
        $interestRows = [
            self::change(105690, 'Add missing label for the language selector', 'Lukas Berger', 'main', [], ['0', '0'], 'ready', '25 minutes ago', 6, 1, false, 0),
            self::issue(105688, 'RST: wrong link target in the DataHandler chapter', 'Task', 'task', 'New', 'danger', 'Documentation', '14.0', 'Aiko Tanaka', '1 hour ago'),
            self::change(105671, 'Use typed properties in the Frontend controller classes', 'Noor Haddad', 'main', ['14.0'], ['+1', '0'], 'ready', '4 hours ago', 214, 187, false, 1),
        ];
        $helpRows = [
            self::change(105655, 'Throw exception when a Fluid template path is not readable', 'Tomás Rivera', 'main', [], ['-1', '0'], 'ready', '5 hours ago', 33, 9, false, 3),
            self::issue(105640, 'Page module crashes with empty colPos configuration', 'Bug', 'bug', 'New', 'danger', 'Backend', '12.4', 'Tomás Rivera', '6 days ago'),
        ];

        return [
            'search' => [
                'placeholder' => 'Issue or change number, or search words',
                'closedTitle' => 'Also merged and abandoned changes, and resolved, closed and rejected issues',
            ],
            'figures' => [
                'openIssues' => 1284,
                'openedIssues' => 96,
                'resolvedIssues' => 71,
                'changesTotal' => 216,
                'changes' => [
                    ['state' => 'info', 'label' => 'Ready for review', 'count' => 142],
                    ['state' => 'danger', 'label' => 'Merge conflict', 'count' => 23],
                    ['state' => 'warning', 'label' => 'Work in progress', 'count' => 51],
                ],
                'waiting' => 14,
            ],
            'personal' => [
                'cards' => [
                    [
                        'tone' => 'blue',
                        'title' => 'Waiting for you',
                        'count' => 5,
                        'facts' => ['3 changes need a step', '2 issues assigned'],
                        'rows' => $waitingRows,
                        'empty' => 'Nothing waits for you.',
                        'start' => null,
                        'known' => ['owner'],
                    ],
                    [
                        'tone' => 'teal',
                        'title' => 'Your interests',
                        'count' => 28,
                        'facts' => ['17 changes to review', '11 new issues'],
                        'rows' => $interestRows,
                        'empty' => 'Nothing of your interests waits for you. Thank you!',
                        'start' => null,
                        'known' => [],
                    ],
                    [
                        'tone' => 'purple',
                        'title' => 'People you follow',
                        'count' => 4,
                        'facts' => ['1 stuck', '2 without a review', '1 without an answer'],
                        'rows' => $helpRows,
                        'empty' => 'Nobody you follow needs help right now.',
                        'start' => null,
                        'known' => [],
                    ],
                ],
            ],
            'recentlyMerged' => [
                self::merged('Lukas Berger', '12 minutes ago', 'Bugfix', 'bugfix', 'Prevent duplicate entries in the redirect module', ['Jane Doe', 'Mira Svensson', 'Aiko Tanaka'], 'main', [105377]),
                self::merged('Mira Svensson', '48 minutes ago', 'Feature', 'feature', 'Add a stateless rate limiter to the backend login', ['Noor Haddad', 'Jane Doe', 'Tomás Rivera', 'Lukas Berger', 'Aiko Tanaka'], 'main', [102719, 104211]),
                self::merged('Aiko Tanaka', '2 hours ago', 'Task', 'task', 'Streamline the template of the Indexed Search form', ['Jane Doe'], '13.4', []),
                self::merged('Noor Haddad', '3 hours ago', 'Bugfix', 'bugfix', 'Keep the sorting of file lists after an upload', ['Lukas Berger', 'Mira Svensson'], '13.4', [105133]),
                self::merged('Tomás Rivera', '5 hours ago', 'Task', 'task', 'Remove the deprecated hook of the page renderer', [], 'main', [104920]),
                self::merged('Jane Doe', 'yesterday', 'Bugfix', 'bugfix', 'Escape the title of a content element in the preview', ['Aiko Tanaka', 'Noor Haddad', 'Mira Svensson'], '12.4', [105009]),
            ],
            'invite' => [
                'strong' => 'Your change could be next.',
                'text' => 'Test a small change, fix a good first issue or confirm a bug.',
                'action' => 'Get involved',
            ],
            'newcomers' => [
                ['name' => 'Priya Nair', 'what' => 'First change', 'kind' => 'change', 'title' => 'Fix a typo in the Install Tool texts', 'time' => '2 hours ago', 'waiting' => true],
                ['name' => 'Felix Wagner', 'what' => 'First issue', 'kind' => 'issue', 'title' => 'Flush caches button does nothing on Safari', 'time' => '7 hours ago', 'waiting' => true],
                ['name' => 'Camille Laurent', 'what' => 'First merge', 'kind' => 'change', 'title' => 'Add a missing alt text to the login logo', 'time' => 'yesterday', 'waiting' => false],
                ['name' => 'Sven Olsen', 'what' => 'First issue', 'kind' => 'issue', 'title' => 'Typo in the German label of the scheduler', 'time' => '3 days ago', 'waiting' => false],
            ],
            'activity' => [
                ['channel' => 'change', 'icon' => 'actions-code-merge', 'who' => 'Lukas Berger', 'what' => 'merged change 105377', 'tag' => 'Bugfix', 'title' => 'Prevent duplicate entries in the redirect module', 'time' => '12 min ago', 'new' => true],
                ['channel' => 'change', 'icon' => 'actions-comment', 'who' => 'Jane Doe', 'what' => 'commented on change 105611', 'tag' => 'Bugfix', 'title' => 'Fix cache invalidation for translated page tree nodes', 'time' => '31 min ago', 'new' => true],
                ['channel' => 'issue', 'icon' => 'actions-plus', 'who' => 'Aiko Tanaka', 'what' => 'opened issue 105688', 'tag' => 'Task', 'title' => 'RST: wrong link target in the DataHandler chapter', 'time' => '1 hour ago', 'new' => false],
                ['channel' => 'change', 'icon' => 'actions-check', 'who' => 'Mira Svensson', 'what' => 'voted +2 on change 105548', 'tag' => 'Bugfix', 'title' => 'Respect workspace overlay in the Indexed Search crawler', 'time' => '2 hours ago', 'new' => false],
                ['channel' => 'issue', 'icon' => 'actions-check-circle', 'who' => 'Noor Haddad', 'what' => 'resolved issue 105133', 'tag' => 'Bug', 'title' => 'File list loses its sorting after an upload', 'time' => '3 hours ago', 'new' => false],
                ['channel' => 'change', 'icon' => 'actions-upload', 'who' => 'Tomás Rivera', 'what' => 'uploaded patch set 4 to change 105655', 'tag' => 'Task', 'title' => 'Throw an exception when a Fluid template is missing', 'time' => '5 hours ago', 'new' => false],
            ],
            'readyToMerge' => [
                'total' => 9,
                'items' => [
                    self::change(105450, 'Add support for custom sorting in the form editor', 'Noor Haddad', 'main', ['14.0'], ['+2', '+1'], 'ready', '1 hour ago', 128, 24, false, 0),
                    self::change(105387, 'Deprecate the old TCA wizard configuration', 'Lukas Berger', 'main', ['13.4', '14.0'], ['+2', '+2'], 'ready', '3 hours ago', 76, 142, false, 0),
                    self::change(105301, 'Use the new Link API in the Rich Text Editor', 'Mira Svensson', '13.4', [], ['+1', '+1'], 'ready', '5 hours ago', 52, 31, false, 0),
                    self::change(105244, 'Fix sorting of translated records in the list module', 'Aiko Tanaka', 'main', [], ['+2', '+1'], 'ready', 'yesterday', 19, 4, false, 0),
                ],
            ],
            'waiting' => [
                'total' => 14,
                'items' => [
                    self::change(103812, 'Allow to configure the page tree indentation', 'Priya Nair', 'main', [], ['0', '0'], 'ready', '5 weeks ago', 64, 8, false, 1),
                    self::change(103405, 'Add an option to hide empty columns in the page module', 'Felix Wagner', 'main', [], ['+1', '0'], 'ready', '6 weeks ago', 37, 2, false, 0),
                    self::change(102990, 'Improve the error message of the ExtensionManager', 'Camille Laurent', '13.4', [], ['0', '0'], 'ready', '2 months ago', 12, 5, false, 0),
                ],
            ],
            'regressions' => [
                'total' => 7,
                'items' => [
                    self::issue(105612, 'Editors lose the page tree state after saving', 'Bug', 'bug', 'New', 'danger', 'Backend', '13.4', 'Jane Doe', '2 hours ago', ['Regression']),
                    self::issue(105580, 'Indexed Search ignores the language of the site', 'Bug', 'bug', 'Accepted', 'teal', 'Indexed Search', '13.4', 'Mira Svensson', 'yesterday', ['Regression']),
                    self::issue(105471, 'Redirects with a query string end in a loop', 'Bug', 'bug', 'In Progress', 'info', 'Frontend', '14.0', 'Lukas Berger', '3 days ago', ['Regression']),
                ],
            ],
            'newIssues' => [
                'total' => 1284,
                'items' => [
                    self::issue(105699, 'Scheduler task shows no next run time', 'Bug', 'bug', 'New', 'danger', 'Scheduler', '13.4', 'Felix Wagner', '10 minutes ago'),
                    self::issue(105698, 'Add a keyboard shortcut for the module menu', 'Feature', 'feature', 'New', 'danger', 'Backend', '14.0', 'Priya Nair', '34 minutes ago'),
                    self::issue(105697, 'Clean up unused icons of the file list', 'Task', 'task', 'New', 'danger', 'Backend', '14.0', 'Noor Haddad', '1 hour ago'),
                    self::issue(105695, 'Frontend login redirects to the wrong domain', 'Bug', 'bug', 'New', 'danger', 'Frontend', '12.4', 'Camille Laurent', '2 hours ago'),
                ],
            ],
        ];
    }

    /**
     * @param list<string> $releases
     * @param list<string> $votes
     *
     * @return array<string, mixed>
     */
    private static function change(int $id, string $subject, string $owner, string $branch, array $releases, array $votes, string $state, string $updated, int $added, int $removed, bool $conflict, int $unresolved): array
    {
        return [
            'kind' => 'change',
            'id' => $id,
            'subject' => $subject,
            'owner' => $owner,
            'branch' => $branch,
            'releases' => $releases,
            'votes' => [
                ['label' => 'Code-Review', 'abbreviation' => 'CR', 'value' => $votes[0]],
                ['label' => 'Verified', 'abbreviation' => 'V', 'value' => $votes[1]],
            ],
            'state' => $state,
            'updated' => $updated,
            'added' => $added,
            'removed' => $removed,
            'conflict' => $conflict,
            'unresolved' => $unresolved,
        ];
    }

    /**
     * @param list<string> $marks
     *
     * @return array<string, mixed>
     */
    private static function issue(int $id, string $subject, string $tracker, string $severity, string $status, string $tone, string $category, string $version, string $author, string $created, array $marks = []): array
    {
        return [
            'kind' => 'issue',
            'id' => $id,
            'subject' => $subject,
            'tracker' => ['label' => $tracker, 'severity' => $severity],
            'status' => ['label' => $status, 'tone' => $tone],
            'category' => $category,
            'version' => $version,
            'author' => $author,
            'created' => $created,
            'marks' => $marks,
        ];
    }

    /**
     * @param list<string> $reviewers
     * @param list<int> $resolves
     *
     * @return array<string, mixed>
     */
    private static function merged(string $owner, string $merged, string $type, string $severity, string $title, array $reviewers, string $branch, array $resolves): array
    {
        return [
            'owner' => $owner,
            'merged' => $merged,
            'type' => ['label' => $type, 'severity' => $severity],
            'title' => $title,
            'reviewers' => $reviewers,
            'branch' => $branch,
            'resolves' => $resolves,
        ];
    }
}
