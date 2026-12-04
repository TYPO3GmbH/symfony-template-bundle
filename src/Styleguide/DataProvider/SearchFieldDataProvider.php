<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class SearchFieldDataProvider implements DemoDataProviderInterface
{
    /**
     * Suggestions with a preview: issues and changes for the words "workspace", see the search dialog, too.
     */
    public const array PREVIEWS = [
        'term' => 'workspace',
        'items' => [
            ['kind' => 'issue', 'key' => '#111492', 'title' => 'Saving nested inline records in a workspace breaks the parent relation', 'state' => 'open', 'meta' => 'Open · Bug · DataHandler aka TCEmain', 'selected' => false],
            ['kind' => 'issue', 'key' => '#107915', 'title' => 'Workspace switching bridged to all sessions of the current user', 'state' => 'blocked', 'meta' => 'Blocked · Bug · Workspaces', 'selected' => false],
            ['kind' => 'issue', 'key' => '#107154', 'title' => 'No way to review workspace changes from all sites', 'state' => 'review', 'meta' => 'In review · Bug · Workspaces', 'selected' => true],
            ['kind' => 'change', 'key' => 'Review 97547', 'title' => 'Workspace dependencies', 'state' => 'wip', 'meta' => 'In progress · TASK · main', 'selected' => false],
            ['kind' => 'change', 'key' => 'Review 86991', 'title' => 'Add a workspace overview dashboard widget', 'state' => 'done', 'meta' => 'Done · FEATURE · main', 'selected' => false],
        ],
    ];

    public static function getKey(): string
    {
        return 'searchfield';
    }

    public function getData(): array
    {
        $categories = [
            ['name' => 'Backend API', 'count' => 212],
            ['name' => 'Backend JavaScript', 'count' => 87],
            ['name' => 'Backend User Interface', 'count' => 431],
            ['name' => 'Caching', 'count' => 64],
            ['name' => 'DataHandler aka TCEmain', 'count' => 158],
            ['name' => 'Fluid', 'count' => 93],
            ['name' => 'Form Framework', 'count' => 120],
            ['name' => 'Frontend', 'count' => 176],
            ['name' => 'Indexed Search', 'count' => 71],
            ['name' => 'Page Tree', 'count' => 58],
        ];

        return [
            'previews' => self::PREVIEWS,
            'categoriesJson' => json_encode($categories, JSON_THROW_ON_ERROR),
            'placeholder' => 'Issue or change number, or search words',
            'advanced' => [
                'owners' => [
                    ['value' => 'user', 'label' => 'User', 'checked' => false],
                    ['value' => 'organization', 'label' => 'Organization', 'checked' => true],
                ],
                'levels' => [
                    ['value' => 'platinum', 'label' => 'Platinum', 'checked' => false],
                    ['value' => 'gold', 'label' => 'Gold', 'checked' => true],
                    ['value' => 'silver', 'label' => 'Silver', 'checked' => false],
                    ['value' => 'bronze', 'label' => 'Bronze', 'checked' => false],
                    ['value' => 'community', 'label' => 'Community', 'checked' => false],
                ],
                'partnerTypes' => [
                    ['value' => 'solution', 'label' => 'Solution partner', 'checked' => false],
                    ['value' => 'technology', 'label' => 'Technology partner', 'checked' => false],
                    ['value' => 'consultant', 'label' => 'Consultant partner', 'checked' => false],
                ],
                'countries' => [
                    ['value' => 'AT', 'label' => 'Austria', 'selected' => true],
                    ['value' => 'DK', 'label' => 'Denmark', 'selected' => false],
                    ['value' => 'DE', 'label' => 'Germany', 'selected' => true],
                    ['value' => 'NL', 'label' => 'Netherlands', 'selected' => false],
                    ['value' => 'CH', 'label' => 'Switzerland', 'selected' => false],
                ],
                'statuses' => ['Any status', 'Active', 'Cancelled', 'Expired'],
                'subscriptions' => [
                    ['value' => 'elts-10', 'label' => 'ELTS v10', 'checked' => true],
                    ['value' => 'elts-9', 'label' => 'ELTS v9', 'checked' => false],
                    ['value' => 'elts-8', 'label' => 'ELTS v8', 'checked' => false],
                    ['value' => 'sla', 'label' => 'SLA', 'checked' => false],
                    ['value' => 'project-review', 'label' => 'Project review', 'checked' => false],
                    ['value' => 'extension-review', 'label' => 'Extension review', 'checked' => false],
                ],
            ],
            'versionFilter' => ['name' => 'version', 'label' => 'Version', 'options' => ['All versions', '10.4', '9.5', '8.7']],
            'filters' => [
                ['name' => 'year', 'label' => 'Year', 'options' => ['All years', '2026', '2025', '2024']],
                ['name' => 'orderBy', 'label' => 'Sort', 'options' => ['Newest first', 'Oldest first', 'Highest amount']],
            ],
            'query' => 'indexed search',
            'option' => 'Include closed',
            'optionTitle' => 'Also merged and abandoned changes, and resolved, closed and rejected issues',
        ];
    }
}
