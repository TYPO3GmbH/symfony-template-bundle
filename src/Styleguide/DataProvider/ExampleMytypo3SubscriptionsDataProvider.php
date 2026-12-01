<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMytypo3SubscriptionsDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mytypo3-subscriptions';
    }

    public function getData(): array
    {
        return [
            'groups' => [
                [
                    'title' => 'Membership',
                    'footerLink' => 'Manage membership payment information',
                    'entries' => [
                        ['name' => 'Association Membership, Regular', 'note' => 'Will automatically renew on: 14 Jul 2027', 'usedFor' => null, 'status' => ['active', 'success', 'Active'], 'cents' => 99000, 'interval' => 'year', 'cancel' => true],
                    ],
                ],
                [
                    'title' => 'Certification',
                    'footerLink' => null,
                    'entries' => [
                        ['name' => 'Certification Bundle', 'note' => 'Will expire on: 31 Dec 2026', 'usedFor' => null, 'status' => ['cancel_in_progress', 'warning', 'Cancellation in progress'], 'cents' => 4900, 'interval' => 'month', 'cancel' => false],
                    ],
                ],
                [
                    'title' => 'TYPO3 Suite',
                    'footerLink' => null,
                    'entries' => [
                        ['name' => 'Suite Pro', 'note' => 'Will automatically renew on: 02 Jan 2027', 'usedFor' => 'example-shop.test', 'status' => ['active', 'success', 'Active'], 'cents' => 2900, 'interval' => 'month', 'cancel' => true],
                        ['name' => 'Suite Basic', 'note' => 'Will automatically renew on: 15 Dec 2026', 'usedFor' => 'blog.example.test', 'status' => ['past_due', 'danger', 'Past due'], 'cents' => 900, 'interval' => 'month', 'cancel' => false],
                    ],
                ],
                [
                    'title' => 'ELTS',
                    'footerLink' => null,
                    'elts' => true,
                    'entries' => [
                        ['name' => 'ELTS 10.4', 'note' => 'Paid until: 30 Apr 2027', 'usedFor' => 'intranet.example.test', 'status' => ['active', 'success', 'Active'], 'cents' => null, 'interval' => null, 'cancel' => false],
                    ],
                ],
            ],
        ];
    }
}
