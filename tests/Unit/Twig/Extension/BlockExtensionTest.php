<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Twig\Extension;

use PHPUnit\Framework\TestCase;
use T3G\Bundle\TemplateBundle\Twig\Extension\BlockExtension;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

class BlockExtensionTest extends TestCase
{
    public function testFrameShowsTheGradientOfItsColorOnlyWhenAsked(): void
    {
        $environment = new Environment(new ArrayLoader([
            '@Template/extension/block/frame.html.twig' => '{{ classesOuter }}',
        ]));
        $extension = new BlockExtension();

        $plain = $extension->frameFunction($environment, '', ['color' => 'white']);
        $gradient = $extension->frameFunction($environment, '', ['color' => 'white', 'gradient' => true]);

        self::assertStringContainsString('frame-background-white', $plain);
        self::assertStringNotContainsString('frame-gradient', $plain);
        self::assertStringContainsString('frame-background-white frame-gradient', $gradient);
    }
}
