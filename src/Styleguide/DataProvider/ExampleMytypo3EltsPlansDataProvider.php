<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMytypo3EltsPlansDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mytypo3-elts-plans';
    }

    public function getData(): array
    {
        return [
            'expendables' => 1,
            'filter' => ['placeholder' => 'Search plans', 'versions' => ['All versions', '10.4', '9.5', '8.7']],
            'plans' => [
                [
                    'title' => 'ELTS 10.4 - Professional',
                    'manage' => true,
                    'alert' => null,
                    'runtimes' => [
                        ['from' => '01 May 2026', 'to' => '30 Apr 2027', 'order' => 'STR-2026-6310', 'status' => ['Active', 'success'], 'past' => false],
                        ['from' => '01 May 2025', 'to' => '30 Apr 2026', 'order' => 'STR-2025-5921', 'status' => ['Expired', 'neutral'], 'past' => true],
                    ],
                    'licenses' => 5,
                    'instances' => [
                        ['name' => 'intranet.example.test', 'contacts' => 'Mira Svensson, Aiko Tanaka'],
                        ['name' => 'shop.example.test', 'contacts' => 'Noor Haddad'],
                        ['name' => 'staging.example.test', 'contacts' => 'Lukas Berger'],
                    ],
                    'totalInstances' => 3,
                ],
                [
                    'title' => 'ELTS 9.5 - Starter',
                    'manage' => true,
                    'alert' => ['warning', 'Your plan will expire on 12 Dec 2026.', 'Ensure to resubscribe to avoid losing access.'],
                    'runtimes' => [
                        ['from' => '13 Dec 2025', 'to' => '12 Dec 2026', 'order' => 'STR-2025-9040', 'status' => ['Active', 'success'], 'past' => false],
                    ],
                    'licenses' => 7,
                    'instances' => [
                        ['name' => 'a.example.test', 'contacts' => 'Tomás Rivera'],
                        ['name' => 'b.example.test', 'contacts' => 'Tomás Rivera'],
                        ['name' => 'c.example.test', 'contacts' => 'Aiko Tanaka'],
                        ['name' => 'd.example.test', 'contacts' => 'Aiko Tanaka'],
                        ['name' => 'e.example.test', 'contacts' => 'Mira Svensson'],
                    ],
                    'totalInstances' => 7,
                ],
                [
                    'title' => 'ELTS 8.7 - Starter',
                    'manage' => false,
                    'alert' => ['danger', 'Your plan has expired on 31 Oct 2026.', 'This version is no longer supported.'],
                    'runtimes' => [
                        ['from' => '01 Nov 2025', 'to' => '31 Oct 2026', 'order' => 'STR-2025-9877', 'status' => ['Expired', 'neutral'], 'past' => true],
                    ],
                    'licenses' => 1,
                    'instances' => [],
                    'totalInstances' => 0,
                ],
            ],
        ];
    }
}
