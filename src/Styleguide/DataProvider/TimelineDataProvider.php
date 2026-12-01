<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TimelineDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'timeline';
    }

    public function getData(): array
    {
        return [
            'releases' => [
                'months' => ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
                'versions' => [
                    ['version' => '13.4', 'releases' => [
                        ['type' => 'patch', 'elts' => false, 'security' => false, 'position' => 3.56, 'title' => '13.4.9, Patch, Jan 14, 2026'],
                        ['type' => 'patch', 'elts' => false, 'security' => true, 'position' => 38.63, 'title' => '13.4.12, Patch, May 20, 2026, with security fixes'],
                        ['type' => 'patch', 'elts' => false, 'security' => true, 'position' => 51.78, 'title' => '13.4.13, Patch, Jul 8, 2026, with security fixes'],
                    ]],
                    ['version' => '14.0', 'releases' => [
                        ['type' => 'sprint', 'elts' => false, 'security' => false, 'position' => 30.14, 'title' => '14.0.0, Sprint, Apr 21, 2026'],
                        ['type' => 'patch', 'elts' => false, 'security' => true, 'position' => 72.6, 'title' => '14.0.3, Patch, Sep 23, 2026, with security fixes'],
                    ]],
                    ['version' => '11.5', 'releases' => [
                        ['type' => 'patch', 'elts' => true, 'security' => false, 'position' => 9.32, 'title' => '11.5.43, ELTS, Feb 4, 2026'],
                        ['type' => 'patch', 'elts' => true, 'security' => true, 'position' => 86.03, 'title' => '11.5.46, ELTS, Nov 12, 2026, with security fixes'],
                    ]],
                ],
            ],
            'steps' => [
                ['type' => 'success', 'createdAt' => 'Dec 1, 2026, 10:42', 'user' => 'Jane Doe', 'title' => 'Reimbursement marked as paid', 'text' => 'This reimbursement was marked as paid by the owner'],
                ['type' => 'success', 'createdAt' => 'Nov 28, 2026, 16:05', 'user' => 'Lukas Berger', 'title' => 'Reimbursement approved', 'text' => 'This reimbursement was approved'],
                ['type' => 'warning', 'createdAt' => 'Nov 27, 2026, 09:13', 'user' => 'Lukas Berger', 'title' => 'Reimbursement return for re-review', 'text' => 'The budget owner has returned this reimbursement to you for re-review with the reason: The receipt of the hotel is missing.'],
                ['type' => 'info', 'createdAt' => 'Nov 26, 2026, 14:30', 'user' => 'Jane Doe', 'title' => 'Expense added', 'text' => 'The expense "Hotel Berlin" was added'],
                ['type' => 'danger', 'createdAt' => 'Nov 25, 2026, 11:02', 'user' => 'Mira Svensson', 'title' => 'Reimbursement declined', 'text' => 'This reimbursement was declined for the following reason: Travel costs are covered by the event.'],
                ['type' => 'info', 'createdAt' => 'Nov 24, 2026, 08:55', 'user' => 'Jane Doe', 'title' => 'Reimbursement created', 'text' => 'The reimbursement was created'],
            ],
            'earlier' => [
                ['author' => 'Georg Ringer', 'event' => 'changed', 'time' => '6 years ago', 'changes' => [['field' => 'Target version', 'from' => null, 'to' => '9.5']]],
                ['author' => 'Anna Schmidt', 'event' => 'changed', 'time' => '5 years ago', 'changes' => [['field' => 'Priority', 'from' => 'Must have', 'to' => 'Should have']]],
            ],
            'entries' => [
                ['author' => 'Anna Schmidt', 'event' => 'commented', 'time' => '3 months ago', 'changes' => [], 'comment' => 'I can reproduce this with the latest main.', 'open' => false, 'minor' => false],
                ['author' => 'Build Bot', 'event' => 'ran the tests', 'time' => '3 months ago', 'changes' => [], 'comment' => null, 'open' => false, 'minor' => true],
                ['author' => 'Benjamin Kott', 'event' => 'commented', 'time' => '2 months ago', 'changes' => [], 'comment' => 'Still open: the refresh should only ask when another field depends on the value.', 'open' => true, 'minor' => false],
                ['author' => 'Build Bot', 'event' => 'ran the tests', 'time' => '2 months ago', 'changes' => [], 'comment' => null, 'open' => false, 'minor' => true],
                [
                    'author' => 'Georg Ringer', 'event' => 'commented and changed', 'time' => '10 days ago',
                    'changes' => [['field' => 'Status', 'from' => 'Under Review', 'to' => 'Closed']],
                    'comment' => 'Might be solved with #111338, therefore closing it here.', 'open' => false, 'minor' => false,
                ],
            ],
        ];
    }
}
