<?php

declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Pdf;

use PHPUnit\Framework\TestCase;
use T3G\Bundle\TemplateBundle\Pdf\AbstractLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\AssociationLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\GmbhLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\SimplePdf;

class SimplePdfTest extends TestCase
{
    public static function layoutProvider(): array
    {
        return [
            'gmbh' => [GmbhLayoutPdf::class],
            'association' => [AssociationLayoutPdf::class],
        ];
    }

    /**
     * @dataProvider layoutProvider
     *
     * @param class-string<AbstractLayoutPdf> $layout
     */
    public function testRendersDocumentWithBundledFonts(string $layout): void
    {
        $pdf = new SimplePdf(new $layout());
        $pdf->addPage();
        // The badge as copied from t3g/hottie-ui, with the hash in its name
        $badge = glob(__DIR__ . '/../../../src/Resources/public/images/badges/certifications/tcce.*.svg');
        self::assertNotEmpty($badge);
        $pdf->setBadge($badge[0]);
        $pdf->addAddressBlock("Jane Doe\nExample Street 1\n12345 Sample City");
        $pdf->addDate(new \DateTimeImmutable('2026-01-01'));
        $pdf->addHTML('<p>Text with <b>bold</b> and <i>italic</i> äöü €</p>');

        $output = (string) $pdf;

        self::assertStringStartsWith('%PDF-', $output);
        self::assertStringContainsString('SourceSansPro-Regular', $output);
        self::assertStringContainsString('SourceSansPro-Bold', $output);
        self::assertStringContainsString('SourceSansPro-Italic', $output);
        self::assertStringContainsString('SourceSansPro-Light', $output);
    }

    public function testImportsPagesOfExistingDocument(): void
    {
        $source = new SimplePdf(new GmbhLayoutPdf());
        $source->addPage();
        $source->addPage();
        $file = tempnam(sys_get_temp_dir(), 'pdf');
        file_put_contents($file, (string) $source);

        try {
            $pdf = new SimplePdf(new GmbhLayoutPdf());
            $pdf->addPage();
            $pdf->import($file);
            (string) $pdf;

            self::assertSame(3, $pdf->getPdf()->getNumPages());
        } finally {
            unlink($file);
        }
    }

    public function testAllowPathRejectsMissingPath(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new GmbhLayoutPdf())->allowPath('/does/not/exist');
    }
}
