<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class BadgeImageDataProvider implements DemoDataProviderInterface
{
    private const array LEVELS = [
        'bronze' => 'Bronze',
        'silver' => 'Silver',
        'gold' => 'Gold',
        'platinum' => 'Platinum',
    ];

    public static function getKey(): string
    {
        return 'badgeimage';
    }

    public function getData(): array
    {
        $memberships = [
            'regular' => ['label' => 'Regular', 'badges' => self::LEVELS + [
                'community' => 'Community',
                'honorary_member' => 'Honorary member',
                'honorary_president' => 'Honorary president',
            ]],
            'academic' => ['label' => 'Academic', 'badges' => self::LEVELS],
            'ecommerce' => ['label' => 'E-commerce', 'badges' => self::LEVELS],
            'industry' => ['label' => 'Industry', 'badges' => self::LEVELS],
            'ngo' => ['label' => 'NGO', 'badges' => self::LEVELS],
            'public-sector' => ['label' => 'Public sector', 'badges' => self::LEVELS],
        ];

        return [
            'certifications' => [
                'tcce' => 'TYPO3 CMS Certified Editor',
                'tcci' => 'TYPO3 CMS Certified Integrator',
                'tccd' => 'TYPO3 CMS Certified Developer',
                'tccc' => 'TYPO3 CMS Certified Consultant',
            ],
            'memberships' => $memberships,
            'membership' => [
                ['type' => 'regular', 'level' => 'gold', 'title' => 'Gold membership', 'meta' => 'Paid until 31 Dec 2026', 'status' => ['label' => 'Active', 'tone' => 'success'], 'active' => true],
                ['type' => 'industry', 'level' => 'silver', 'title' => 'Industry silver membership', 'meta' => 'Due since 1 Jan 2026', 'status' => ['label' => 'Unpaid', 'tone' => 'danger'], 'active' => false],
                ['type' => 'regular', 'level' => 'community', 'title' => 'Community membership', 'meta' => null, 'status' => ['label' => 'Active', 'tone' => 'success'], 'active' => true],
            ],
        ];
    }
}
