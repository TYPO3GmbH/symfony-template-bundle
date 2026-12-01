<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide;

/**
 * Where the components of the styleguide are used in the applications of
 * the TYPO3 GmbH. Each component has a signature: the classes of the bundle
 * it consists of ("bundle"), the classes an application builds the same
 * thing with on its own ("own") and patterns in Twig or PHP code that use
 * it ("patterns", they count as bundle). dev/bin/styleguide-usage scans the
 * templates and PHP code of the applications with scan() and writes what it
 * found to USAGE_FILE; the component pages show it with get().
 */
final class Usage
{
    public const string USAGE_FILE = __DIR__ . '/../Resources/config/styleguide/usage.json';

    /**
     * The applications and the name of their folder beside the bundle.
     *
     * @var array<string, string>
     */
    public const array APPLICATIONS = [
        'Forger' => 'site-forger',
        'my.typo3.org' => 'site-my-typo3-org',
        'Exam' => 'site-exam',
        'get.typo3.org' => 'get.typo3.org',
    ];

    /**
     * @var array<string, array{bundle?: list<string>, own?: list<string>, patterns?: list<string>}>
     */
    public const array SIGNATURES = [
        'heading' => ['bundle' => ['section-heading', 'section-title', 'hero', 'hero-layout', 'page-intro'], 'patterns' => ['/{%\s*block\s+page_title\b/']],
        'frame' => ['patterns' => ['/{%\s*frame\b/']],
        'navigation' => ['patterns' => ['/extends\s+[\\\\\w]*\\\\TemplateBundle\\\\Menu\\\\MenuBuilder|use T3G\\\\Bundle\\\\TemplateBundle\\\\Menu\\\\MenuBuilder/']],
        'breadcrumb' => ['bundle' => ['breadcrumb-trail'], 'own' => ['breadcrumb-nav'], 'patterns' => ['/breadcrumb\.trail\(|template_breadcrumb\(/']],
        'viewtabs' => ['bundle' => ['view-tabs', 'view-tab'], 'own' => ['search-tabs']],
        'steps' => ['bundle' => ['step-cards', 'steps'], 'own' => ['get-involved-steps', 'report-issue-steps']],
        'dropdown' => ['bundle' => ['dropdown-menu', 'dropdown-toggle']],
        'toggle' => ['bundle' => ['toggle-group', 'toggle-item']],
        'detailsmenu' => ['bundle' => ['details-menu']],
        'button' => ['bundle' => ['btn']],
        'form' => ['bundle' => ['form-control', 'form-select', 'form-check'], 'patterns' => ['/form_start\(|form_row\(|{{\s*form\(/']],
        'optionswitch' => ['bundle' => ['optionswitch']],
        'chip' => ['bundle' => ['chips', 'chip'], 'own' => ['effort-chip', 'rst-chips', 'task-card-chips']],
        'daypicker' => ['bundle' => ['daypicker'], 'own' => ['stream-daypicker', 'stream-calendar']],
        'personsearch' => ['bundle' => ['person-search']],
        'searchfield' => ['bundle' => ['search-field']],
        'dialog' => ['bundle' => ['search-dialog', 'confirm-dialog'], 'own' => ['runs-confirm', 'checkout-modal']],
        'livetoggle' => ['bundle' => ['live-toggle', 'live-indicator']],
        'choicecard' => ['bundle' => ['choice-cards', 'choice-card'], 'own' => ['report-issue-kinds', 'board-access-choices', 'shop-grid', 'membership-type-grid']],
        'alert' => ['bundle' => ['alert']],
        'badge' => ['bundle' => ['badge']],
        'changesize' => ['bundle' => ['change-size'], 'own' => ['overview-list-size', 'overview-list-column-size']],
        'timer' => ['bundle' => ['timer'], 'own' => ['exam-timer']],
        'status' => ['bundle' => ['status']],
        'statuspill' => ['bundle' => ['status-pill', 'status-pills', 'status-votes']],
        'taglabel' => ['bundle' => ['tag-label']],
        'progress' => ['bundle' => ['progress']],
        'meter' => ['bundle' => ['meter', 'segment-bar', 'share-meter'], 'own' => ['overview-segments', 'duplicates-score-meter', 'stream-meter']],
        'emptystate' => ['bundle' => ['empty-state'], 'own' => ['mywork-empty', 'task-card-empty', 'overview-list-empty']],
        'toast' => ['bundle' => ['toast-stack', 'toast-note'], 'own' => ['copy-tooltip']],
        'notice' => ['bundle' => ['notice', 'help-hint'], 'own' => ['help-callout', 'certification-status-note', 'report-issue-security']],
        'steplist' => ['bundle' => ['step-list'], 'own' => ['runs-steps']],
        'card' => ['bundle' => ['card', 'card-deck', 'card-group-element', 'card-grid']],
        'detail' => ['bundle' => ['detail', 'detail-body'], 'own' => ['profile-header', 'review-header']],
        'boardcard' => ['bundle' => ['board-card', 'board-cards'], 'own' => ['sprint-overview-card', 'sprint-overview-cards']],
        'infocard' => ['bundle' => ['info-card', 'info-cards'], 'own' => ['task-card', 'overview-merged-card', 'person-card', 'system-card', 'suite-card']],
        'linktile' => ['bundle' => ['link-tiles', 'link-tile']],
        'actionbanner' => ['bundle' => ['action-banner'], 'own' => ['overview-invite', 'dashboard-shoppromotion']],
        'awardtile' => ['bundle' => ['award-tiles', 'award-tile'], 'own' => ['certification', 'dashboard-certification-card', 'dashboard-item-certification', 'cert-item']],
        'badgeimage' => ['patterns' => ['/images\/badges\//'], 'own' => ['cert-badge', 'membership-badge']],
        'promocard' => ['bundle' => ['promo-card'], 'own' => ['dashboard-promotion', 'certification-bundle-widget', 'suite-hero']],
        'accountsummary' => ['bundle' => ['account-summary'], 'own' => ['profile-dashboard-account', 'profile-header-item--user']],
        'stattile' => ['bundle' => ['stat-tiles', 'stat-tile'], 'own' => ['overview-stats', 'overview-stat', 'system-figure', 'person-card-figure']],
        'pricing' => ['bundle' => ['pricing', 'pricing-grid'], 'own' => ['simple-product-grid', 'suite-price']],
        'dashboard' => ['bundle' => ['dashboard', 'dashboard-item']],
        'guide' => ['bundle' => ['guide']],
        'panelcard' => ['bundle' => ['panel-cards', 'panel-card'], 'own' => ['overview-list', 'personal-card']],
        'widgetgrid' => ['bundle' => ['widget-grid'], 'own' => ['overview-lists', 'system-cards']],
        'rowlist' => ['bundle' => ['row-list', 'row-list-item'], 'own' => ['overview-list-item', 'overview-list-items']],
        'timeline' => ['bundle' => ['timeline', 'timeline-list', 'release-timeline-row'], 'own' => ['certification-timeline', 'comments', 'year-timeline-row']],
        'changelist' => ['bundle' => ['change-list'], 'own' => ['changelog']],
        'table' => ['bundle' => ['count-table', 'data-table', 'heatmap', 'calendar-heatmap'], 'own' => ['month-table', 'overview-data-table', 'leaderboard-table', 'year-people-table', 'stream-heatmap', 'stream-calendar']],
        'datatable' => ['bundle' => ['datatable']],
        'factlist' => ['bundle' => ['fact-list', 'fact-tiles'], 'own' => ['system-facts', 'help-facts', 'detail-facts']],
        'aggregation' => ['bundle' => ['aggregations', 'aggregation']],
        'accordion' => ['bundle' => ['accordion']],
        'showmore' => ['bundle' => ['show-more']],
        'user' => ['bundle' => ['user', 'user-large']],
        'kanban' => ['bundle' => ['kanban', 'kanban-page'], 'own' => ['sprint-board', 'sprint-board-page', 'board']],
        'activityfeed' => ['bundle' => ['activity-events', 'activity-rows'], 'own' => ['stream-row', 'stream-rows', 'stream-events']],
        'identity' => ['bundle' => ['identity', 'rank-move'], 'own' => ['leaderboard-person', 'leaderboard-move']],
        'trend' => ['bundle' => ['sparkline', 'stat-tile-delta'], 'own' => ['stream-balance']],
        'barrows' => ['bundle' => ['bar-rows', 'bar-bands'], 'own' => ['stream-bars']],
        'columnchart' => ['bundle' => ['column-chart', 'column-pairs', 'chart-card', 'line-chart', 'net-chart'], 'own' => ['year-chart', 'stream-bar-stack', 'stream-line-chart', 'stream-net-bars', 'stream-flow-totals']],
        'issue' => ['bundle' => ['issue', 'issue-card']],
        'review' => ['bundle' => ['review']],
        'pdf_gmbh' => ['patterns' => ['/\bGmbhLayoutPdf\b/']],
        'pdf_assoc' => ['patterns' => ['/\bAssociationLayoutPdf\b/']],
    ];

