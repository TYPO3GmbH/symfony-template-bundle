<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class DetailDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'detail';
    }

    public function getData(): array
    {
        return [
            'item' => [
                'id' => 91089,
                'title' => 'Edit single field of multiple rows forces unneeded reload in list view',
                'tracker' => ['label' => 'Bug', 'tag' => 'bug'],
                'status' => ['label' => 'Under Review', 'tone' => 'info'],
                'author' => 'Jörg Velletti',
                'created' => '6 years ago',
                'updated' => '10 days ago',
                'sections' => [
                    [
                        'title' => 'Description',
                        'text' => [
                            'Create a content element with translations, switch to the list view and edit one field of all of them.',
                            'The popup asks for a refresh, although no other field of the record is visible.',
                        ],
                    ],
                    ['title' => 'Subtasks', 'count' => 0, 'text' => []],
                ],
                'facts' => [
                    ['label' => 'Priority', 'value' => 'Should have'],
                    ['label' => 'Category', 'value' => 'Backend User Interface'],
                    ['label' => 'Target version', 'value' => '14.3', 'note' => 'planned'],
                ],
                'tags' => ['tca', 'list-view'],
            ],
            'change' => [
                'id' => 91042,
                'title' => 'Avoid a reload when one field of several rows is edited',
                'branch' => '13.4',
                'status' => ['label' => 'Needs review', 'tone' => 'warning'],
                'owner' => 'Jörg Velletti',
                'updated' => '2 hours ago',
                'conflict' => ['file' => 'RecordListController.php', 'branch' => 'main'],
                'unresolved' => 1,
                'chain' => [
                    ['id' => 91040, 'title' => 'Move the check of the visible fields into a service', 'status' => ['label' => 'Merged', 'tone' => 'success']],
                    ['id' => 91042, 'title' => 'Avoid a reload when one field of several rows is edited', 'status' => ['label' => 'Needs review', 'tone' => 'warning']],
                ],
                'comments' => [
                    ['id' => 'c1', 'author' => 'Lina Wolf', 'time' => 'yesterday', 'file' => 'RecordListController.php:212', 'text' => "Does this also cover the inline editing of a single row?\nIt took the same path before.", 'open' => true],
                    ['id' => 'c2', 'author' => 'Jörg Velletti', 'time' => '2 hours ago', 'text' => 'Rebased onto the service, the tests pass again.', 'open' => false],
                ],
            ],
            'expenses' => [
                'rows' => [
                    ['id' => 1, 'icon' => 'actions-receipt', 'title' => 'Train ticket Düsseldorf – Berlin', 'date' => '12 Nov 2026', 'amount' => '89.90 EUR', 'eur' => '89.90'],
                    ['id' => 2, 'icon' => 'actions-receipt', 'title' => 'Hotel, two nights', 'date' => '13 Nov 2026', 'amount' => '240.00 EUR', 'eur' => '240.00'],
                ],
                'total' => '329.90',
                'note' => 'Amounts in other currencies are converted at the rate of the European Central Bank on the day of the expense.',
            ],
        ];
    }
}
