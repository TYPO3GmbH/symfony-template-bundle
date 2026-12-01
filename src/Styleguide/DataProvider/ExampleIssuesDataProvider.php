<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleIssuesDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/issues';
    }

    public function getData(): array
    {
        return [
            'query' => 'indexed search',
            'tabs' => ['changes' => 14, 'issues' => 127],
            'filters' => [
                ['label' => 'New', 'count' => 31, 'active' => true],
                ['label' => 'Accepted', 'count' => 18, 'active' => false],
                ['label' => 'In Progress', 'count' => 9, 'active' => false],
                ['label' => 'Under Review', 'count' => 12, 'active' => true],
                ['label' => 'Needs Feedback', 'count' => 6, 'active' => false],
                ['label' => 'Bug', 'count' => 84, 'active' => false],
                ['label' => 'Feature', 'count' => 22, 'active' => false],
                ['label' => 'v13.4', 'count' => 47, 'active' => false],
            ],
            'total' => 127,
            'from' => 1,
            'to' => 6,
            'sortOptions' => ['Last update', 'Created', 'Votes', 'Priority'],
            'issues' => [
                [
                    'id' => 105432,
                    'subject' => 'Indexed Search ignores content elements in language fallback mode',
                    'teaser' => 'When a page is shown in a fallback language, the indexer only reads the default language content elements and never the translated ones, so the search finds nothing.',
                    'tracker' => ['label' => 'Bug', 'tag' => 'bug'],
                    'status' => ['label' => 'New', 'tone' => 'danger'],
                    'author' => 'Lukas Berger',
                    'category' => 'Indexed Search',
                    'version' => '13.4',
                    'target' => 'main',
                    'activity' => null,
                    'marks' => [['label' => 'Regression', 'tone' => 'danger', 'icon' => 'actions-exclamation-triangle']],
                    'updated' => '2 hours ago',
                    'updatedAt' => '2026-12-01T09:12:00+01:00',
                    'assignee' => null,
                ],
                [
                    'id' => 105398,
                    'subject' => 'Add a PSR-14 event to modify the result list of Indexed Search',
                    'teaser' => 'Extensions have no clean way to change the ordering or the content of the hits before they are rendered. An event in the search controller would replace the existing hook.',
                    'tracker' => ['label' => 'Feature', 'tag' => 'feature'],
                    'status' => ['label' => 'Accepted', 'tone' => 'teal'],
                    'author' => 'Mira Svensson',
                    'category' => 'Indexed Search',
                    'version' => '14.0',
                    'target' => '14.0',
                    'activity' => null,
                    'marks' => [['label' => 'Good first issue', 'tone' => 'success', 'icon' => 'actions-star']],
                    'updated' => 'yesterday',
                    'updatedAt' => '2026-11-30T15:40:00+01:00',
                    'assignee' => 'Jane Doe',
                ],
                [
                    'id' => 105377,
                    'subject' => 'Search results show duplicate entries for pages with several content elements',
                    'teaser' => 'A page with five text elements appears five times in the list when the "group by page" option is off, although the template promises one hit per page.',
                    'tracker' => ['label' => 'Bug', 'tag' => 'bug'],
                    'status' => ['label' => 'In Progress', 'tone' => 'info'],
                    'author' => 'Jane Doe',
                    'category' => 'Indexed Search',
                    'version' => '12.4',
                    'target' => '13.4',
                    'activity' => null,
                    'marks' => [],
                    'updated' => '3 days ago',
                    'updatedAt' => '2026-11-28T11:05:00+01:00',
                    'assignee' => 'Lukas Berger',
                ],
                [
                    'id' => 105310,
                    'subject' => 'Rewrite the indexer to stop using the deprecated TSFE properties',
                    'teaser' => 'The indexer still reads several properties of the frontend controller that are marked as deprecated. They have to be replaced by the request attributes.',
                    'tracker' => ['label' => 'Task', 'tag' => 'task'],
                    'status' => ['label' => 'Under Review', 'tone' => 'warning'],
                    'author' => 'Tomas Novak',
                    'category' => 'Indexed Search',
                    'version' => '14.0',
                    'target' => '14.0',
                    'activity' => ['label' => 'Quiet', 'tone' => 'info'],
                    'marks' => [],
                    'updated' => '2 weeks ago',
                    'updatedAt' => '2026-11-17T08:30:00+01:00',
                    'assignee' => 'Mira Svensson',
                ],
                [
                    'id' => 105244,
                    'subject' => 'Needs feedback: Wildcard search returns no result for terms with umlauts',
                    'teaser' => 'Searching for "Müll*" finds nothing while "Mull*" does. Could somebody confirm this on a clean installation with the default collation?',
                    'tracker' => ['label' => 'Bug', 'tag' => 'bug'],
                    'status' => ['label' => 'Needs Feedback', 'tone' => 'purple'],
                    'author' => 'Anna Keller',
                    'category' => 'Indexed Search',
                    'version' => '13.4',
                    'target' => '13.4',
                    'activity' => ['label' => 'Stale', 'tone' => 'warning'],
                    'marks' => [],
                    'updated' => '2 months ago',
                    'updatedAt' => '2026-09-29T17:20:00+02:00',
                    'assignee' => null,
                ],
                [
                    'id' => 104981,
                    'subject' => 'Document the new search plugin settings in the changelog',
                    'teaser' => '',
                    'tracker' => ['label' => 'Task', 'tag' => 'task'],
                    'status' => ['label' => 'New', 'tone' => 'danger'],
                    'author' => 'Jane Doe',
                    'category' => 'Documentation',
                    'version' => '',
                    'target' => '',
                    'activity' => ['label' => 'Orphaned', 'tone' => 'danger'],
                    'marks' => [],
                    'updated' => '5 months ago',
                    'updatedAt' => '2026-07-04T10:00:00+02:00',
                    'assignee' => null,
                ],
            ],
            'pages' => [1, 2, 3, 4, 5],
            'current' => 1,
            'last' => 22,
        ];
    }
}
