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
use Symfony\Component\Filesystem\Filesystem;
use T3G\Bundle\TemplateBundle\Pdf\AbstractLayoutPdf;
use T3G\Bundle\TemplateBundle\Pdf\SimplePdf;

/**
 * Covers the compatibility layer that keeps layouts written for
 * TCPDF 6 / FPDI working on TCPDF 7.
 */
class AbstractLayoutPdfTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        // outside of the paths TCPDF 7 allows by default
        $this->directory = '/var/tmp/t3g-template-bundle-test-' . bin2hex(random_bytes(4));
        mkdir($this->directory . '/assets', 0777, true);
        copy(__DIR__ . '/../../../assets/pdf/images/logo.svg', $this->directory . '/assets/logo.svg');
        copy(__DIR__ . '/../../../assets/pdf/fonts/SourceSansPro-Regular.ttf', $this->directory . '/assets/font.ttf');
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->directory);
    }

    public function testRendersFilesOutsideOfAllowedPaths(): void
    {
        $pdf = $this->createPdf();
        $pdf->AddPage();
        $pdf->ImageSVG($this->directory . '/assets/../assets/logo.svg', 10, 10, 40, 10);
        $pdf->Output($this->directory . '/document.pdf', 'F');

        self::assertStringStartsWith('%PDF-', (string) file_get_contents($this->directory . '/document.pdf'));
    }

    public function testHtmlUsesBundledFontStyles(): void
    {
        $pdf = $this->createPdf();
        $pdf->SetFont('helvetica', '', 10);
        $pdf->AddPage();
        $pdf->writeHTML('<p><b>bold</b> <i>italic</i></p><p style="font-family: sourcesansprolight"><b>light</b></p>');
        $output = $pdf->Output('doc.pdf', 'S');

        self::assertStringContainsString('Helvetica-Bold', $output);
        self::assertStringContainsString('Helvetica-Oblique', $output);
    }

    public function testAddTrueTypeFont(): void
    {
        $font = AbstractLayoutPdf::addTrueTypeFont($this->directory . '/assets/font.ttf');
        $pdf = $this->createPdf();
        $pdf->SetFont($font, '', 12);
        $pdf->AddPage();
        $pdf->writeHTML('<p>Regular <b>bold</b></p>');

        self::assertSame($font, AbstractLayoutPdf::addTrueTypeFont($this->directory . '/assets/font.ttf'));
        self::assertStringContainsString('SourceSansPro-Regular', $pdf->Output('doc.pdf', 'S'));
    }

    public function testFpdiCompatibleImport(): void
    {
        $source = new SimplePdf();
        $source->addPage('L');
        $source->addPage('P');
        $source->output($this->directory . '/source.pdf', 'F');

        $pdf = $this->createPdf();
        $count = $pdf->setSourceFile($this->directory . '/source.pdf');
        $sizes = [];
        for ($i = 1; $i <= $count; ++$i) {
            $template = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($template);
            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($template);
            $sizes[] = $size['orientation'];
        }
        $pdf->Output('doc.pdf', 'S');

        self::assertSame(2, $count);
        self::assertSame(['L', 'P'], $sizes);
        self::assertSame(2, $pdf->getNumPages());
        self::assertEqualsWithDelta(148.5, $pdf->getTemplateSize($template, 105)['height'], 0.5);
    }

    public function testUseTemplateRejectsAdjustPageSize(): void
    {
        $source = new SimplePdf();
        $source->addPage();
        $source->output($this->directory . '/source.pdf', 'F');

        $pdf = $this->createPdf();
        $pdf->setSourceFile($this->directory . '/source.pdf');
        $template = $pdf->importPage(1);
        $pdf->AddPage();

        $this->expectException(\LogicException::class);
        $pdf->useTemplate($template, adjustPageSize: true);
    }

    private function createPdf(): AbstractLayoutPdf
    {
        $pdf = new class() extends AbstractLayoutPdf {
        };
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        return $pdf;
    }
}
