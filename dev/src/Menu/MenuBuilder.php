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
use T3G\Bundle\TemplateBundle\Styleguide\Navigation;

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

        // A dropdown per section of the styleguide navigation, with its
        // groups as headings. The dropdowns don't scroll, which is why the
        // examples link to the first page of each application only; the
        // pages lead on to the others with their pager.
        foreach (Navigation::getSections() as $section => $groups) {
            $dropdown = $menu->addChild(strtolower($section), ['label' => $section, 'uri' => '#']);
            if ('Examples' === $section) {
                foreach ($groups as $application => $entries) {
                    $dropdown->addChild('examples_' . $entries[0]['key'], [
                        'label' => $application,
                        'route' => $entries[0]['route'],
                        'routeParameters' => $entries[0]['parameters'],
                        'extras' => ['icon' => 'actions-window'],
                    ]);
                }
                continue;
            }
            foreach ($groups as $group => $entries) {
                if (\count($groups) > 1) {
                    $dropdown->addChild($this->getHeader($group));
                }
                foreach ($entries as $entry) {
                    $dropdown->addChild($entry['key'], [
                        'label' => $entry['label'],
                        'route' => $entry['route'],
                        'routeParameters' => $entry['parameters'],
                    ]);
                }
            }
        }

        $menu->addChild('status', [
            'label' => 'Status',
            'route' => '_template_styleguide_status',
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
        // The search icon opens the dialog of the styleguide layout, which
        // searches the pages of the styleguide
        $this->addSearchItem($menu, '_template_styleguide');
        $profile = $menu->addChild('profile', [
            'label' => 'Jane Doe',
            'uri' => '#',
        ]);
        $profile->addChild('settings', [
            'label' => 'Settings',
            'uri' => '#',
            'extras' => ['icon' => 'actions-cog'],
        ]);
        $profile->addChild($this->getDivider());
        $profile->addChild('logout', [
            'label' => 'Sign out',
            'uri' => '#',
            'extras' => ['icon' => 'actions-logout'],
        ]);

        return $menu;
    }
}
