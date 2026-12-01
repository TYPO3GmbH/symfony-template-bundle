<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide;

/**
 * The pages of the styleguide in groups: for the navigation, the start page
 * and the status page. A component page has the route
 * "_template_styleguide_component_<key>", an example the route
 * "_template_styleguide_example" with its key as "name".
 *
 * "since" is the version a page came with; the styleguide marks the pages of
 * CURRENT_VERSION as new. Raise it after a release.
 */
final class Navigation
{
    public const string CURRENT_VERSION = '7.2';

    /**
     * @var array<string, array<string, array{label: string, since?: string}>>
     */
    private const array COMPONENTS = [
        'Foundations' => [
            'text' => ['label' => 'Text'],
            'heading' => ['label' => 'Heading', 'since' => '7.2'],
            'frame' => ['label' => 'Frame'],
        ],
        'Navigation' => [
            'navigation' => ['label' => 'Navigation'],
            'breadcrumb' => ['label' => 'Breadcrumb', 'since' => '7.2'],
            'viewtabs' => ['label' => 'View tabs', 'since' => '7.2'],
            'steps' => ['label' => 'Steps', 'since' => '7.2'],
            'dropdown' => ['label' => 'Dropdown'],
            'toggle' => ['label' => 'Toggle', 'since' => '7.2'],
            'detailsmenu' => ['label' => 'Details menu', 'since' => '7.2'],
        ],
        'Actions & forms' => [
            'button' => ['label' => 'Button'],
            'form' => ['label' => 'Form'],
            'optionswitch' => ['label' => 'Optionswitch'],
            'chip' => ['label' => 'Chip', 'since' => '7.2'],
            'dialog' => ['label' => 'Dialog', 'since' => '7.2'],
            'livetoggle' => ['label' => 'Live toggle', 'since' => '7.2'],
            'choicecard' => ['label' => 'Choice card', 'since' => '7.2'],
        ],
        'Status & feedback' => [
            'alert' => ['label' => 'Alert'],
            'badge' => ['label' => 'Badge'],
            'status' => ['label' => 'Status'],
            'statuspill' => ['label' => 'Status pill', 'since' => '7.2'],
            'taglabel' => ['label' => 'Tag label', 'since' => '7.2'],
            'progress' => ['label' => 'Progress'],
            'meter' => ['label' => 'Meter', 'since' => '7.2'],
            'emptystate' => ['label' => 'Empty state', 'since' => '7.2'],
            'toast' => ['label' => 'Toast', 'since' => '7.2'],
            'notice' => ['label' => 'Notice', 'since' => '7.2'],
            'steplist' => ['label' => 'Step list', 'since' => '7.2'],
        ],
        'Cards & tiles' => [
            'card' => ['label' => 'Card'],
            'infocard' => ['label' => 'Info card', 'since' => '7.2'],
            'linktile' => ['label' => 'Link tile', 'since' => '7.2'],
            'stattile' => ['label' => 'Stat tile', 'since' => '7.2'],
            'pricing' => ['label' => 'Pricing'],
            'dashboard' => ['label' => 'Dashboard'],
            'guide' => ['label' => 'Guide'],
            'panelcard' => ['label' => 'Panel card', 'since' => '7.2'],
            'widgetgrid' => ['label' => 'Widget grid', 'since' => '7.2'],
        ],
        'Lists & data' => [
            'rowlist' => ['label' => 'Row list', 'since' => '7.2'],
            'table' => ['label' => 'Table', 'since' => '7.2'],
            'datatable' => ['label' => 'DataTable'],
            'factlist' => ['label' => 'Fact list', 'since' => '7.2'],
            'aggregation' => ['label' => 'Aggregation'],
            'accordion' => ['label' => 'Accordion'],
            'showmore' => ['label' => 'Show more', 'since' => '7.2'],
            'user' => ['label' => 'User', 'since' => '7.2'],
            'kanban' => ['label' => 'Kanban board', 'since' => '7.2'],
            'activityfeed' => ['label' => 'Activity feed', 'since' => '7.2'],
            'identity' => ['label' => 'Identity & rank', 'since' => '7.2'],
        ],
        'Charts' => [
            'trend' => ['label' => 'Trend & sparkline', 'since' => '7.2'],
            'barrows' => ['label' => 'Bar rows', 'since' => '7.2'],
            'columnchart' => ['label' => 'Column chart', 'since' => '7.2'],
        ],
        'TYPO3' => [
            'issue' => ['label' => 'Issue'],
            'review' => ['label' => 'Review'],
        ],
        'PDF' => [
            'pdf_gmbh' => ['label' => 'PDF GmbH'],
            'pdf_assoc' => ['label' => 'PDF Assoc'],
        ],
    ];

    /**
     * @var array<string, array{label: string, since?: string}>
     */
    private const array EXAMPLES = [
        'dashboard' => ['label' => 'Dashboard', 'since' => '7.2'],
        'mywork' => ['label' => 'My work', 'since' => '7.2'],
        'issues' => ['label' => 'Issue list', 'since' => '7.2'],
        'issue' => ['label' => 'Issue detail', 'since' => '7.2'],
        'bycategory' => ['label' => 'Issues by category', 'since' => '7.2'],
        'bymonth' => ['label' => 'Issues by month', 'since' => '7.2'],
        'yearreview' => ['label' => 'Year in review', 'since' => '7.2'],
        'system' => ['label' => 'System', 'since' => '7.2'],
        'getinvolved' => ['label' => 'Get involved', 'since' => '7.2'],
        'reportissue' => ['label' => 'Report an issue', 'since' => '7.2'],
        'sprintboard' => ['label' => 'Sprint board', 'since' => '7.2'],
    ];

    /**
     * @return array<string, list<array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool}>>
     */
    public static function getGroups(): array
    {
        $groups = [];
        foreach (self::COMPONENTS as $group => $items) {
            foreach ($items as $key => $item) {
                $groups[$group][] = self::entry($key, $item, '_template_styleguide_component_' . $key, [], false);
            }
        }
        foreach (self::EXAMPLES as $key => $item) {
            $groups['Examples'][] = self::entry($key, $item, '_template_styleguide_example', ['name' => $key], true);
        }

        return $groups;
    }

    /**
     * @return list<array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool}>
     */
    public static function getEntries(): array
    {
        return array_merge(...array_values(self::getGroups()));
    }

    public static function hasExample(string $key): bool
    {
        return isset(self::EXAMPLES[$key]);
    }

    /**
     * @param array{label: string, since?: string} $item
     * @param array<string, string> $parameters
     *
     * @return array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool}
     */
    private static function entry(string $key, array $item, string $route, array $parameters, bool $isExample): array
    {
        $since = $item['since'] ?? null;

        return [
            'key' => $key,
            'label' => $item['label'],
            'route' => $route,
            'parameters' => $parameters,
            'since' => $since,
            'isNew' => self::CURRENT_VERSION === $since,
            'isExample' => $isExample,
        ];
    }
}
