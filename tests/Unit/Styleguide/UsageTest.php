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
use T3G\Bundle\TemplateBundle\Styleguide\Usage;

class UsageTest extends TestCase
{
    private string $folder;

    protected function setUp(): void
    {
        $this->folder = sys_get_temp_dir() . '/styleguide-usage-' . uniqid();
        mkdir($this->folder . '/templates/issue', 0777, true);
        mkdir($this->folder . '/src/Pdf', 0777, true);
        mkdir($this->folder . '/assets/ts/activity', 0777, true);
        mkdir($this->folder . '/assets/node_modules/lib', 0777, true);
        file_put_contents($this->folder . '/templates/issue/list.html.twig', '<ul class="chips {{ extra }}"><li class="chip is-active">A</li></ul><div class="effort-chip">1h</div>');
        file_put_contents($this->folder . '/templates/board.html.twig', '{% frame %}<div class="sprint-board">x</div>{% endframe %}');
        file_put_contents($this->folder . '/assets/ts/activity/row.ts', "return html`<li class=\"stream-row\${this.active ? ' is-active' : ''}\"><span class=\"\${tone} tag-label\">x</span></li>`;\nbutton.className = 'btn btn-primary';\nlist.classList.toggle('show-more', open);\nroot.querySelector('.badge');");
        file_put_contents($this->folder . '/assets/node_modules/lib/index.js', 'el.className = "alert";');
        file_put_contents($this->folder . '/src/Pdf/Invoice.php', '<?php class Invoice extends AssociationLayoutPdf {}');
    }

    protected function tearDown(): void
    {
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->folder, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($iterator as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($this->folder);
    }

    public function testScanFindsBundleAndOwnClassesAndPatterns(): void
    {
        $usage = Usage::scan(['App' => $this->folder]);

        self::assertSame([['file' => 'templates/issue/list.html.twig', 'via' => 'bundle', 'matches' => ['chips', 'chip', 'effort-chip']]], $usage['chip']['App']);
        self::assertSame('own', $usage['kanban']['App'][0]['via']);
        self::assertSame(['sprint-board'], $usage['kanban']['App'][0]['matches']);
        self::assertSame('templates/board.html.twig', $usage['frame']['App'][0]['file']);
        self::assertSame('src/Pdf/Invoice.php', $usage['pdf_assoc']['App'][0]['file']);
        self::assertArrayNotHasKey('pdf_gmbh', $usage);
    }

    public function testScanFindsClassesInFrontendCode(): void
    {
        $usage = Usage::scan(['App' => $this->folder]);

        $file = 'assets/ts/activity/row.ts';
        self::assertSame([['file' => $file, 'via' => 'own', 'matches' => ['stream-row']]], $usage['activityfeed']['App']);
        self::assertSame(['tag-label'], $usage['taglabel']['App'][0]['matches']);
        self::assertSame(['btn', 'btn-primary'], $usage['button']['App'][0]['matches']);
        self::assertSame(['show-more'], $usage['showmore']['App'][0]['matches']);
        self::assertSame(['badge'], $usage['badge']['App'][0]['matches']);
        self::assertArrayNotHasKey('alert', $usage, 'node_modules is not scanned');
    }

    public function testEverySignatureBelongsToAComponent(): void
    {
        $components = array_column(array_filter(Navigation::getEntries(), static fn (array $entry): bool => !$entry['isExample']), 'key');
        foreach (array_keys(Usage::SIGNATURES) as $key) {
            self::assertContains($key, $components, sprintf('The signature "%s" has no component page.', $key));
        }
    }
}
