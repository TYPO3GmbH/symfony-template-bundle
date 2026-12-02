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
            'offer' => [
                'neighbours' => [
                    ['icon' => 'actions-book', 'title' => 'Certified releases', 'text' => 'Every release is tested and certified before it reaches you.'],
                    ['icon' => 'actions-key', 'title' => 'Access for your team', 'text' => 'One subscription covers the people who build and run the site.'],
                    ['icon' => 'actions-globe', 'title' => 'For every instance', 'text' => 'Production, staging and one development instance are included.'],
                    ['icon' => 'actions-window', 'title' => 'Updates on your schedule', 'text' => 'Take the time you need to plan and test the next upgrade.'],
                ],
                'title' => 'Suite Offering',
                'intro' => 'The TYPO3 Suite includes:',
                'items' => ['Extended long term support', 'Certified extensions', 'Priority support', 'One development instance'],
                'priceLabel' => 'List price',
                'price' => '€12,000',
                'priceNote' => 'per year and instance, excluding VAT. Includes one development instance.',
                'message' => 'Only TYPO3 partners can buy the Suite online.',
                'action' => 'Buy TYPO3 Suite',
                'secondary' => 'Contact our team',
            ],
            'steps' => [
                ['icon' => 'actions-book', 'title' => 'Read the guides', 'text' => 'Learn how the project works before you start.', 'link' => 'To the guides'],
                ['number' => 2, 'title' => 'Pick an issue', 'text' => 'Start with an issue marked as a good first issue.', 'link' => 'Find an issue'],
                ['number' => 3, 'title' => 'Push a change', 'text' => 'Send your patch to Gerrit and wait for the review.', 'link' => 'To Gerrit'],
            ],
            'people' => [
                ['name' => 'Lukas Berger', 'meta' => 'merged 12 minutes ago', 'tag' => ['label' => 'Bugfix', 'severity' => 'bugfix'], 'text' => 'Prevent duplicate entries in the redirect module when a page is copied', 'reviewers' => ['Jane Doe', 'Mira Svensson', 'Aiko Tanaka'], 'branch' => 'main', 'number' => '#105377'],
                ['name' => 'Mira Svensson', 'meta' => 'merged 2 hours ago', 'tag' => ['label' => 'Feature', 'severity' => 'feature'], 'text' => 'Add a stateless rate limiter to the backend login', 'reviewers' => ['Noor Haddad', 'Jane Doe', 'Tomás Rivera', 'Lukas Berger'], 'branch' => '13.4', 'number' => '#102719'],
                ['name' => 'Aiko Tanaka', 'meta' => 'merged yesterday', 'tag' => ['label' => 'Task', 'severity' => 'task'], 'text' => 'Streamline the template of the Indexed Search form', 'reviewers' => [], 'branch' => 'main', 'number' => null],
            ],
            'followed' => [
                self::followed('Jane Doe', 'janedoe', [42, 18, 3, 27], [4, 9, 6, 12, 8, 15, 11, 7, 14, 10, 18, 13, 9, 16, 12, 20, 17, 11, 15, 19, 14, 22, 18, 16, 21, 13]),
                self::followed('Tomás Rivera', 'trivera', [7, 31, 1, 4], [0, 2, 5, 3, 0, 1, 6, 4, 2, 0, 3, 8, 5, 2, 1, 0, 4, 7, 3, 2, 6, 9, 4, 3, 5, 2]),
                self::followed('Noor Haddad', null, [0, 0, 0, 0], []),
            ],
            'linked' => [
                ['icon' => 'actions-users', 'title' => 'Join a code sprint', 'text' => 'Meet the contributors and work on issues together.'],
                ['icon' => 'actions-chart-bar', 'title' => 'Contribution statistics', 'text' => 'See how many changes were merged for 13.4.'],
                ['icon' => 'actions-search', 'title' => 'Find an issue', 'text' => 'Search the Forge by category or version.'],
            ],
        ];
    }

    /**
     * A person someone follows: the figures (reviews, patch sets, issues,
     * comments) and the points of a sparkline from the events per week,
     * in a viewBox "0 0 100 30".
     *
     * @param array{int, int, int, int} $figures
     * @param list<int> $weeks
     * @return array<string, mixed>
     */
    private static function followed(string $name, ?string $username, array $figures, array $weeks): array
    {
        $line = '';
        if (count($weeks) > 1) {
            $highest = max(1, ...$weeks);
            $step = 100 / (count($weeks) - 1);
            $points = [];
            foreach ($weeks as $index => $events) {
                $points[] = sprintf('%.2F,%.2F', $index * $step, 28 - ($events / $highest) * 26);
            }
            $line = implode(' ', $points);
        }

        return [
            'name' => $name,
            'username' => $username,
            'figures' => array_combine(['reviews', 'patch sets', 'issues', 'comments'], $figures),
            'events' => array_sum($weeks),
            'line' => $line,
            'area' => $line !== '' ? '0,30 ' . $line . ' 100,30' : '',
        ];
    }
}