    /**
     * @var array<string, array<string, list<array{file: string, via: string, matches: list<string>}>>>|null
     */
    private static ?array $usage = null;

    /**
     * Where a component is used, per application: the files with what
     * matched and whether by the classes of the bundle or own ones.
     *
     * @return array<string, list<array{file: string, via: string, matches: list<string>}>>
     */
    public static function get(string $key): array
    {
        if (null === self::$usage) {
            $json = is_file(self::USAGE_FILE) ? file_get_contents(self::USAGE_FILE) : false;
            $data = false !== $json ? json_decode($json, true) : null;
            self::$usage = \is_array($data) ? ($data['components'] ?? []) : [];
        }

        return self::$usage[$key] ?? [];
    }

    /**
     * The components a template is built of: those whose classes of the
     * bundle or patterns it uses, in the order of SIGNATURES.
     *
     * @return list<string>
     */
    public static function componentsIn(string $code): array
    {
        $classes = self::classes($code);
        $components = [];
        foreach (self::SIGNATURES as $key => $signature) {
            $used = [] !== array_intersect($signature['bundle'] ?? [], $classes);
            foreach ($signature['patterns'] ?? [] as $pattern) {
                $used = $used || 1 === preg_match($pattern, $code);
            }
            if ($used) {
                $components[] = $key;
            }
        }

        return $components;
    }

