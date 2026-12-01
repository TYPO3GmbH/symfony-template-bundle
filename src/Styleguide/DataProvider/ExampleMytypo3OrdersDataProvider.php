<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMytypo3OrdersDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mytypo3-orders';
    }

    public function getData(): array
    {
        return [
            'filter' => ['placeholder' => 'Order number or product', 'years' => ['2026', '2025', '2024']],
            'orders' => [
                ['date' => '28 Nov 2026, 14:12', 'number' => 'STR-2026-10482', 'link' => null, 'cents' => 29900, 'items' => [[1, 'TYPO3 Certification Exam TCCI']], 'invoices' => [['IN-2026-4411', '28 Nov 2026']]],
                ['date' => '03 Nov 2026, 09:40', 'number' => 'Y-883214', 'link' => '#', 'cents' => 14250, 'items' => [[3, 'TYPO3 Conference Ticket']], 'invoices' => [['883214', '03 Nov 2026']]],
                ['date' => '17 Oct 2026, 18:05', 'number' => 'STR-2026-10077', 'link' => null, 'cents' => 9900, 'items' => [[1, 'ELTS 11.5 - Instance']], 'invoices' => [['IN-2026-3902', '17 Oct 2026'], ['IN-2026-3902-C', '20 Oct 2026']]],
                ['date' => '02 Sep 2026, 11:21', 'number' => '2026-0915', 'link' => null, 'cents' => 4500, 'items' => [[1, 'TYPO3 Mug'], [2, 'TYPO3 Sticker Pack']], 'invoices' => []],
                ['date' => '14 Jul 2026, 16:48', 'number' => 'STR-2026-8120', 'link' => null, 'cents' => 99000, 'items' => [[1, 'Association Membership, Regular']], 'invoices' => [['IN-2026-2760', '14 Jul 2026']]],
            ],
            'total' => 23,
            'pages' => ['current' => 1, 'last' => 5],
        ];
    }
}
