<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Twig\Extension;

use PHPUnit\Framework\TestCase;
use T3G\Bundle\TemplateBundle\Twig\Extension\StyleguideExtension;

class StyleguideExtensionTest extends TestCase
{
    public function testKeyIsTheNameWithoutItsLastPart(): void
    {
        self::assertSame('chip', StyleguideExtension::getKey('chip/filter'));
        self::assertSame('example/dashboard', StyleguideExtension::getKey('example/dashboard/page'));
        self::assertSame('chip', StyleguideExtension::getKey('chip'));
    }

    public function testFormatCodeRemovesTheSharedIndentationAndBlankLines(): void
    {
        $code = "\n\n        <div>\n\n\n            <span>a</span>   \n        </div>\n\n";

        self::assertSame("<div>\n\n    <span>a</span>\n</div>", StyleguideExtension::formatCode($code));
    }
}
