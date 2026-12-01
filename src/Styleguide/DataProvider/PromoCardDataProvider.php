<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class PromoCardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'promocard';
    }

    public function getData(): array
    {
        return [
            'promo' => [
                'eyebrow' => 'Certification Bundle',
                'title' => 'Get certified at your own pace',
                'subline' => 'Three online exams, valid for a year',
                'text' => 'Take the integrator, developer and editor exams online whenever you are ready, and retake one if you need to.',
                'action' => 'See the bundle',
                'secondary' => 'Compare exams',
            ],
            'tones' => [
                ['tone' => 'dark', 'eyebrow' => 'Analytics', 'title' => 'See how your site is used'],
                ['tone' => 'info', 'eyebrow' => 'TYPO3 Suite', 'title' => 'Everything for your projects'],
            ],
        ];
    }
}
