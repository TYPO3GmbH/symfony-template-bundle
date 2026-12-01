<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Dev\Menu;

use Knp\Menu\ItemInterface;
use Symfony\Component\HttpFoundation\Request;
use T3G\Bundle\TemplateBundle\Menu\MenuBuilder as TemplateMenuBuilder;

/**
 * Demo menus for the dev app, built the same way a consuming application
 * extends the bundle's menu builder. Not part of the distributed package.
 */
final class MenuBuilder extends TemplateMenuBuilder
{
    public function mainDefault(array $options): ItemInterface
    {
        $menu = parent::mainDefault($options);
        $menu->addChild('styleguide', [
            'label' => 'Styleguide',
            'route' => '_template_styleguide',
        ]);

        $components = $menu->addChild('components', [
            'label' => 'Components',
            'uri' => '#',
        ]);
        foreach ([
            'button' => 'Button',
            'card' => 'Card',
            'dropdown' => 'Dropdown',
            'form' => 'Form',
            'text' => 'Text',
        ] as $name => $label) {
            $components->addChild($name, [
                'label' => $label,
                'route' => '_template_styleguide_component_' . $name,
            ]);
        }
        $components->addChild($this->getDivider());
        $components->addChild('pdf_gmbh', [
            'label' => 'PDF GmbH',
            'route' => '_template_styleguide_component_pdf_gmbh',
        ]);

        $menu->addChild('github', [
            'label' => 'GitHub',
            'uri' => 'https://github.com/TYPO3GmbH/symfony-template-bundle',
            'linkAttributes' => ['target' => '_blank', 'rel' => 'noopener'],
        ]);

        // `?navbar-items=8` adds filler entries to check how the navbar handles
        // more items than fit next to each other. Items move into "More" from
        // the end, so the submenus sit there: the second last item has a page
        // of its own, the fourth last has none.
        $fillerCount = min(Request::createFromGlobals()->query->getInt('navbar-items'), 30);
        for ($i = 1; $i <= $fillerCount; ++$i) {
            $hasPage = $fillerCount >= 2 && $i === $fillerCount - 1;
            $hasSubmenu = $hasPage || ($fillerCount >= 4 && $i === $fillerCount - 3);
            $filler = $menu->addChild('filler_' . $i, $hasPage
                ? [
                    'label' => 'Menu item ' . $i,
                    'route' => '_template_styleguide_component_navigation',
                    'routeParameters' => ['navbar-items' => $fillerCount],
                ]
                : ['label' => 'Menu item ' . $i, 'uri' => '#']);
            if ($hasSubmenu) {
                foreach (['a', 'b', 'c'] as $suffix) {
                    $filler->addChild('filler_' . $i . '_' . $suffix, [
                        'label' => 'Sub item ' . $i . $suffix,
                        'uri' => '#',
                    ]);
                }
            }
        }

        return $menu;
    }

    public function mainProfile(array $options): ItemInterface
    {
        $menu = parent::mainProfile($options);
        $profile = $menu->addChild('profile', [
            'label' => 'Jane Doe',
            'uri' => '#',
        ]);
        $profile->addChild('settings', [
            'label' => 'Settings',
            'uri' => '#',
        ]);
        $profile->addChild($this->getDivider());
        $profile->addChild('logout', [
            'label' => 'Sign out',
            'uri' => '#',
        ]);

        return $menu;
    }
}
