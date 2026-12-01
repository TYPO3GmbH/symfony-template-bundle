<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleIssueDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/issue';
    }

    public function getData(): array
    {
        return [
            'issue' => [
                'id' => 105432,
                'subject' => 'Indexed Search ignores content elements in language fallback mode',
                'tracker' => ['label' => 'Bug', 'tag' => 'bug'],
                'status' => ['label' => 'In Progress', 'tone' => 'info'],
                'activity' => ['label' => 'Quiet', 'tone' => 'info'],
                'marks' => [['label' => 'Regression', 'tone' => 'danger', 'icon' => 'actions-exclamation-triangle']],
                'author' => 'Lukas Berger',
                'created' => '3 weeks ago',
                'updated' => '2 hours ago',
                'description' => [
                    'When a page is shown in a fallback language, the indexer only reads the content elements of the default language. The translated elements are never indexed, so the frontend search finds nothing for them.',
                    'This worked in 12.4 and broke with the rewrite of the indexer in 13.0.',
                ],
                'steps' => [
                    'Create a page with a translation and set the fallback type to "fallback".',
                    'Add a text element in the translation only.',
                    'Run the indexer and search for a word of the translated element.',
                ],
                'expected' => 'The page is found.',
                'actual' => 'The search returns no result.',
                'facts' => [
                    ['label' => 'Assigned to', 'person' => 'Mira Svensson'],
                    ['label' => 'Author', 'person' => 'Lukas Berger'],
                    ['label' => 'Priority', 'value' => 'Should have'],
                    ['label' => 'Category', 'value' => 'Indexed Search'],
                    ['label' => 'Target version', 'value' => 'main'],
                    ['label' => 'TYPO3 version', 'value' => '13.4'],
                    ['label' => 'PHP version', 'value' => '8.3'],
                    ['label' => 'Complexity', 'value' => 'Normal'],
                ],
                'tags' => ['language', 'fallback', 'indexer'],
            ],
            'changes' => [
                [
                    'number' => 91234,
                    'subject' => '[BUGFIX] Index translated content elements in fallback mode',
                    'relation' => 'Resolves this issue',
                    'owner' => 'Mira Svensson',
                    'target' => 'main',
                    'releases' => '13.4, 12.4',
                    'votes' => [['label' => 'CR +1', 'tone' => 'success', 'solid' => false], ['label' => 'V +2', 'tone' => 'success', 'solid' => true]],
                    'state' => ['label' => 'Ready', 'tone' => 'info'],
                    'updated' => '5 hours ago',
                ],
                [
                    'number' => 90871,
                    'subject' => '[TASK] Rework the language handling of the indexer',
                    'relation' => 'Related to this issue',
                    'owner' => 'Tomas Novak',
                    'target' => '13.4',
                    'releases' => '',
                    'votes' => [['label' => 'CR 0', 'tone' => 'neutral', 'solid' => false], ['label' => 'V 0', 'tone' => 'neutral', 'solid' => false]],
                    'state' => ['label' => 'Abandoned', 'tone' => 'neutral'],
                    'updated' => '2 months ago',
                ],
            ],
            'unknownChanges' => [90555],
            'subtasks' => [
                ['id' => 105440, 'subject' => 'Add a functional test for the fallback indexing', 'tracker' => ['label' => 'Task', 'tag' => 'task'], 'status' => ['label' => 'New', 'tone' => 'danger'], 'author' => 'Jane Doe', 'created' => 'yesterday'],
            ],
            'related' => [
                ['id' => 104201, 'subject' => 'Search plugin ignores the language of the site', 'relation' => 'Related to', 'tracker' => ['label' => 'Bug', 'tag' => 'bug'], 'status' => ['label' => 'Resolved', 'tone' => 'success'], 'author' => 'Anna Keller', 'created' => '4 months ago'],
            ],
            'files' => [
                ['name' => 'fallback-pagetree.png', 'size' => '84 KB', 'author' => 'Lukas Berger', 'created' => '3 weeks ago'],
            ],
            'historyEarlier' => 3,
            'history' => [
                [
                    'author' => 'Lukas Berger', 'event' => 'created the issue', 'time' => '3 weeks ago', 'changes' => [], 'comment' => null,
                ],
                [
                    'author' => 'Jane Doe', 'event' => 'commented and changed', 'time' => '3 weeks ago',
                    'changes' => [['field' => 'Status', 'from' => 'New', 'to' => 'Accepted'], ['field' => 'Category', 'from' => null, 'to' => 'Indexed Search']],
                    'comment' => 'Confirmed on a clean 13.4 installation. The query for the content elements ignores the language overlay.',
                ],
                [
                    'author' => 'Mira Svensson', 'event' => 'changed', 'time' => '9 days ago',
                    'changes' => [['field' => 'Assignee', 'from' => null, 'to' => 'Mira Svensson'], ['field' => 'Status', 'from' => 'Accepted', 'to' => 'In Progress']],
                    'comment' => null,
                ],
                [
                    'author' => 'Gerrit', 'event' => 'pushed patch set 1 for main to', 'time' => '8 days ago', 'changeNumber' => 91234,
                    'changes' => [], 'comment' => null, 'bot' => true,
                ],
                [
                    'author' => 'Tomas Novak', 'event' => 'commented', 'time' => '2 hours ago', 'changes' => [],
                    'comment' => 'I tested the patch with three languages and it works. Please add a test for the case without a translation.',
                ],
            ],
        ];
    }
}
