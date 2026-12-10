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
            'color' => ['label' => 'Colors', 'since' => '7.2'],
            'token' => ['label' => 'Tokens', 'since' => '7.2'],
            'frame' => ['label' => 'Frame'],
            'contentsection' => ['label' => 'Content section', 'since' => '7.2'],
        ],
        'Navigation' => [
            'navigation' => ['label' => 'Navigation'],
            'breadcrumb' => ['label' => 'Breadcrumb', 'since' => '7.2'],
            'toc' => ['label' => 'Contents', 'since' => '7.2'],
            'viewtabs' => ['label' => 'View tabs', 'since' => '7.2'],
            'steps' => ['label' => 'Steps', 'since' => '7.2'],
            'dropdown' => ['label' => 'Dropdown'],
            'toggle' => ['label' => 'Toggle', 'since' => '7.2'],
            'detailsmenu' => ['label' => 'Details menu', 'since' => '7.2'],
        ],
        'Actions & forms' => [
            'button' => ['label' => 'Button'],
            'icontoolbar' => ['label' => 'Icon toolbar', 'since' => '7.2'],
            'form' => ['label' => 'Form'],
            'formlayout' => ['label' => 'Form layout', 'since' => '7.2'],
            'titlefield' => ['label' => 'Title field', 'since' => '7.2'],
            'chip' => ['label' => 'Chip', 'since' => '7.2'],
            'chipselect' => ['label' => 'Chip select', 'since' => '7.2'],
            'fileupload' => ['label' => 'File upload', 'since' => '8.1'],
            'iconpicker' => ['label' => 'Icon picker', 'since' => '7.2'],
            'daypicker' => ['label' => 'Day picker', 'since' => '7.2'],
            'personsearch' => ['label' => 'Person search', 'since' => '7.2'],
            'searchfield' => ['label' => 'Search field', 'since' => '7.2'],
            'dialog' => ['label' => 'Dialog', 'since' => '7.2'],
            'livetoggle' => ['label' => 'Live toggle', 'since' => '7.2'],
            'choicecard' => ['label' => 'Choice card', 'since' => '7.2'],
            'switchto' => ['label' => 'Switch to', 'since' => '7.2'],
        ],
        'Status & feedback' => [
            'alert' => ['label' => 'Alert'],
            'badge' => ['label' => 'Badge'],
            'changesize' => ['label' => 'Change size', 'since' => '7.2'],
            'timer' => ['label' => 'Timer', 'since' => '7.2'],
            'status' => ['label' => 'Status'],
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
            'detail' => ['label' => 'Detail page', 'since' => '7.2'],
            'infocard' => ['label' => 'Info card', 'since' => '7.2'],
            'boardcard' => ['label' => 'Board card', 'since' => '7.2'],
            'recordcard' => ['label' => 'Record card', 'since' => '7.2'],
            'linktile' => ['label' => 'Link tile', 'since' => '7.2'],
            'actionbanner' => ['label' => 'Action banner', 'since' => '7.2'],
            'certificationtile' => ['label' => 'Certification tile', 'since' => '7.2'],
            'badgeimage' => ['label' => 'Certification & membership badges', 'since' => '7.2'],
            'accountsummary' => ['label' => 'Account summary', 'since' => '7.2'],
            'stattile' => ['label' => 'Stat tile', 'since' => '7.2'],
            'pricing' => ['label' => 'Pricing'],
            'dashboard' => ['label' => 'Dashboard'],
            'guide' => ['label' => 'Guide'],
            'panelcard' => ['label' => 'Panel card', 'since' => '7.2'],
            'widgetgrid' => ['label' => 'Widget grid', 'since' => '7.2'],
        ],
        'Lists & data' => [
            'rowlist' => ['label' => 'Row list', 'since' => '7.2'],
            'timeline' => ['label' => 'Timeline', 'since' => '7.2'],
            'changelist' => ['label' => 'Change list', 'since' => '7.2'],
            'table' => ['label' => 'Table', 'since' => '7.2'],
            'datatable' => ['label' => 'DataTable'],
            'factlist' => ['label' => 'Fact list', 'since' => '7.2'],
            'codename' => ['label' => 'Code name', 'since' => '7.2'],
            'codebox' => ['label' => 'Code box', 'since' => '7.2'],
            'logview' => ['label' => 'Log view', 'since' => '7.2'],
            'aggregation' => ['label' => 'Aggregation'],
            'accordion' => ['label' => 'Accordion'],
            'showmore' => ['label' => 'Show more', 'since' => '7.2'],
            'user' => ['label' => 'User', 'since' => '7.2'],
            'avatar' => ['label' => 'Avatar', 'since' => '7.2'],
            'kanban' => ['label' => 'Kanban board', 'since' => '7.2'],
            'activityfeed' => ['label' => 'Activity feed', 'since' => '7.2'],
            'identity' => ['label' => 'Identity & rank', 'since' => '7.2'],
        ],
        'Charts' => [
            'chart' => ['label' => 'Chart palette & tooltip', 'since' => '7.2'],
            'trend' => ['label' => 'Trend & sparkline', 'since' => '7.2'],
            'barrows' => ['label' => 'Bar rows', 'since' => '7.2'],
            'columnchart' => ['label' => 'Column chart', 'since' => '7.2'],
        ],
        'TYPO3' => [
        ],
        'PDF' => [
            'pdf_gmbh' => ['label' => 'PDF GmbH'],
            'pdf_assoc' => ['label' => 'PDF Assoc'],
        ],
        'site-typo3' => [
            'site_links' => ['label' => 'Links & lists', 'since' => '8.3'],
            'site_quote' => ['label' => 'Quote & code', 'since' => '8.3'],
            'site_buttons' => ['label' => 'Buttons & icon group', 'since' => '8.3'],
            'site_cards' => ['label' => 'Cards', 'since' => '8.3'],
        ],
    ];

    /**
     * The groups of COMPONENTS in the sections of the navigation; the
     * examples form a section of their own, see getSections().
     *
     * @var array<string, list<string>>
     */
    private const array SECTIONS = [
        'Basics' => ['Foundations', 'Navigation', 'Actions & forms'],
        'Feedback' => ['Status & feedback'],
        'Cards' => ['Cards & tiles'],
        'Data' => ['Lists & data', 'Charts', 'TYPO3', 'PDF'],
        'site-typo3' => ['site-typo3'],
    ];

    /**
     * Whole pages of the applications that use the bundle, in a group per
     * application. The keys are unique over all groups; the ones of other
     * applications than Forger start with the name of the application.
     *
     * "original" is the route (path or name) of the page in the application.
     *
     * @var array<string, array<string, array{label: string, since?: string, original?: string}>>
     */
    private const array EXAMPLES = [
        'Forger' => [
            'dashboard' => ['label' => 'Dashboard', 'since' => '7.2', 'original' => '/'],
            'mywork' => ['label' => 'My work', 'since' => '7.2', 'original' => '/my/overview'],
            'issues' => ['label' => 'Issue list', 'since' => '7.2', 'original' => '/search'],
            'issue' => ['label' => 'Issue detail', 'since' => '7.2', 'original' => '/issue/{id}'],
            'bycategory' => ['label' => 'Issues by category', 'since' => '7.2', 'original' => '/issues/by-category'],
            'bymonth' => ['label' => 'Issues by month', 'since' => '7.2', 'original' => '/issues/by-month'],
            'yearreview' => ['label' => 'Year in review', 'since' => '7.2', 'original' => '/management/year/{year}'],
            'statistics' => ['label' => 'Statistics', 'since' => '7.2', 'original' => '/statistics'],
            'commandruns' => ['label' => 'Command runs', 'since' => '7.2', 'original' => '/management/command-runs'],
            'system' => ['label' => 'System', 'since' => '7.2', 'original' => '/management/system'],
            'getinvolved' => ['label' => 'Get involved', 'since' => '7.2', 'original' => '/get-involved'],
            'reportissue' => ['label' => 'Report an issue', 'since' => '7.2', 'original' => '/report'],
            'boards' => ['label' => 'Boards', 'since' => '7.2', 'original' => '/boards'],
            'sprintboard' => ['label' => 'Sprint board', 'since' => '7.2', 'original' => '/boards/{category}/{board}'],
        ],
        'my.typo3.org' => [
            'mytypo3-dashboard' => ['label' => 'Dashboard', 'since' => '7.2', 'original' => '/{context}/dashboard'],
            'mytypo3-orders' => ['label' => 'Orders', 'since' => '7.2', 'original' => '/{context}/orders'],
            'mytypo3-subscriptions' => ['label' => 'Subscriptions', 'since' => '7.2', 'original' => 'subscriptions_list'],
            'mytypo3-elts-plans' => ['label' => 'ELTS plans', 'since' => '7.2', 'original' => 'elts_plans'],
            'mytypo3-shop' => ['label' => 'Shop', 'since' => '7.2', 'original' => '/{context}/shop'],
            'mytypo3-addresses' => ['label' => 'Addresses', 'since' => '7.2', 'original' => 'address_list'],
            'mytypo3-profile' => ['label' => 'Public profile', 'since' => '7.2', 'original' => '/u/{username}'],
        ],
        'Exam' => [
            'exam-dashboard' => ['label' => 'Dashboard', 'since' => '7.2', 'original' => '/home'],
            'exam-myexams' => ['label' => 'My exams', 'since' => '7.2', 'original' => '/exam'],
            'exam-result' => ['label' => 'Exam result', 'since' => '7.2', 'original' => '/exam/view/{uuid}'],
            'exam-schedule' => ['label' => 'Schedule an exam', 'since' => '7.2', 'original' => '/schedule/'],
            'exam-examination' => ['label' => 'Examination', 'since' => '7.2', 'original' => '/examination/{uuid}/step/{n}'],
            'exam-admin-exams' => ['label' => 'Exams (admin)', 'since' => '7.2', 'original' => '/admin/exam/'],
        ],
        'get.typo3.org' => [
            'get-start' => ['label' => 'Start page', 'since' => '7.2', 'original' => '/'],
            'get-version' => ['label' => 'Version download', 'since' => '7.2', 'original' => '/version/{version}'],
            'get-releases' => ['label' => 'Release list', 'since' => '7.2', 'original' => '/list/version/{version}'],
            'get-releasenotes' => ['label' => 'Release notes', 'since' => '7.2', 'original' => '/release-notes/{version}'],
            'get-sitepackage' => ['label' => 'Site package form', 'since' => '7.2', 'original' => '/sitepackage/new/'],
            'get-sitepackage-success' => ['label' => 'Site package result', 'since' => '7.2', 'original' => 'sitepackage_success'],
        ],
        'Reimbursement' => [
            'reimbursement-dashboard' => ['label' => 'My reimbursements', 'since' => '7.2', 'original' => '/dashboard'],
            'reimbursement-create' => ['label' => 'Request reimbursement', 'since' => '7.2', 'original' => '/reimbursement/create'],
            'reimbursement-view' => ['label' => 'Reimbursement detail', 'since' => '7.2', 'original' => '/reimbursement/{id}'],
            'reimbursement-payment-methods' => ['label' => 'Payment methods', 'since' => '7.2', 'original' => '/payment-method'],
            'reimbursement-budgets' => ['label' => 'Budget list', 'since' => '7.2', 'original' => '/budget/list/{year}'],
            'reimbursement-budget' => ['label' => 'Budget detail', 'since' => '7.2', 'original' => '/budget/{id}'],
            'reimbursement-purpose' => ['label' => 'Purpose', 'since' => '7.2', 'original' => '/budget/{id}/purpose/{purposeId}'],
        ],
    ];

    /**
     * @return array<string, list<array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool, original: ?string}>>
     */
    public static function getGroups(): array
    {
        $groups = [];
        foreach (self::COMPONENTS as $group => $items) {
            foreach ($items as $key => $item) {
                $groups[$group][] = self::entry($key, $item, '_template_styleguide_component_' . $key, [], false);
            }
        }
        foreach (self::EXAMPLES as $application => $items) {
            foreach ($items as $key => $item) {
                $groups['Examples: ' . $application][] = self::entry($key, $item, '_template_styleguide_example', ['name' => $key], true);
            }
        }

        return $groups;
    }

    /**
     * The groups of getGroups() in sections, for the navigation of the
     * styleguide and the main menu of the dev app: Basics, Feedback, Cards
     * and Data with the components, Examples with a group per application.
     *
     * @return array<string, array<string, list<array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool, original: ?string}>>>
     */
    public static function getSections(): array
    {
        $groups = self::getGroups();
        $sections = [];
        foreach (self::SECTIONS as $section => $groupNames) {
            foreach ($groupNames as $groupName) {
                if (isset($groups[$groupName])) {
                    $sections[$section][$groupName] = $groups[$groupName];
                }
            }
        }
        foreach (array_keys(self::EXAMPLES) as $application) {
            if (isset($groups['Examples: ' . $application])) {
                $sections['Examples'][$application] = $groups['Examples: ' . $application];
            }
        }

        return $sections;
    }

    /**
     * @return list<array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool, original: ?string}>
     */
    public static function getEntries(): array
    {
        return array_merge(...array_values(self::getGroups()));
    }

    /**
     * The example before and after the one with the key, over all groups in
     * the order of the navigation, and where it stands.
     *
     * @return array{group: string, position: int, total: int, previous: ?array{key: string, label: string, group: string}, next: ?array{key: string, label: string, group: string}}|null
     */
    public static function getExamplePager(string $key): ?array
    {
        $examples = [];
        foreach (self::EXAMPLES as $application => $items) {
            foreach ($items as $itemKey => $item) {
                $examples[] = ['key' => $itemKey, 'label' => $item['label'], 'group' => $application];
            }
        }
        foreach ($examples as $index => $example) {
            if ($example['key'] === $key) {
                return [
                    'group' => $example['group'],
                    'position' => $index + 1,
                    'total' => \count($examples),
                    'previous' => $examples[$index - 1] ?? null,
                    'next' => $examples[$index + 1] ?? null,
                ];
            }
        }

        return null;
    }

    /**
     * The examples per application, in the order of the navigation.
     *
     * @return array<string, list<array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool, original: ?string}>>
     */
    public static function getExamples(): array
    {
        $examples = [];
        foreach (self::EXAMPLES as $application => $items) {
            foreach ($items as $key => $item) {
                $examples[$application][] = self::entry($key, $item, '_template_styleguide_example', ['name' => $key], true);
            }
        }

        return $examples;
    }

    public static function hasExample(string $key): bool
    {
        foreach (self::EXAMPLES as $items) {
            if (isset($items[$key])) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array{label: string, since?: string, original?: string} $item
     * @param array<string, string> $parameters
     *
     * @return array{key: string, label: string, route: string, parameters: array<string, string>, since: ?string, isNew: bool, isExample: bool, original: ?string}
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
            'original' => $item['original'] ?? null,
        ];
    }
}
