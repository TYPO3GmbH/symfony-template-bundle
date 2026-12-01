<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMytypo3DashboardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mytypo3-dashboard';
    }

    public function getData(): array
    {
        return [
            'account' => [
                'name' => 'Jane Doe',
                'username' => 'jane.doe',
                'text' => 'Welcome to your profile. Here you can manage your personal data, connect to Slack or Discord and manage your addresses.',
            ],
            'orders' => [
                ['date' => '28 Nov 2026, 14:12', 'number' => 'STR-2026-10482', 'cents' => 29900, 'items' => 1],
                ['date' => '03 Nov 2026, 09:40', 'number' => 'Y-883214', 'cents' => 14250, 'items' => 3],
                ['date' => '17 Oct 2026, 18:05', 'number' => 'STR-2026-10077', 'cents' => 9900, 'items' => 1],
            ],
            'moreOrders' => 4,
            'membership' => [
                'badge' => 'bundles/template/images/badges/memberships/regular/gold.svg',
                'label' => 'Regular membership, Gold',
                'unpaid' => false,
            ],
            'certificates' => [
                ['title' => 'TYPO3 CMS Certified Integrator', 'badge' => 'tcci', 'meta' => '12 Mar 2026 - 12 Mar 2028', 'active' => true],
                ['title' => 'TYPO3 CMS Certified Editor', 'badge' => 'tcce', 'meta' => 'Expired 30 Jun 2025', 'active' => false],
                ['title' => 'TYPO3 CMS Certified Developer', 'badge' => 'tccd', 'meta' => null, 'active' => false],
                ['title' => 'TYPO3 CMS Certified Consultant', 'badge' => 'tccc', 'meta' => null, 'active' => false],
            ],
            'articles' => [
                ['date' => '27 Nov 2026', 'title' => 'TYPO3 14.0 LTS is released', 'external' => false],
                ['date' => '19 Nov 2026', 'title' => 'Security Bulletin: Multiple vulnerabilities in third-party extensions', 'external' => false],
                ['date' => '11 Nov 2026', 'title' => 'Community Sprint recap: what we merged in November', 'external' => true],
            ],
            'organizations' => ['TYPO3 GmbH', 'TYPO3 Association', 'Example Agency GmbH'],
            'offers' => [
                ['number' => 'OF-2026-0142', 'validUntil' => '31.12.2026', 'cents' => 119000, 'items' => 5],
                ['number' => 'OF-2026-0139', 'validUntil' => '15.12.2026', 'cents' => 29900, 'items' => 1],
            ],
            'events' => [
                ['title' => 'TYPO3 Developer Days 2027', 'address' => "Messe Karlsruhe\nFestplatz 9, 76137 Karlsruhe", 'date' => '12 Aug 2027', 'booked' => 18, 'seats' => 40],
                ['title' => 'TYPO3 Camp Munich', 'address' => "Werk1\nAtelierstraße 29, 81671 München", 'date' => '24 Apr 2027', 'booked' => 7, 'seats' => 20],
            ],
            'suite' => [
                'subline' => 'Unlock What’s Next in TYPO3',
                'text' => 'Early access to selected TYPO3 features and extensions. Including support and CRA manufacturer responsibility by the TYPO3 Company. Available through official TYPO3 Partners.',
                'link' => 'Discover TYPO3 Suite',
            ],
            'certificationBundle' => ['price' => '€840.00'],
            'connectedServices' => [
                'slack' => null,
                'discord' => ['name' => 'Jane Doe', 'username' => 'jane.doe'],
            ],
            'products' => [
                ['name' => 'TYPO3 Mock Exam', 'subtitle' => 'Practice for your certification', 'cents' => 4900, 'image' => true],
                ['name' => 'TYPO3 Developer Days 2027', 'subtitle' => 'Early bird ticket, three days', 'cents' => 39900, 'image' => true],
                ['name' => 'TYPO3 Project Review', 'subtitle' => 'One day with a core developer', 'cents' => 120000, 'image' => false],
            ],
            'addresses' => ['Office Hamburg', 'Home office', 'Invoicing Berlin'],
        ];
    }
}
