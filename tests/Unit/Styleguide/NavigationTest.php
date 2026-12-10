<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Styleguide;

use PHPUnit\Framework\TestCase;
use T3G\Bundle\TemplateBundle\Styleguide\Navigation;

class NavigationTest extends TestCase
{
    public function testSectionsContainEveryPageOnce(): void
    {
        $keys = [];
        foreach (Navigation::getSections() as $groups) {
            foreach ($groups as $entries) {
                foreach ($entries as $entry) {
                    $keys[] = $entry['route'] . ':' . $entry['key'];
                }
            }
        }
        $expected = array_map(
            static fn (array $entry): string => $entry['route'] . ':' . $entry['key'],
            Navigation::getEntries()
        );

        self::assertSame($expected, $keys);
    }

    public function testExamplesAreGroupedByApplication(): void
    {
        $sections = Navigation::getSections();

        self::assertSame(['Basics', 'Feedback', 'Cards', 'Data', 'site-typo3', 'Examples'], array_keys($sections));
        self::assertArrayHasKey('Forger', $sections['Examples']);
    }
}
