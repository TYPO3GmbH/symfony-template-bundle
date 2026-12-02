<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Form;

use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use T3G\Bundle\TemplateBundle\Form\Extension\Type\FileUploadType;

class FileUploadTypeTest extends TypeTestCase
{
    public function testViewHasTheDefaults(): void
    {
        $view = $this->factory->create(FileUploadType::class)->createView();

        self::assertContains('file_upload', $view->vars['block_prefixes']);
        self::assertContains('file', $view->vars['block_prefixes']);
        self::assertNull($view->vars['current_file']);
        self::assertSame('logo', $view->vars['variant']);
        self::assertNull($view->vars['max_size']);
        self::assertNull($view->vars['hint']);
        self::assertSame('image/jpeg,image/png,image/svg+xml', $view->vars['attr']['accept']);
    }

    public function testViewTakesTheOptions(): void
    {
        $view = $this->factory->create(FileUploadType::class, null, [
            'current_file' => '/uploads/logo.svg',
            'variant' => 'avatar',
            'accept' => ['image/png'],
            'max_size' => 2097152,
            'hint' => 'PNG, 2 MB at most.',
        ])->createView();

        self::assertSame('/uploads/logo.svg', $view->vars['current_file']);
        self::assertSame('avatar', $view->vars['variant']);
        self::assertSame(2097152, $view->vars['max_size']);
        self::assertSame('PNG, 2 MB at most.', $view->vars['hint']);
        self::assertSame('image/png', $view->vars['attr']['accept']);
    }

    public function testAcceptOfTheAttributesWins(): void
    {
        $view = $this->factory->create(FileUploadType::class, null, ['attr' => ['accept' => '.pdf']])->createView();

        self::assertSame('.pdf', $view->vars['attr']['accept']);
    }

    public function testUnknownVariantIsRejected(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->factory->create(FileUploadType::class, null, ['variant' => 'banner']);
    }
}
