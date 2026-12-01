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
                'id' => 91089,
                'subject' => 'Edit single Field of multiple rows forces unneeded Reload in list view',
                'tracker' => ['label' => 'Bug', 'tag' => 'bug'],
                'status' => ['label' => 'Closed', 'tone' => 'dark'],
                'author' => 'Jörg Velletti',
                'created' => '6 years ago',
                'updated' => '10 days ago',
                'description' => [
                    ['Steps to reproduce:', 'This behavior is the same in all Versions since at least V6'],
                    ['Create a normal Content element cType – “Text and Media” . create translation to some language ( de / it / fr .. )', 'switch to list view and activate : show only tt content elements'],
                    ['add “cType” to listed field list. Click on top of the list of Field “cTYPE” to edit alle translations.', 'change cTypefrom Standard to “Headline” or anything else ..'],
                    ['As TCA of this field is configured with onChange=“reload” i get a popup with the question:', '“Refresh Required“', 'This change will affect which fields are available in the form. Would you like to save now in order to refresh the display?'],
                    ['As in List Mode there ARE no other fields of that data record visible, this is a “useless” popup.'],
                    ['a very annoying UI issue if you did change the ctype with 16 translations, of 12 Pages …'],
                ],
                'facts' => [
                    ['label' => 'Author', 'person' => 'Jörg Velletti'],
                    ['label' => 'Priority', 'value' => 'Should have'],
                    ['label' => 'Category', 'value' => 'Backend User Interface'],
                    ['label' => 'TYPO3 version', 'value' => '8'],
                    ['label' => 'PHP version', 'value' => '7.3'],
                ],
                'tags' => ['tca'],
            ],
            'changes' => [
                [
                    'number' => 97304,
                    'subject' => '[WIP][BUGFIX] Render the record form from unsaved values',
                    'relation' => 'Linked in a comment',
                    'owner' => 'Benjamin Kott',
                    'target' => 'main',
                    'releases' => '14.3',
                    'size' => ['label' => 'Impossible', 'tone' => 'dark', 'solid' => true],
                    'added' => '26327',
                    'removed' => '696',
                    'votes' => [['label' => 'CR 0', 'tone' => 'neutral', 'solid' => false], ['label' => 'V -1', 'tone' => 'danger', 'solid' => false]],
                    'states' => [['label' => 'Work in progress', 'tone' => 'warning'], ['label' => 'Merge conflict', 'tone' => 'danger']],
                    'updated' => '10 days ago',
                ],
            ],
            'unknownChanges' => [],
            'subtasks' => [],
            'related' => [],
            'files' => [],
            'historyEarlier' => [
                ['author' => 'Georg Ringer', 'event' => 'changed', 'time' => '6 years ago', 'changes' => [['field' => 'target version', 'from' => null, 'to' => null]], 'comment' => null],
            ],
            'history' => [
                ['author' => 'Gerrit', 'event' => 'pushed patch set 1 for main to', 'changeNumber' => 97304, 'time' => '3 months ago', 'changes' => [], 'comment' => null, 'minor' => true],
                ['author' => 'Gerrit', 'event' => 'pushed patch set 2 for main to', 'changeNumber' => 97304, 'time' => '2 months ago', 'changes' => [], 'comment' => null, 'minor' => true],
                [
                    'author' => 'Georg Ringer', 'event' => 'commented and changed', 'time' => '10 days ago',
                    'changes' => [['field' => 'status', 'from' => 'Under Review', 'to' => 'Closed']],
                    'comment' => 'might be solved with #111338 – therefore closing it here',
                ],
            ],
        ];
    }
}