    public static function hasSignature(string $key): bool
    {
        return isset(self::SIGNATURES[$key]);
    }

    /**
     * Scans the Twig templates (templates/) and the PHP code (src/) of the
     * applications for the signatures.
     *
     * @param array<string, string> $applications name => folder
     *
     * @return array<string, array<string, list<array{file: string, via: string, matches: list<string>}>>>
     */
    public static function scan(array $applications): array
    {
        $result = [];
        foreach ($applications as $application => $folder) {
            foreach (self::files($folder) as $path) {
                $code = (string)file_get_contents($path);
                $classes = self::classes($code);
                $file = substr($path, \strlen(rtrim($folder, '/')) + 1);
                foreach (self::SIGNATURES as $key => $signature) {
                    $bundle = array_values(array_intersect($signature['bundle'] ?? [], $classes));
                    foreach ($signature['patterns'] ?? [] as $pattern) {
                        if (1 === preg_match($pattern, $code, $match)) {
                            $bundle[] = trim($match[0]);
                        }
                    }
                    $own = array_values(array_intersect($signature['own'] ?? [], $classes));
                    if ([] === $bundle && [] === $own) {
                        continue;
                    }
                    $result[$key][$application][] = [
                        'file' => $file,
                        'via' => [] !== $bundle ? 'bundle' : 'own',
                        'matches' => array_values(array_unique([...$bundle, ...$own])),
                    ];
                }
            }
        }
        ksort($result);

        return $result;
    }

    /**
     * @return list<string>
     */
    private static function files(string $folder): array
    {
        $files = [];
        foreach (['templates' => '.twig', 'src' => '.php'] as $directory => $suffix) {
            $path = rtrim($folder, '/') . '/' . $directory;
            if (!is_dir($path)) {
                continue;
            }
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if ($file->isFile() && str_ends_with($file->getFilename(), $suffix)) {
                    $files[] = $file->getPathname();
                }
            }
        }
        sort($files);

        return $files;
    }

    /**
     * The classes in the class attributes of a template, without the parts
     * Twig puts together.
     *
     * @return list<string>
     */
    private static function classes(string $code): array
    {
        $classes = [];
        preg_match_all('/class="([^"]*)"|\'class\'\s*=>\s*\'([^\']*)\'/', $code, $matches, \PREG_SET_ORDER);
        foreach ($matches as $match) {
            $value = preg_replace('/{{.*?}}|{%.*?%}/s', ' ', $match[1] ?: ($match[2] ?? ''));
            foreach (preg_split('/\s+/', (string)$value, -1, \PREG_SPLIT_NO_EMPTY) as $class) {
                $classes[$class] = true;
            }
        }

        return array_keys($classes);
    }
}
