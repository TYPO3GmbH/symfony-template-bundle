<?php
declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Menu;

use Knp\Menu\FactoryInterface;
use Knp\Menu\ItemInterface;
use Knp\Menu\Matcher\MatcherInterface;
use Knp\Menu\MenuFactory;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * MenuBuilder
 */
class MenuBuilder
{
    public ParameterBagInterface $parameters;
    public MenuFactory $factory;
    public MatcherInterface $matcher;
    public AuthorizationCheckerInterface $authorizationChecker;
    public TokenStorageInterface $tokenStorage;
    public TranslatorInterface $translator;

    public function __construct(
        ParameterBagInterface $parameters,
        FactoryInterface $factory,
        MatcherInterface $matcher,
        AuthorizationCheckerInterface $authorizationChecker,
        TokenStorageInterface $tokenStorage,
        TranslatorInterface $translator
    ) {
        $this->parameters = $parameters;
        $this->factory = $factory;
        $this->matcher = $matcher;
        $this->authorizationChecker = $authorizationChecker;
        $this->tokenStorage = $tokenStorage;
        $this->translator = $translator;
    }

    public function mainDefault(array $options): ItemInterface
    {
        $menu = $this->factory->createItem('root');
        return $menu;
    }

    public function mainProfile(array $options): ItemInterface
    {
        $menu = $this->factory->createItem('root');
        return $menu;
    }

    public function mainFooter(array $options): ItemInterface
    {
        $config = $this->parameters->get('t3g.template.config');
        $menu = $this->factory->createItem('root');
        if (!empty($config['application']['routes']['privacy'])) {
            $menu->addChild(
                'privacy',
                [
                    'label' => 'Privacy Policy',
                    'uri' => $config['application']['routes']['privacy'],
                ]
            );
        }
        if (!empty($config['application']['routes']['legal'])) {
            $menu->addChild(
                'legal',
                [
                    'label' => 'Legal Notice',
                    'uri' => $config['application']['routes']['legal'],
                ]
            );
        }
        if (!empty($config['application']['routes']['feedback'])) {
            $menu->addChild(
                'feedback',
                [
                    'label' => 'Feedback',
                    'uri' => $config['application']['routes']['feedback'],
                ]
            );
        }
        return $menu;
    }

    public function getDivider(): ItemInterface
    {
        return new DividerItem($this->factory);
    }

    /**
     * The heading of a group in a dropdown. Add it before the items of the
     * group; every heading but the first gets a line above it.
     */
    public function getHeader(string $label): ItemInterface
    {
        return new HeaderItem($this->factory, $label);
    }

    /**
     * A search icon for the main navigation. It opens the dialog of
     * `@Template/search/dialog.html.twig` with the id `$dialogId`, or Ctrl+K
     * (Cmd+K on macOS); without JavaScript it links to the search page.
     *
     * @param array<string, mixed> $routeParameters
     */
    protected function addSearchItem(
        ItemInterface $menu,
        string $route,
        array $routeParameters = [],
        string $label = 'Search',
        string $dialogId = 'search-dialog',
    ): ItemInterface {
        return $menu->addChild('search', [
            'label' => $label,
            'route' => $route,
            'routeParameters' => $routeParameters,
            // Opens a dialog, so it is never the current page
            'current' => false,
            'attributes' => ['class' => 'nav-item nav-item-search'],
            'linkAttributes' => [
                'class' => 'nav-link js-search-dialog-toggle',
                'title' => $label,
                'aria-controls' => $dialogId,
                'aria-expanded' => 'false',
            ],
            'extras' => ['icon' => 'actions-search'],
        ]);
    }

    protected function addAccountItems(ItemInterface $menu, string $logoutRoute = 'logout'): void
    {
        $menu->addChild(
            'account_management',
            [
                'label' => 'Account management',
                'uri' => 'https://login.typo3.com/realms/TYPO3/account',
                'extras' => [
                    'icon' => 'actions-university',
                ],
            ]
        );
        $menu->addChild(
            'logout',
            [
                'label' => 'Sign out',
                'route' => $logoutRoute,
                'extras' => [
                    'icon' => 'actions-logout',
                ],
            ]
        );
    }
}
