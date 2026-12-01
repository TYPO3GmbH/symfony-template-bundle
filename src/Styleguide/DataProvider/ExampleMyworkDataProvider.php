<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleMyworkDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/mywork';
    }

    public function getData(): array
    {
        return [
            'user' => ['name' => 'Jane Doe', 'email' => 'jane.doe@example.org'],
            'tabs' => [
                ['label' => 'Overview', 'icon' => 'actions-viewmode-tiles', 'color' => 'blue', 'count' => null, 'active' => false],
                ['label' => 'Reviews', 'icon' => 'actions-code-pull-request', 'color' => 'blue', 'count' => 12, 'active' => false],
                ['label' => 'Issues', 'icon' => 'actions-list', 'color' => 'orange', 'count' => 19, 'active' => true],
                ['label' => 'Interests', 'icon' => 'actions-filter', 'color' => 'teal', 'count' => null, 'active' => false],
                ['label' => 'Following', 'icon' => 'actions-users', 'color' => 'purple', 'count' => 6, 'active' => false],
                ['label' => 'Statistics', 'short' => 'Stats', 'icon' => 'actions-history', 'color' => 'red', 'count' => null, 'active' => false],
            ],
            'search' => [
                'label' => 'Search in my work',
                'placeholder' => 'Subject, number or description',
            ],
            'sort' => [
                'selected' => 'Last update',
                'options' => ['Last update', 'Created', 'Number', 'Status', 'Subject'],
            ],
            'chips' => [
                ['label' => 'All', 'count' => 19, 'active' => true, 'closed' => false],
                ['label' => 'New', 'count' => 4, 'active' => false, 'closed' => false],
                ['label' => 'Accepted', 'count' => 3, 'active' => false, 'closed' => false],
                ['label' => 'In Progress', 'count' => 5, 'active' => false, 'closed' => false],
                ['label' => 'Under Review', 'count' => 3, 'active' => false, 'closed' => false],
                ['label' => 'Needs Feedback', 'count' => 2, 'active' => false, 'closed' => false],
                ['label' => 'Resolved', 'count' => 23, 'active' => false, 'closed' => true],
                ['label' => 'Closed', 'count' => 41, 'active' => false, 'closed' => true],
            ],
            'issues' => [
                self::issue(105611, 'Page tree loses its state after saving a translated page', 'Bug', 'bug', 'In Progress', 'info', 'Backend', '13.4', 'Mira Svensson', 'Assigned to you', '3 hours ago', 'Editors who save a translated page in the page tree lose the expanded nodes. The state is written to the user settings, but the next request resets it for the translation.', ['Regression']),
                self::issue(105588, 'Add a filter for the language of a record in the list module', 'Feature', 'feature', 'Under Review', 'warning', 'Backend', '14.0', 'Jane Doe', 'Assigned to you', 'yesterday', 'The list module should offer a language filter next to the search box, so that translations of a record can be found without opening the record first.', []),
                self::issue(105530, 'Indexed Search ignores the language of the site', 'Bug', 'bug', 'Accepted', 'teal', 'Indexed Search', '13.4', 'Lukas Berger', 'Assigned to you', '2 days ago', 'With two languages configured, the search form returns results of the default language only, even when the visitor uses the translated site.', ['Regression', 'Good first issue']),
                self::issue(105477, 'Remove the old hook of the backend login', 'Task', 'task', 'Needs Feedback', 'purple', 'Backend', '14.0', 'Jane Doe', 'Unassigned', '4 days ago', 'The hook was deprecated in 12.4 and has no user in the Core anymore. Please tell if an extension you know of still needs it.', []),
                self::issue(105402, 'Backend user module lists disabled groups twice', 'Bug', 'bug', 'New', 'danger', 'Backend', '12.4', 'Aiko Tanaka', 'Assigned to you', 'last week', 'A disabled group of a backend user shows up once as a member and once as an inherited group in the overview of the module.', []),
                self::issue(105311, 'Document the new DataHandler events in the changelog', 'Task', 'task', 'On Hold', 'neutral', 'Documentation', '13.4', 'Noor Haddad', 'Unassigned', '2 weeks ago', 'The events were added in 13.2, but only the API is documented. Add the use cases and a short example per event.', []),
            ],
            'total' => 19,
            'shown' => 6,
            'hidden' => 64,
        ];
    }

    /**
     * @param list<string> $marks
     *
     * @return array<string, mixed>
     */
    private static function issue(int $id, string $subject, string $tracker, string $severity, string $status, string $tone, string $category, string $version, string $author, string $assignee, string $updated, string $teaser, array $marks): array
    {
        return [
            'id' => $id,
            'subject' => $subject,
            'tracker' => ['label' => $tracker, 'severity' => $severity],
            'status' => ['label' => $status, 'tone' => $tone],
            'category' => $category,
            'version' => $version,
            'author' => $author,
            'assignee' => $assignee,
            'updated' => $updated,
            'teaser' => $teaser,
            'marks' => $marks,
        ];
    }
}
