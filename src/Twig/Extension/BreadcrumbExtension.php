<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Twig\Extension;

use Knp\Menu\ItemInterface;
use Knp\Menu\Twig\Helper;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * The breadcrumb of the current page from its item in the menu, for
 * example "Components › Button". The first item, the home page, is added
 * by the template "@Template/breadcrumb/breadcrumb.html.twig".
 */
final class BreadcrumbExtension extends AbstractExtension
{
    /**
     * @param array{application: array{routes: array{home: string}, breadcrumb: array{menus: list<string>}}} $config
     */
    public function __construct(
        private readonly Helper $helper,
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly array $config,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('template_breadcrumb', [$this, 'getBreadcrumb']),
        ];
    }

    /**
     * @param list<string>|null $menus the menus to look in, the configured ones by default
     *
     * @return list<array{label: string, url?: string}> empty without a current item or on the home page
     */
    public function getBreadcrumb(?array $menus = null): array
    {
        foreach ($menus ?? $this->config['application']['breadcrumb']['menus'] as $menu) {
            try {
                $current = $this->helper->getCurrentItem($menu);
            } catch (\InvalidArgumentException) {
                continue;
            }
            if (null !== $current) {
                return self::trail($current, $this->getHomeUrl());
            }
        }

        return [];
    }

    /**
     * The items from the top of the menu down to the current one. Items
     * without a page of their own, like a dropdown, have no url, nor has
     * the current item.
     *
     * @return list<array{label: string, url?: string}>
     */
    public static function trail(ItemInterface $current, ?string $homeUrl = null): array
    {
        if (null !== $homeUrl && $current->getUri() === $homeUrl) {
            return [];
        }
        $items = [];
        for ($item = $current; null !== $item->getParent(); $item = $item->getParent()) {
            $uri = $item->getUri();
            array_unshift($items, null === $uri || '' === $uri || '#' === $uri || $item === $current
                ? ['label' => $item->getLabel()]
                : ['label' => $item->getLabel(), 'url' => $uri]);
        }

        return $items;
    }

    private function getHomeUrl(): ?string
    {
        try {
            return $this->urlGenerator->generate($this->config['application']['routes']['home']);
        } catch (\Throwable) {
            return null;
        }
    }
}
