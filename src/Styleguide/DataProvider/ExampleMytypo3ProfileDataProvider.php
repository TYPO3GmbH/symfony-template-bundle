<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMytypo3ProfileDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mytypo3-profile';
    }

    public function getData(): array
    {
        return [
            'profile' => [
                'username' => 'jane.doe',
                'name' => 'Jane Doe',
                'title' => 'Developer Advocate',
                'email' => 'jane.doe@example.com',
                'bio' => '<p>Jane is Developer Advocate at <strong>Example Agency</strong> and has built websites with <strong>TYPO3</strong> from small business sites to enterprise platforms. Since 2016 she maintains a site package that agencies use as the starting point for their projects, with the goal to show how to build websites efficiently with <strong>TYPO3</strong>.</p>',
                'membership' => [
                    'badge' => 'bundles/template/images/badges/memberships/regular/community.svg',
                    'label' => 'COMMUNITY membership badge',
                ],
            ],
            'contact' => [
                'slack' => ['id' => 'U0EXAMPLE', 'name' => 'jane.doe'],
                'discord' => ['id' => '100000000000000001', 'name' => 'jane.doe'],
            ],
            'links' => [
                ['type' => 'website', 'url' => 'https://www.example.com/jane-doe', 'value' => 'www.example.com/jane-doe', 'domain' => 'www.example.com', 'highlight' => true],
                ['type' => 'x', 'url' => 'https://x.com/janedoe', 'value' => 'janedoe', 'domain' => 'x.com', 'highlight' => false],
                ['type' => 'instagram', 'url' => 'https://www.instagram.com/janedoe', 'value' => 'janedoe', 'domain' => 'www.instagram.com', 'highlight' => false],
                ['type' => 'linkedin', 'url' => 'https://www.linkedin.com/in/janedoe', 'value' => 'janedoe', 'domain' => 'www.linkedin.com', 'highlight' => false],
                ['type' => 'github', 'url' => 'https://github.com/janedoe', 'value' => 'janedoe', 'domain' => 'github.com', 'highlight' => false],
                ['type' => 'youtube', 'url' => 'https://www.youtube.com/@janedoe', 'value' => 'janedoe', 'domain' => 'www.youtube.com', 'highlight' => false],
                ['type' => 'other', 'url' => 'https://www.example.org/wishlist/jane-doe', 'value' => 'www.example.org/wishlist/jane-doe', 'domain' => 'www.example.org', 'highlight' => false],
            ],
            'referenceDate' => '2026-12-01',
            'certifications' => [
                [
                    'type' => 'tcci',
                    'title' => 'TYPO3 CMS Certified Integrator',
                    'active' => true,
                    'validity' => ['start' => '2025-03-12', 'end' => '2028-03-12'],
                    'duration' => '4 years certified',
                    'history' => ['start' => '2021-03-12', 'end' => '2028-03-12'],
                    'periods' => [
                        ['start' => '2021-03-12', 'end' => '2024-03-12', 'active' => true],
                        ['start' => '2024-03-12', 'end' => '2025-03-12', 'active' => false],
                        ['start' => '2025-03-12', 'end' => '2028-03-12', 'active' => true],
                    ],
                ],
                [
                    'type' => 'tcce',
                    'title' => 'TYPO3 CMS Certified Editor',
                    'active' => false,
                    'validity' => null,
                    'duration' => '2 years certified',
                    'history' => ['start' => '2022-06-30', 'end' => '2026-12-01'],
                    'periods' => [
                        ['start' => '2022-06-30', 'end' => '2024-06-29', 'active' => true],
                        ['start' => '2024-06-29', 'end' => '2026-12-01', 'active' => false],
                    ],
                ],
            ],
        ];
    }
}
