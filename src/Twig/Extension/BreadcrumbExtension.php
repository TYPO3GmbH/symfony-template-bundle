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
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use T3G\Bundle\TemplateBundle\Breadcrumb\BreadcrumbContextProviderInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * The breadcrumb of the current page from its item in the menu, for
 * example "Components › Button". The first item is added by the template
 * "@Template/breadcrumb/breadcrumb.html.twig": the context of the request
 * if the application provides one, else the home page.
 */
final class BreadcrumbExtension extends AbstractExtension
{
    /**
     * @param array{application: array{routes: array{home: string}, breadcrumb: array{menus: list<string>, home_label: string}}} $config
     * @param iterable<BreadcrumbContextProviderInterface>                                                                          $contextProviders
     */
    public function __construct(
        private readonly Helper $helper,
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly array $config,
        private readonly ?RequestStack $requestStack = null,
        private readonly iterable $contextProviders = [],
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('template_breadcrumb', [$this, 'getBreadcrumb']),
            new TwigFunction('template_breadcrumb_home', [$this, 'getHome']),
        ];
    }

    /**
     * @param list<string>|null $menus     the menus to look in, the configured ones by default
     * @param string|null       $pageTitle the rendered title of the page. With it a page below a menu item,
     *                                     or without one, gets an item of its own at the end of the trail.
     *
     * @return list<array{label: string, url?: string}> empty on the home page or the page of the context, and without a current item unless a title is given
     */
    public function getBreadcrumb(?array $menus = null, ?string $pageTitle = null): array
    {
        $context = $this->getContext();
        $homeUrl = $context['url'] ?? $this->getHomeUrl();
        $pageTitle = null === $pageTitle ? '' : trim(html_entity_decode(strip_tags($pageTitle), \ENT_QUOTES | \ENT_HTML5));
        $request = $this->requestStack?->getCurrentRequest();
        $requestUrl = null === $request ? null : $request->getBaseUrl() . $request->getPathInfo();
        // Without a title or a request every page is the page of its item, as before
        $appendPage = '' !== $pageTitle && null !== $requestUrl;
        if ($appendPage && self::isSameUrl($requestUrl, $homeUrl)) {
            return [];
        }

        $items = [];
        foreach ($menus ?? $this->config['application']['breadcrumb']['menus'] as $menu) {
            try {
                $current = $this->helper->getCurrentItem($menu);
            } catch (\InvalidArgumentException) {
                continue;
            }
            if (null === $current) {
                continue;
            }
            $uri = (string) $current->getUri();
            $onItemPage = !$appendPage || self::isSameUrl($uri, $requestUrl);
            if (self::isSameUrl($uri, $homeUrl)) {
                // The item of the home page is the first item of the trail already
                if ($onItemPage) {
                    return [];
                }
            } else {
                $items = self::trail($current);
                if (!$onItemPage && '' !== $uri && '#' !== $uri && [] !== $items) {
                    // A page below the item: the item links to its own page again
                    $items[array_key_last($items)]['url'] = $uri;
                }
            }
            $appendPage = !$onItemPage;
            break;
        }

        if (null !== $context) {
            // A menu may start with the context itself, which is the first item of the trail already
            $items = array_values(array_filter($items, static fn (array $item): bool => $item['label'] !== $context['label']));
        }
        if ($appendPage && $pageTitle !== ($context['label'] ?? null)) {
            $items[] = ['label' => $pageTitle];
        }

        return $items;
    }

    /**
     * The first item of a trail: the context of the request if the
     * application provides one, else the home page.
     *
     * @return array{label: string, url: string}|null
     */
    public function getHome(): ?array
    {
        $context = $this->getContext();
        if (null !== $context) {
            return $context;
        }
        $url = $this->getHomeUrl();

        return null === $url ? null : ['label' => $this->config['application']['breadcrumb']['home_label'], 'url' => $url];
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

    /**
     * @return array{label: string, url: string}|null
     */
    private function getContext(): ?array
    {
        foreach ($this->contextProviders as $provider) {
            $context = $provider->getBreadcrumbContext();
            if (null !== $context) {
                return $context;
            }
        }

        return null;
    }

    /**
     * Compared without the query and decoded: a name in the path may be
     * encoded in one url and not in the other.
     */
    private static function isSameUrl(?string $a, ?string $b): bool
    {
        if (null === $a || null === $b || '' === $a || '' === $b) {
            return false;
        }

        return rawurldecode(explode('?', $a, 2)[0]) === rawurldecode(explode('?', $b, 2)[0]);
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
