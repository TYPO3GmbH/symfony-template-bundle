<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class CertificationTileDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'certificationtile';
    }

    public function getData(): array
    {
        return [
            'certifications' => [
                ['image' => 'tcci', 'title' => 'TYPO3 CMS Certified Integrator', 'meta' => 'Valid until 12 Mar 2028', 'status' => ['label' => 'Active', 'tone' => 'success'], 'active' => true],
                ['image' => 'tccd', 'title' => 'TYPO3 CMS Certified Developer', 'meta' => 'Valid until 4 Sep 2027', 'status' => ['label' => 'Active', 'tone' => 'success'], 'active' => true],
                ['image' => 'tcce', 'title' => 'TYPO3 CMS Certified Editor', 'meta' => 'Expired on 30 Jun 2025', 'status' => ['label' => 'Expired', 'tone' => 'neutral'], 'active' => false],
                ['image' => 'tccc', 'title' => 'TYPO3 CMS Certified Consultant', 'meta' => null, 'status' => ['label' => 'Not taken', 'tone' => 'neutral'], 'active' => false],
            ],
        ];
    }
}
