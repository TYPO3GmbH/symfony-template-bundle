<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetinvolvedDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/getinvolved';
    }

    public function getData(): array
    {
        return [
            'people' => [
                ['name' => 'Georg Ringer', 'deed' => 'Georg Ringer wrote: Auto-create inline foreign_sortby column'],
                ['name' => 'Benni Mack', 'deed' => 'Benni Mack reviewed: Auto-create inline foreign_sortby column'],
                ['name' => 'Simon Schaufelberger', 'deed' => 'Simon Schaufelberger reviewed: Auto-create inline foreign_sortby column'],
                ['name' => 'Markus Klein', 'deed' => 'Markus Klein reviewed: Auto-create inline foreign_sortby column'],
                ['name' => 'Benjamin Kott', 'deed' => 'Benjamin Kott wrote: Enable strict mode for the TypeScript build'],
                ['name' => 'Thorben Nissen', 'deed' => 'Thorben Nissen wrote: DataHandler commands move/copy: Always apply field updates'],
                ['name' => 'Alexander Schnitzler', 'deed' => 'Alexander Schnitzler reviewed: DataHandler commands move/copy: Always apply field updates'],
                ['name' => 'Jochen Roth', 'deed' => 'Jochen Roth reviewed: Add Flysystem-based file storage drivers'],
                ['name' => 'Stefan Bürk', 'deed' => 'Stefan Bürk reviewed: Update PHP 8.6 testing image to 1.4'],
            ],
            'steps' => [
                [
                    'title' => 'Get your account',
                    'text' => 'One TYPO3 account logs you in to Forge, where the issues are, and to Gerrit, where patches get reviewed.',
                    'url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/Account/Index.html',
                    'action' => 'Create an account',
                ],
                [
                    'title' => 'Set up the Core',
                    'text' => 'Clone the TYPO3 Core and run it on your machine. It takes about 30 minutes.',
                    'url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/Quickstart/Index.html',
                    'action' => 'Quick start',
                ],
                [
                    'title' => 'Pick a task',
                    'text' => 'Test a change, fix an easy issue or confirm a bug. Say in a comment that you are on it.',
                    'url' => '#get-involved-tasks',
                    'action' => 'Find a task',
                ],
                [
                    'title' => 'Ask for help',
                    'text' => 'Stuck? The Core team and other contributors are happy to help you on Slack.',
                    'url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/Community/Index.html',
                    'action' => 'Get help',
                ],
            ],
            'tasks' => [
                [
                    'id' => 'get-involved-reviews',
                    'icon' => 'actions-eye',
                    'title' => 'Test a small change',
                    'text' => 'Changes of 50 lines or less wait for a review. Test one on your machine and vote in Gerrit.',
                    'guide' => ['url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/HandlingAPatch/Review.html', 'label' => 'How to review'],
                    'time' => 'About 30 minutes',
                    'skill' => 'No merge rights needed',
                    'total' => 56,
                    'empty' => 'No small change waits for a review.',
                    'items' => [
                        self::change('98007', '[TASK] Replace login copyright notice in system email footer', 'Benni Mack', 43, 5, '6 days ago'),
                        self::change('97999', '[BUGFIX] DataHandler commands move/copy: Always apply field updates', 'Benni Mack', 47, 1, '6 days ago'),
                        self::change('97872', '[BUGFIX] Keep navigations that close the contextual edit sheet', 'Josua Vogel', 5, 2, '6 days ago'),
                    ],
                ],
                [
                    'id' => 'get-involved-first-issues',
                    'icon' => 'actions-debug',
                    'title' => 'Fix a good first issue',
                    'text' => 'Easy issues nobody works on yet. Read the issue, then push a fix to Gerrit.',
                    'guide' => ['url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/BugfixingAZ/Index.html', 'label' => 'How to create a patch'],
                    'time' => '1 to 3 hours',
                    'skill' => 'PHP or TypeScript',
                    'total' => 22,
                    'empty' => 'There is no good first issue at the moment.',
                    'items' => [
                        self::issue('95246', 'New users can’t guess they can click on the icon of a content to get the context menu', 'Task', 'New', 'Backend User Interface', 'v11', '5 years ago', 'task'),
                        self::issue('105343', 'Invalid selection of content elements given on translate or copy function when a content element has no relation', 'Bug', 'New', 'Localization', 'v13', '2 years ago', 'bug'),
                        self::issue('105826', 'If root page is a shortcut to a login secured page it leads to 404', 'Bug', 'New', 'Authentication', 'v13', '1 year ago', 'bug', ['Regression']),
                    ],
                ],
                [
                    'id' => 'get-involved-new-bugs',
                    'icon' => 'actions-check-circle',
                    'title' => 'Confirm a new bug',
                    'text' => 'Nobody looked at these bugs yet. Try one and say in Forge what you found, and on which version.',
                    'guide' => null,
                    'time' => 'About 15 minutes',
                    'skill' => 'Everyone',
                    'total' => 349,
                    'empty' => 'There is no new bug.',
                    'items' => [
                        self::issue('111563', 'Publishing a page deletion without the pending moves of its subpages deletes the subpages and discards their workspace changes', null, null, 'Workspaces', 'v14', '6 days ago'),
                        self::issue('111547', 'RegularEvent::release() does not remove delegated or capturing listeners', null, null, 'Backend JavaScript', 'v13', '7 days ago'),
                        self::issue('111504', 'PageContentErrorHandler returns HTTP 200 when error page cannot be resolved (InvalidRouteArgumentsException / SiteNotFoundException)', null, null, 'Site Handling, Site Sets & Routing', 'v13', '12 days ago'),
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function change(string $id, string $subject, string $owner, int $added, int $removed, string $updated): array
    {
        return [
            'icon' => 'actions-code-pull-request',
            'id' => $id,
            'subject' => $subject,
            'owner' => $owner,
            'added' => $added,
            'removed' => $removed,
            'votes' => ['CR 0', 'V 0'],
            'updated' => $updated,
        ];
    }

    /**
     * @param list<string> $marks
     *
     * @return array<string, mixed>
     */
    private static function issue(string $id, string $subject, ?string $tracker, ?string $status, string $category, string $version, string $updated, string $severity = 'bug', array $marks = []): array
    {
        return [
            'icon' => 'actions-debug',
            'id' => '#' . $id,
            'subject' => $subject,
            'tracker' => $tracker,
            'severity' => $severity,
            'status' => $status,
            'tone' => $status === 'New' ? 'danger' : 'info',
            'category' => $category,
            'version' => $version,
            'marks' => $marks,
            'updated' => $updated,
        ];
    }
}
