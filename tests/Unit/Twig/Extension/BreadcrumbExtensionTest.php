<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Twig\Extension;

use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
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
}
