<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Twig\Extension;

use Knp\Menu\ItemInterface;
use Knp\Menu\Matcher\Matcher;
use Knp\Menu\MenuFactory;
use Knp\Menu\Provider\MenuProviderInterface;
use Knp\Menu\Renderer\RendererProviderInterface;
use Knp\Menu\Twig\Helper;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use T3G\Bundle\TemplateBundle\Breadcrumb\BreadcrumbContextProviderInterface;
use T3G\Bundle\TemplateBundle\Twig\Extension\BreadcrumbExtension;

class BreadcrumbExtensionTest extends TestCase
{
    public function testTrailLinksEveryItemButTheCurrentOne(): void
    {
        $menu = (new MenuFactory())->createItem('root');
        $reports = $menu->addChild('reports', ['label' => 'Reports', 'uri' => '/reports']);
        $current = $reports->addChild('month', ['label' => 'By month', 'uri' => '/reports/month']);

        self::assertSame(
            [
                ['label' => 'Reports', 'url' => '/reports'],
                ['label' => 'By month'],
            ],
            BreadcrumbExtension::trail($current, '/')
        );
    }

    public function testTrailDoesNotLinkItemsWithoutPage(): void
    {
        $menu = (new MenuFactory())->createItem('root');
        $tools = $menu->addChild('tools', ['label' => 'Tools', 'uri' => '#']);
        $current = $tools->addChild('search', ['label' => 'Search', 'uri' => '/search']);

        self::assertSame(
            [
                ['label' => 'Tools'],
                ['label' => 'Search'],
            ],
            BreadcrumbExtension::trail($current)
        );
    }

    public function testTrailIsEmptyOnTheHomePage(): void
    {
        $menu = (new MenuFactory())->createItem('root');
        $current = $menu->addChild('home', ['label' => 'Home', 'uri' => '/']);

        self::assertSame([], BreadcrumbExtension::trail($current, '/'));
    }

    public function testBreadcrumbWithoutTitleIsTheTrailOfTheCurrentItem(): void
    {
        $extension = $this->createExtension($this->createMenu('/acme/certifications'), '/acme/certifications/exam-access/1');

        self::assertSame([['label' => 'Certifications']], $extension->getBreadcrumb());
        self::assertSame(['label' => 'Home', 'url' => '/'], $extension->getHome());
    }

    public function testBreadcrumbOnThePageOfTheItemDoesNotAddTheTitle(): void
    {
        $extension = $this->createExtension($this->createMenu('/acme/certifications'), '/acme/certifications');

        self::assertSame([['label' => 'Certifications']], $extension->getBreadcrumb(null, 'Certifications of ACME'));
    }

    public function testBreadcrumbBelowAnItemLinksTheItemAndAddsTheTitle(): void
    {
        $extension = $this->createExtension($this->createMenu('/Oelie%20Boelie/certifications'), '/Oelie Boelie/certifications/exam-access/1');

        self::assertSame(
            [['label' => 'Certifications', 'url' => '/Oelie%20Boelie/certifications'], ['label' => 'Transfer exam access: A & B']],
            $extension->getBreadcrumb(null, ' Transfer exam access: A &amp; B ')
        );
    }

    public function testBreadcrumbComparesEncodedAndDecodedUrls(): void
    {
        $extension = $this->createExtension($this->createMenu('/Oelie%20Boelie/certifications?tab=1'), '/Oelie Boelie/certifications');

        self::assertSame([['label' => 'Certifications']], $extension->getBreadcrumb(null, 'Certifications'));
    }

    public function testBreadcrumbWithoutAnItemIsTheTitle(): void
    {
        $extension = $this->createExtension($this->createMenu(null), '/acme/addresses/create');

        self::assertSame([], $extension->getBreadcrumb());
        self::assertSame([['label' => 'Add a new address']], $extension->getBreadcrumb(null, 'Add a new address'));
    }

    public function testContextIsTheHomeAndItsLabelIsLeftOutOfTheTrail(): void
    {
        $extension = $this->createExtension($this->createMenu('/acme/members'), '/acme/members', ['label' => 'ACME', 'url' => '/acme/dashboard']);

        self::assertSame(['label' => 'ACME', 'url' => '/acme/dashboard'], $extension->getHome());
        self::assertSame([['label' => 'Members']], $extension->getBreadcrumb(null, 'Members'));
    }

    public function testBreadcrumbIsEmptyOnThePageOfTheContext(): void
    {
        $context = ['label' => 'ACME', 'url' => '/acme/dashboard'];

        self::assertSame([], $this->createExtension($this->createMenu('/acme/dashboard'), '/acme/dashboard', $context)->getBreadcrumb(null, 'Dashboard'));
        self::assertSame([], $this->createExtension($this->createMenu(null), '/acme/dashboard', $context)->getBreadcrumb(null, 'Dashboard'));
        self::assertSame([], $this->createExtension($this->createMenu('/acme/dashboard'), '/acme/dashboard', $context)->getBreadcrumb());
    }

    /**
     * A menu "ACME" (a dropdown labeled like the context) with one current item below it.
     */
    private function createMenu(?string $currentUri): ItemInterface
    {
        $menu = (new MenuFactory())->createItem('root');
        $dropdown = $menu->addChild('context', ['label' => 'ACME', 'uri' => '#']);
        $label = match (true) {
            null === $currentUri => 'Other',
            str_contains($currentUri, 'members') => 'Members',
            str_contains($currentUri, 'dashboard') => 'Dashboard',
            default => 'Certifications',
        };
        $item = $dropdown->addChild('item', ['label' => $label, 'uri' => $currentUri ?? '/other']);
        $item->setCurrent(null !== $currentUri);
        if ('Certifications' === $label) {
            // Without the dropdown above it
            $item->setParent(null);
            $menu->removeChild('context');
            $menu->addChild($item);
        }

        return $menu;
    }

    /**
     * @param array{label: string, url: string}|null $context
     */
    private function createExtension(ItemInterface $menu, string $path, ?array $context = null): BreadcrumbExtension
    {
        $menuProvider = $this->createMock(MenuProviderInterface::class);
        $menuProvider->method('get')->willReturn($menu);
        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->willReturn('/');
        $requestStack = new RequestStack();
        $requestStack->push(Request::create($path));
        $provider = new class($context) implements BreadcrumbContextProviderInterface {
            public function __construct(private readonly ?array $context)
            {
            }

            public function getBreadcrumbContext(): ?array
            {
                return $this->context;
            }
        };

        return new BreadcrumbExtension(
            new Helper($this->createMock(RendererProviderInterface::class), $menuProvider, null, new Matcher()),
            $urlGenerator,
            ['application' => ['routes' => ['home' => 'home'], 'breadcrumb' => ['menus' => ['main'], 'home_label' => 'Home']]],
            $requestStack,
            [$provider],
        );
    }
}
