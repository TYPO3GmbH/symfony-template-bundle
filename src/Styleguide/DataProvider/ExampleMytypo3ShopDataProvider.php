<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMytypo3ShopDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mytypo3-shop';
    }

    public function getData(): array
    {
        return [
            'products' => [
                ['name' => 'TYPO3 Certification Exam', 'subtitle' => 'TCCI, TCCE, TCCD, TCCC', 'text' => 'Prove your TYPO3 expertise with an official online exam, valid for two years.', 'cents' => 29900],
                ['name' => 'Certification Bundle', 'subtitle' => 'All certifications. One purchase.', 'text' => 'All TCCx certifications per person, including mock exams and multiple attempts.', 'cents' => 79900],
                ['name' => 'TYPO3 Conference Ticket', 'subtitle' => 'Two days in Dortmund', 'text' => 'Talks, workshops and the community evening for one attendee.', 'cents' => 24900],
                ['name' => 'ELTS Instance', 'subtitle' => 'Extended long term support', 'text' => 'Security updates for one TYPO3 instance after the end of its regular support.', 'cents' => 9900],
                ['name' => 'TYPO3 Mug', 'subtitle' => 'Merchandise', 'text' => 'A ceramic mug in TYPO3 orange. Dishwasher safe.', 'cents' => 1500],
                ['name' => 'Sticker Pack', 'subtitle' => 'Merchandise', 'text' => 'Ten vinyl stickers for your laptop and your water bottle.', 'cents' => 800],
            ],
        ];
    }
}
