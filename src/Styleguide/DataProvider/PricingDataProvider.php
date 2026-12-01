<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class PricingDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'pricing';
    }

    public function getData(): array
    {
        return [
            'products' => [
                ['title' => 'TYPO3 Extension Pro', 'subtitle' => 'For agencies', 'text' => 'Priority support, early access to security fixes and a private extension repository for all your customer projects.', 'setup' => 100, 'price' => 125, 'interval' => 'per year', 'active' => false],
                ['title' => 'TYPO3 Extension Basic', 'subtitle' => 'Current plan', 'text' => 'Community support and access to all public extension updates.', 'setup' => null, 'price' => 49, 'interval' => 'per year', 'active' => true],
                ['title' => 'TYPO3 Extension Enterprise', 'subtitle' => 'For large projects', 'text' => 'Dedicated contact person, SLA based support and long-term maintenance for TYPO3 12.4 and 13.4.', 'setup' => 250, 'price' => 480, 'interval' => 'per year', 'active' => false],
            ],
            'memberships' => [
                ['name' => 'TYPO3 Association Community Membership', 'type' => 'regular', 'level' => 'community', 'subtitle' => 'The No-Frills Membership', 'description' => 'Membership should not be limited by the personal economic situation or exchange rates. It should be the member’s engagement for the CMS that counts.', 'setup' => '€10.00', 'price' => '€10.00', 'interval' => 'year', 'subscribed' => true],
                ['name' => 'TYPO3 Association Bronze Membership', 'type' => 'regular', 'level' => 'bronze', 'subtitle' => 'For Freelancers', 'description' => 'The Bronze membership is the option for freelancers offering TYPO3 services to customers or individuals using TYPO3 regularly.', 'setup' => '€100.00', 'price' => '€137.50', 'interval' => 'year', 'subscribed' => false],
            ],
            'options' => [
                ['setup' => 100, 'price' => 125, 'interval' => 'per year', 'label' => 'Pro', 'current' => false, 'muted' => false, 'checked' => true],
                ['setup' => null, 'price' => 49, 'interval' => 'per year', 'label' => 'Basic', 'current' => true, 'muted' => false, 'checked' => false],
                ['setup' => null, 'price' => 480, 'interval' => 'per year', 'label' => 'Enterprise (not available)', 'current' => false, 'muted' => true, 'checked' => false],
            ],
        ];
    }
}
