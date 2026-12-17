<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Twig\Extension;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Forms;
use T3G\Bundle\TemplateBundle\Twig\Extension\StyleguideExtension;

class StyleguideExtensionTest extends TestCase
{
    public function testFormHasTheFieldsWithTheirTypesAndData(): void
    {
        $extension = new StyleguideExtension(Forms::createFormFactory());

        $view = $extension->createForm('purpose', [
            ['name' => 'estimatedCost', 'type' => 'Money', 'data' => 250, 'options' => ['currency' => 'EUR']],
            ['name' => 'share', 'type' => 'Percent'],
        ]);

        self::assertSame('purpose', $view->vars['name']);
        self::assertContains('money', $view['estimatedCost']->vars['block_prefixes']);
        self::assertSame('250.00', $view['estimatedCost']->vars['value']);
        self::assertContains('percent', $view['share']->vars['block_prefixes']);
    }

    public function testFormRejectsAnUnknownType(): void
    {
        $extension = new StyleguideExtension(Forms::createFormFactory());

        $this->expectException(\InvalidArgumentException::class);
        $extension->createForm('demo', [['name' => 'field', 'type' => 'Unknown']]);
    }
}
