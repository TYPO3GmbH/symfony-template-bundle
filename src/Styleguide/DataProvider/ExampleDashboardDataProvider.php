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
        $ago = '6 days ago';

        return [
            'search' => [
                'placeholder' => 'Issue or change number, or search words',
                'closedTitle' => 'Also merged and abandoned changes, and resolved, closed and rejected issues',
            ],
            'figures' => [
                'openIssues' => 1563,
                'openedIssues' => 257,
                'resolvedIssues' => 354,
                'changesTotal' => 844,
                'changes' => [
                    ['state' => 'info', 'label' => 'Mergeable', 'count' => 322],
                    ['state' => 'danger', 'label' => 'Merge conflict', 'count' => 138],
                    ['state' => 'warning', 'label' => 'Work in progress', 'count' => 384],
                ],
                'waiting' => 66,
            ],
            // The "For you" block is only shown to logged-in users.
            'personal' => [
                'cards' => [],
            ],
            'recentlyMerged' => [
                self::merged('Georg Ringer', $ago, 'BUGFIX', 'bugfix', 'Auto-create inline foreign_sortby column', ['Benni Mack', 'Simon Schaufelberger', 'Markus Klein'], 'main', [110884]),
                self::merged('Benni Mack', $ago, 'BUGFIX', 'bugfix', 'Index only publicly visible records on change', ['Georg Ringer'], 'main', [111569]),
                self::merged('Benni Mack', $ago, 'TASK', 'task', 'Improve redirect matching performance for many redirects', ['Markus Klein', 'Georg Ringer'], 'main', [90143]),
                self::merged('Georg Ringer', $ago, 'BUGFIX', 'bugfix', 'Support translation domain labels in Extbase validators', ['Benni Mack', 'Josua Vogel', 'Fabien Udriot'], 'main', [108013]),
                self::merged('Benni Mack', $ago, 'BUGFIX', 'bugfix', 'Refuse dropping a tree node onto its own duplicate', ['Georg Ringer', 'Benjamin Kott'], 'main', [111570]),
                self::merged('Benjamin Kott', $ago, 'TASK', 'task', 'Enable strict mode for the TypeScript build', ['Benni Mack', 'Benjamin Franzke'], 'main', [111568]),
            ],
            'invite' => [
                'strong' => 'Your change could be next.',
                'text' => 'Test a small change, fix a good first issue or confirm a bug.',
                'action' => 'Get involved',
            ],
            'newcomers' => [
                ['name' => 'Arif Kobel', 'what' => 'First issue #111563', 'kind' => 'issue', 'tag' => null, 'title' => 'Publishing a page deletion without the pending moves of its subpages deletes the subpages and discards their workspace changes', 'status' => 'Waiting for a first answer', 'time' => 'Nov 24 · open for 6 days', 'waiting' => true],
                ['name' => 'Aravind O R', 'what' => 'First change 97760', 'kind' => 'change', 'tag' => 'TASK', 'title' => 'Send Cross-Origin-Opener-Policy in backend', 'status' => 'Waiting for a first review', 'time' => 'Nov 17 · open for 13 days', 'waiting' => true],
                ['name' => 'Thomas Schmidt', 'what' => 'First change 97732', 'kind' => 'change', 'tag' => 'BUGFIX', 'title' => 'Follow target of translated shortcut when creating links', 'status' => 'Waiting for a first review', 'time' => 'Nov 17 · open for 14 days', 'waiting' => true],
                ['name' => 'Daniel Forsch', 'what' => 'First issue #111426', 'kind' => 'issue', 'tag' => null, 'title' => 'Workspace preview: keep live and workspace frame scrolled to the same content element', 'status' => 'Waiting for a first answer', 'time' => 'Nov 12 · open for 18 days', 'waiting' => true],
                ['name' => 'Lukas Witten', 'what' => 'First change 97520', 'kind' => 'change', 'tag' => 'BUGFIX', 'title' => 'Guard global request access in admin panel', 'status' => 'Waiting for a first review', 'time' => 'Nov 10 · open for 20 days', 'waiting' => true],
                ['name' => 'Ingo Hollmann', 'what' => 'First merge: change 97855', 'kind' => 'change', 'tag' => 'BUGFIX', 'title' => 'Show the language of moved records in the workspaces module', 'status' => 'Merged', 'time' => 'Nov 24 · merged by Georg Ringer', 'waiting' => false],
            ],
            'activity' => [
                ['channel' => 'change', 'icon' => 'actions-upload', 'who' => 'Benni Mack', 'what' => 'uploaded a patch set to change 98007', 'tag' => 'TASK', 'title' => 'Replace login copyright notice in system email footer', 'time' => 'Nov 25, 12:11', 'new' => false],
                ['channel' => 'change', 'icon' => 'actions-plus-circle', 'who' => 'Benni Mack', 'what' => 'pushed change 98007', 'tag' => 'TASK', 'title' => 'Replace login copyright notice in system email footer', 'time' => 'Nov 25, 12:05', 'new' => false],
                ['channel' => 'change', 'icon' => 'actions-upload', 'who' => 'Benni Mack', 'what' => 'uploaded a patch set to change 97999', 'tag' => 'BUGFIX', 'title' => 'DataHandler commands move/copy: Always apply field updates', 'time' => 'Nov 25, 11:58', 'new' => false],
                ['channel' => 'change', 'icon' => 'actions-code-merge', 'who' => 'Benni Mack', 'what' => 'merged change 96377', 'tag' => 'BUGFIX', 'title' => 'Auto-create inline foreign_sortby column', 'time' => 'Nov 25, 11:54', 'new' => false],
                ['channel' => 'change', 'icon' => 'actions-check-circle', 'who' => 'Benni Mack', 'what' => 'voted on change 96377', 'tag' => 'BUGFIX', 'title' => 'Auto-create inline foreign_sortby column', 'time' => 'Nov 25, 11:54', 'new' => false],
                ['channel' => 'change', 'icon' => 'actions-code-merge', 'who' => 'Benni Mack', 'what' => 'merged change 97980', 'tag' => 'BUGFIX', 'title' => 'Index only publicly visible records on change', 'time' => 'Nov 25, 11:54', 'new' => false],
            ],
            'readyToMerge' => [
                'total' => 60,
                'items' => [
                    self::change(95824, '[BUGFIX] Highlight nested site setting categories', 'Georg Ringer', 'main', ['14.3'], ['+1', '+1'], 'ready', $ago, 0, 0, false, 0),
                    self::change(97838, '[BUGFIX] Respect doktype of page translations', 'Oli Bartsch', 'main', ['14.3'], ['+1', '+1'], 'ready', $ago, 0, 0, false, 0),
                    self::change(94524, '[BUGFIX] Allow contributors to see redirects linked to deleted pages', 'Ludovic Nogueira', 'main', ['14.3'], ['+1', '+1'], 'ready', $ago, 0, 0, false, 0),
                    self::change(97652, '[BUGFIX] Prevent moving pages inside themselves in workspaces', 'Oli Bartsch', 'main', ['14.3'], ['+1', '+1'], 'ready', $ago, 0, 0, false, 0),
                    self::change(97880, '[DOCS] Document opening a form in the form editor', 'Lina Wolf', 'main', [], ['+1', '+1'], 'ready', $ago, 0, 0, false, 0),
                ],
            ],
            'waiting' => [
                'total' => 66,
                'items' => [
                    self::change(93055, '[FEATURE] Pass WidgetContext to dashboard EventData', 'Stefan Froemken', 'main', [], ['0', '0'], 'ready', '8 months ago', 0, 0, false, 0),
                    self::change(92326, '[FEATURE] Introduce dashboard widget for largest unused files', 'Ulrich Mathes', 'main', [], ['0', '0'], 'ready', '8 months ago', 0, 0, false, 0),
                    self::change(93506, '[TASK] Restore logging on failed login attempts', 'Mathias Brodala', 'main', ['14.3'], ['0', '0'], 'ready', '7 months ago', 0, 0, false, 3),
                    self::change(94054, '[BUGFIX] Add nonce to JavaScript modules', 'Matthias Vogel', 'main', ['14.3', '13.4'], ['+1', '+1'], 'ready', '6 months ago', 0, 0, false, 2),
                    self::change(94469, '[BUGFIX] DataMapProcessor must handle l10n_mode sync in workspaces', 'Markus Klein', 'main', ['14.3', '13.4'], ['0', '0'], 'ready', '5 months ago', 0, 0, false, 0),
                ],
            ],
            'regressions' => [
                'total' => 35,
                'items' => [
                    self::issue(111490, 'Conditions with unresolved constants in TypoScript never match', 'Bug', 'bug', 'Under Review', 'info', '', '', 'Manfred Egger', '13 days ago'),
                    self::issue(111422, 'Translation wizard ignores columns added via AfterPageColumnsSelectedForLocalizationEvent', 'Bug', 'bug', 'Under Review', 'info', '', '', 'Marc Fink', '19 days ago'),
                    self::issue(111342, 'Record history of a deleted record fails: "Trying to access array offset on null" in RecordHistory::getTranslations()', 'Bug', 'bug', 'Under Review', 'info', '', '', 'Marian Gajda', '26 days ago'),
                    self::issue(111398, 'Workspace infobar cuts off topbar buttons and content on small screens', 'Bug', 'bug', 'New', 'danger', '', '', 'Ayke Halder', '20 days ago'),
                    self::issue(110871, 'Visibility toggle reports wrong state for live records in a workspace', 'Bug', 'bug', 'Under Review', 'info', '', '', 'Georg Tiefenbrunn', '2 months ago'),
                ],
            ],
            'newIssues' => [
                'total' => null,
                'items' => [
                    self::issue(111578, 'Error page ignores the simulated date and user group of a backend preview', 'Bug', 'bug', 'Under Review', 'info', '', '', 'Matthias Vogel', $ago),
                    self::issue(111577, 'Render public URLs of files without event listeners registered at runtime', 'Task', 'task', 'Under Review', 'info', '', '', 'Benni Mack', $ago),
                    self::issue(111576, 'Visual Editor', 'Epic', 'epic', 'In Progress', 'teal', '', '', 'Matthias Vogel', $ago),
                    self::issue(111575, 'Allow site sets to declare the content elements they provide', 'Feature', 'feature', 'Under Review', 'info', '', '', 'Benjamin Kott', $ago),
                    self::issue(111574, 'Log failed backend password resets to sys_log', 'Task', 'task', 'Under Review', 'info', '', '', 'Benni Mack', $ago),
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
