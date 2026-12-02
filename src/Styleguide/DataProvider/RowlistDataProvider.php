<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class RowlistDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'rowlist';
    }

    public function getData(): array
    {
        return [
            'total' => 128,
            'issues' => [
                [
                    'id' => 105432, 'subject' => 'Page tree cache is not flushed after moving a page into another language branch',
                    'teaser' => 'After moving a translated page below another parent, the page tree still shows the old position until the backend cache is flushed manually. Reproducible in a multi-site setup with three languages.',
                    'tracker' => ['label' => 'Bug', 'tone' => 'bug'], 'status' => ['label' => 'New', 'tone' => 'danger'],
                    'author' => 'Lukas Berger', 'category' => 'Backend', 'version' => '13.4', 'target' => '13.4.7',
                    'activity' => ['label' => 'Fresh', 'tone' => 'success'], 'updated' => '2 hours ago', 'assignee' => 'Mira Svensson',
                    'note' => 'Reported by you',
                ],
                [
                    'id' => 105433, 'subject' => 'Add a filter for the language of a record in the list module',
                    'teaser' => 'Editors with many languages need to narrow the record list to one language without leaving the module.',
                    'tracker' => ['label' => 'Feature', 'tone' => 'feature'], 'status' => ['label' => 'In Progress', 'tone' => 'info'],
                    'author' => 'Jane Doe', 'category' => 'Backend', 'version' => '14.0', 'target' => '14.0.0',
                    'activity' => ['label' => 'Quiet', 'tone' => 'info'], 'updated' => '3 days ago', 'assignee' => 'Jane Doe',
                    'note' => 'Assigned to you',
                ],
                [
                    'id' => 105434, 'subject' => 'Remove the deprecated hook of the backend login',
                    'teaser' => 'The hook was deprecated in 12.4 and can go with the next major version.',
                    'tracker' => ['label' => 'Task', 'tone' => 'task'], 'status' => ['label' => 'Under Review', 'tone' => 'warning'],
                    'author' => 'Mira Svensson', 'category' => 'Authentication', 'version' => '14.0', 'target' => '14.0.0',
                    'activity' => ['label' => 'Stale', 'tone' => 'warning'], 'updated' => '5 weeks ago', 'assignee' => null,
                    'note' => 'Unassigned',
                ],
            ],
            'changes' => [
                [
                    'id' => 91234, 'subject' => '[BUGFIX] Respect language overlay in Indexed Search result links',
                    'owner' => 'Lukas Berger', 'branch' => 'main', 'releases' => ['14.0', '13.4'], 'files' => 4, 'patchsets' => 3, 'topic' => 'issue-105432',
                    'state' => null, 'conflict' => false, 'unresolved' => 0, 'added' => 82, 'removed' => 14,
                    'size' => ['label' => 'Normal', 'tone' => 'info', 'solid' => false],
                    'votes' => [['label' => 'CR +2', 'tone' => 'success', 'solid' => true], ['label' => 'V +1', 'tone' => 'success', 'solid' => false]],
                    'updated' => '1 hour ago',
                ],
                [
                    'id' => 91240, 'subject' => '[TASK] Make DataHandler cache clearing configurable per table',
                    'owner' => 'Mira Svensson', 'branch' => 'main', 'releases' => ['14.0'], 'files' => 11, 'patchsets' => 7, 'topic' => 'datahandler-cache',
                    'state' => ['label' => 'Work in progress', 'tone' => 'warning'], 'conflict' => true, 'unresolved' => 3, 'added' => 420, 'removed' => 196,
                    'size' => ['label' => 'Hard', 'tone' => 'warning', 'solid' => false],
                    'votes' => [['label' => 'CR -1', 'tone' => 'danger', 'solid' => false], ['label' => 'V 0', 'tone' => 'neutral', 'solid' => false]],
                    'updated' => '2 days ago',
                ],
                [
                    'id' => 91251, 'subject' => '[BUGFIX] Do not show the language menu for single-language sites',
                    'owner' => 'Jane Doe', 'branch' => '13.4', 'releases' => ['13.4'], 'files' => 1, 'patchsets' => 1, 'topic' => null,
                    'state' => null, 'conflict' => false, 'unresolved' => 0, 'added' => 6, 'removed' => 2,
                    'size' => ['label' => 'Easy', 'tone' => 'success', 'solid' => false],
                    'votes' => [['label' => 'CR 0', 'tone' => 'neutral', 'solid' => false], ['label' => 'V 0', 'tone' => 'neutral', 'solid' => false]],
                    'updated' => '4 hours ago',
                ],
            ],
            'sentences' => [
                ['title' => 'Forger knows the TYPO3 login of 4,961 of 6,141 people.', 'meta' => 'Users', 'status' => ['label' => 'Fine', 'tone' => 'success']],
                ['title' => '1,187 accounts of Forge and Gerrit without a username: ask their source or link them under People', 'meta' => 'Accounts', 'status' => ['label' => 'Attention', 'tone' => 'warning']],
            ],
            'compact' => [
                ['kind' => 'change', 'id' => 91234, 'subject' => '[BUGFIX] Respect language overlay in Indexed Search result links', 'owner' => 'Lukas Berger', 'meta' => '→ main, 14.0', 'pill' => ['label' => 'Ready', 'tone' => 'info']],
                ['kind' => 'issue', 'id' => 105433, 'subject' => 'Add a filter for the language of a record in the list module', 'owner' => 'Jane Doe', 'meta' => 'Feature', 'pill' => ['label' => 'In Progress', 'tone' => 'info']],
            ],
            'accents' => [
                ['name' => 'blue', 'kind' => 'Review', 'icon' => 'actions-code-pull-request'],
                ['name' => 'orange', 'kind' => 'Issue', 'icon' => 'actions-list'],
                ['name' => 'purple', 'kind' => 'Person', 'icon' => 'actions-users'],
                ['name' => 'teal', 'kind' => 'Guide', 'icon' => 'actions-document'],
                ['name' => 'red', 'kind' => 'Report', 'icon' => 'actions-chart-bar'],
            ],
            'chain' => [
                ['id' => 91262, 'subject' => '[TASK] Use the new cache API in the page tree', 'relation' => 'Based on this change', 'current' => false],
                ['id' => 91240, 'subject' => '[TASK] Make DataHandler cache clearing configurable per table', 'relation' => 'This change', 'current' => true],
                ['id' => 91221, 'subject' => '[TASK] Add a cache API for the DataHandler', 'relation' => 'This change is based on it', 'current' => false],
            ],
            'similar' => [
                ['id' => 105211, 'subject' => 'Page tree shows a moved page at its old place until the cache is flushed', 'similarity' => 87, 'forward' => 84, 'backward' => 90, 'tracker' => 'Bug', 'status' => ['label' => 'New', 'tone' => 'danger'], 'updated' => '3 weeks ago'],
                ['id' => 104988, 'subject' => 'Cache of the page tree is not cleared after a page was moved', 'similarity' => 64, 'forward' => 70, 'backward' => 58, 'tracker' => 'Bug', 'status' => ['label' => 'Needs Feedback', 'tone' => 'warning'], 'updated' => '2 months ago'],
            ],
            'pairs' => [
                [
                    'similarity' => 91, 'fromNewer' => 93, 'fromOlder' => 89,
                    'issues' => [
                        ['id' => 105902, 'subject' => 'Form Framework: the date picker ignores the first day of the week', 'tracker' => 'Bug', 'status' => ['label' => 'New', 'tone' => 'danger'], 'updated' => '2 days ago'],
                        ['id' => 104311, 'subject' => 'Datepicker of the form framework always starts the week on Sunday', 'tracker' => 'Bug', 'status' => ['label' => 'Accepted', 'tone' => 'teal'], 'updated' => '5 months ago'],
                    ],
                ],
            ],
            'backports' => [
                [
                    'change' => ['id' => 91234, 'subject' => '[BUGFIX] Respect language overlay in Indexed Search result links', 'owner' => 'Lukas Berger', 'merged' => '3 days ago'],
                    'versions' => [
                        ['version' => '13.4', 'state' => ['label' => 'in review', 'tone' => 'info'], 'id' => 91301],
                        ['version' => '12.4', 'state' => null, 'id' => null],
                    ],
                ],
                [
                    'change' => ['id' => 91188, 'subject' => '[BUGFIX] Keep the sorting of the file list after an upload', 'owner' => 'Jane Doe', 'merged' => '1 week ago'],
                    'versions' => [
                        ['version' => '13.4', 'state' => ['label' => 'merged', 'tone' => 'success'], 'id' => 91190],
                        ['version' => '12.4', 'state' => ['label' => 'in review', 'tone' => 'info'], 'id' => 91192],
                    ],
                ],
            ],
            'files' => [
                ['path' => 'typo3/sysext/core/Classes/DataHandling/DataHandler.php', 'added' => 64, 'removed' => 21, 'comments' => 3, 'unresolved' => 1, 'status' => null, 'conflict' => true],
                ['path' => 'typo3/sysext/core/Classes/Cache/CacheManager.php', 'added' => 12, 'removed' => 4, 'comments' => 0, 'unresolved' => 0, 'status' => null, 'conflict' => false],
                ['path' => 'typo3/sysext/core/Configuration/DefaultConfiguration.php', 'added' => 8, 'removed' => 0, 'comments' => 1, 'unresolved' => 0, 'status' => null, 'conflict' => false],
                ['path' => 'typo3/sysext/core/Documentation/Changelog/14.0/Feature-105432-ConfigurableCacheClearingPerTable.rst', 'added' => 52, 'removed' => 0, 'comments' => 0, 'unresolved' => 0, 'status' => 'new', 'conflict' => false],
            ],
            'sorts' => ['Last update', 'Created', 'Relevance'],
            'filters' => [
                ['label' => 'Version', 'options' => ['All versions', '10.4', '9.5', '8.7']],
                ['label' => 'Owner', 'options' => ['All owners', 'Jane Doe', 'Example GmbH']],
            ],
            'pages' => ['current' => 2, 'last' => 13],
            'links' => [
                ['id' => 105824, 'subject' => 'Allow to configure the default sorting of the record list', 'meta' => 'Feature · Under Review · In review'],
                ['id' => 105811, 'subject' => 'Page tree loses its state after a drag and drop', 'meta' => 'Bug · New · Open'],
                ['id' => 105790, 'subject' => 'Migrate the FormEngine to web components', 'meta' => 'Task · Accepted · In progress'],
            ],
            'linksMore' => 39,
        ];
    }
}
