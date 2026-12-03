<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Styleguide\DataProvider;

use PHPUnit\Framework\TestCase;
use T3G\Bundle\TemplateBundle\Styleguide\DataProvider\FormDataProvider;

class FormDataProviderTest extends TestCase
{
    public function testSearchFindsTheOrganizationsWhoseLabelHoldsTheWords(): void
    {
        $labels = array_column((new FormDataProvider())->searchOrganizations('typo3'), 'label');

        self::assertSame(['TYPO3 GmbH - info@typo3.com - DE815428935', 'TYPO3 Association - info@typo3.org - CHE-113.937.627'], $labels);
    }

    public function testSearchNeedsThreeLetters(): void
    {
        self::assertSame([], (new FormDataProvider())->searchOrganizations('ty'));
    }

    public function testRemoteDatalistsSearchTheStyleguideOnlyWithARouter(): void
    {
        $fields = (new FormDataProvider())->getData()['bundleTypes'];
        $remote = array_filter($fields, static fn (array $field): bool => 'RemoteDatalist' === $field['type']);

        self::assertNotEmpty($remote);
        foreach ($remote as $field) {
            self::assertSame('#', $field['options']['source_url']);
        }
    }
}
