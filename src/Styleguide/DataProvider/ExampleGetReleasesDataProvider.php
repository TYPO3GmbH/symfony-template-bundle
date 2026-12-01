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
        $releases = [];
        $rows = [
            [37, '2026-10-14', 'regular'], [36, '2026-08-26', 'security'], [35, '2026-07-08', 'regular'],
            [34, '2026-05-20', 'regular'], [33, '2026-04-14', 'security'], [32, '2026-03-04', 'regular'],
            [31, '2026-01-21', 'regular'], [30, '2025-12-09', 'security'], [29, '2025-10-29', 'regular'],
            [28, '2025-09-17', 'regular'], [27, '2025-08-05', 'security'], [26, '2025-06-25', 'regular'],
        ];
        foreach ($rows as [$patch, $date, $type]) {
            $releases[] = ['version' => '12.4.' . $patch, 'date' => $date, 'type' => $type];
        }

        return [
            'current' => ['major' => 12, 'title' => 'TYPO3 12 LTS', 'subtitle' => 'Long term support until April 2026, extended support (ELTS) until April 2029'],
            'activeVersions' => [
                ['version' => 14, 'title' => 'TYPO3 14 LTS'],
                ['version' => 13, 'title' => 'TYPO3 13 LTS'],
                ['version' => 12, 'title' => 'TYPO3 12 LTS'],
                ['version' => 11, 'title' => 'TYPO3 11 ELTS'],
            ],
            'releases' => $releases,
        ];
    }
}
