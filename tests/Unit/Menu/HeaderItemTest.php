<?php
declare(strict_types = 1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Tests\Unit\Menu;

use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
use T3G\Bundle\TemplateBundle\Menu\HeaderItem;

class HeaderItemTest extends TestCase
{
    public function testHeaderIsALabelWithoutLink(): void
    {
        $factory = new MenuFactory();
        $menu = $factory->createItem('root');
        $menu->addChild(new HeaderItem($factory, 'Overview'));
        $menu->addChild(new HeaderItem($factory, 'Needs action'));

        $headers = array_values($menu->getChildren());
        self::assertCount(2, $headers);
        self::assertSame('Overview', $headers[0]->getLabel());
        self::assertSame('dropdown-header', $headers[0]->getLabelAttribute('class'));
        self::assertTrue($headers[0]->getExtra('header'));
        self::assertNull($headers[0]->getUri());
        self::assertNotSame($headers[0]->getName(), $headers[1]->getName());
    }
}
