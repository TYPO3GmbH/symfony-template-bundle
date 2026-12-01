<?php
declare(strict_types = 1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Menu;

use Knp\Menu\FactoryInterface;
use Knp\Menu\MenuItem;

/**
 * The heading of a group in a dropdown: an item without a link, rendered as
 * label only, with a line above it unless it is the first item.
 */
final class HeaderItem extends MenuItem
{
    public function __construct(FactoryInterface $factory, string $label)
    {
        parent::__construct('header' . uniqid(), $factory);
        $this->setLabel($label);
        $this->setLabelAttribute('class', 'dropdown-header');
        $this->setExtra('header', true);
    }
}
