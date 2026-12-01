<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class InfoCardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'infocard';
    }

    public function getData(): array
    {
        return [
            'steps' => [
                ['icon' => 'actions-book', 'title' => 'Read the guides', 'text' => 'Learn how the project works before you start.', 'link' => 'To the guides'],
                ['number' => 2, 'title' => 'Pick an issue', 'text' => 'Start with an issue marked as a good first issue.', 'link' => 'Find an issue'],
                ['number' => 3, 'title' => 'Push a change', 'text' => 'Send your patch to Gerrit and wait for the review.', 'link' => 'To Gerrit'],
            ],
            'linked' => [
                ['icon' => 'actions-users', 'title' => 'Join a code sprint', 'text' => 'Meet the contributors and work on issues together.'],
                ['icon' => 'actions-chart-bar', 'title' => 'Contribution statistics', 'text' => 'See how many changes were merged for 13.4.'],
                ['icon' => 'actions-search', 'title' => 'Find an issue', 'text' => 'Search the Forge by category or version.'],
            ],
        ];
    }
}
