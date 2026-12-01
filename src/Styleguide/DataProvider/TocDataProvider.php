<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class TocDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'toc';
    }

    public function getData(): array
    {
        return [
            'current' => 'toc-search',
            'sections' => [
                ['id' => 'toc-start', 'icon' => 'actions-rocket', 'label' => 'Getting started', 'text' => 'Forger collects the issues of Forge and the changes of Gerrit in one place. Sign in with your TYPO3 account to follow people, boards and your own work.'],
                ['id' => 'toc-search', 'icon' => 'actions-search', 'label' => 'Search', 'text' => 'The search finds issues and changes by their words, their number or a filter. Each filter sits in the address, so a search can be shared as a link.'],
                ['id' => 'toc-boards', 'icon' => 'actions-viewmode-tiles', 'label' => 'Boards', 'text' => 'A board shows the issues of a sprint or an initiative in columns by their state. Managers rename it, set who sees it and pick the trackers it shows.'],
                ['id' => 'toc-reviews', 'icon' => 'actions-code-pull-request', 'label' => 'Reviews', 'text' => 'The reviews view of a board sorts the open changes by the votes they still need, so the next review is always at the top.'],
                ['id' => 'toc-api', 'icon' => 'actions-code', 'label' => 'API', 'text' => 'The API returns the same data as JSON. Every list of the site has a link to its query.'],
            ],
        ];
    }
}
