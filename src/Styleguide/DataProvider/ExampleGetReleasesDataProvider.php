<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetReleasesDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/get-releases';
    }

    public function getData(): array
    {
        return [
            'current' => ['major' => 9, 'title' => 'TYPO3 9', 'subtitle' => 'Aut commodi quos quas enim accusantium.[SUBTITLE]'],
            'activeVersions' => [
                ['version' => 10, 'title' => 'TYPO3 10'],
                ['version' => 9, 'title' => 'TYPO3 9'],
                ['version' => 8, 'title' => 'TYPO3 8'],
                ['version' => '6.2', 'title' => 'TYPO3 6.2'],
            ],
            'releases' => [
                ['version' => '9.5.10', 'date' => '04.11.2028', 'type' => 'security'],
                ['version' => '9.5.5', 'date' => '04.08.2027', 'type' => 'regular'],
                ['version' => '9.5.0', 'date' => '04.05.2026', 'type' => 'security'],
                ['version' => '9.3.2', 'date' => '04.11.2026', 'type' => 'development'],
                ['version' => '9.2.8', 'date' => '04.05.2028', 'type' => 'regular'],
                ['version' => '9.2.3', 'date' => '04.02.2027', 'type' => 'security'],
                ['version' => '9.1.6', 'date' => '04.11.2027', 'type' => 'development'],
                ['version' => '9.1.4', 'date' => '04.05.2027', 'type' => 'development'],
                ['version' => '9.1.1', 'date' => '04.08.2026', 'type' => 'development'],
                ['version' => '9.0.11', 'date' => '04.02.2029', 'type' => 'security'],
                ['version' => '9.0.9', 'date' => '04.08.2028', 'type' => 'development'],
                ['version' => '9.0.7', 'date' => '04.02.2028', 'type' => 'regular'],
            ],
        ];
    }
}
