<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ShowMoreDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'showmore';
    }

    public function getData(): array
    {
        return [
            'rows' => [
                ['title' => '#105432 DataHandler loses the sorting of translated records', 'meta' => 'Jane Doe'],
                ['title' => '#105398 Indexed Search ignores hidden pages in the backend', 'meta' => 'Lukas Berger'],
                ['title' => '#105377 Add a dark mode to the page tree', 'meta' => 'Mira Svensson'],
                ['title' => '#105210 Fix the focus order in the record list', 'meta' => 'Jane Doe'],
            ],
            'visibleRows' => 2,
            'paragraphs' => [
                'TYPO3 is an open source content management system. Everybody can report an issue, review a change or write a patch, and the core team merges what passes the review.',
                'A change starts as an issue in the Forge. The patch is pushed to Gerrit, where at least one other contributor reviews it before it is merged into the main branch.',
                'Accepted bugfixes are backported to the supported versions, 13.4 and 12.4 at the time of writing, so the fix reaches the sites that cannot upgrade yet.',
                'Features go into the main branch only. They are announced in the changelog of the next major version, together with the deprecations they bring.',
                'The release schedule is public. A sprint release is made every few weeks, long term support versions get three years of bug fixes and security updates.',
                'If you are unsure where to start, ask in the Slack channel #typo3-cms-coredev. The community is glad about every new contributor.',
            ],
            'moreLink' => 'Show the latest 200 runs',
        ];
    }
}
