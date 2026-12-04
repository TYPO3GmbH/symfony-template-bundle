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
 * templates, PHP and frontend code of the applications with scan() and writes what it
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
        'Reimbursement' => 'site-reimbursement-tool',
    ];

    /**
     * @var array<string, array{bundle?: list<string>, own?: list<string>, patterns?: list<string>}>
     */
    public const array SIGNATURES = [
        'text' => ['bundle' => ['text-pre-wrap', 'text-inherit', 'text-underline'], 'own' => ['timeline-comment-text']],
        'heading' => ['bundle' => ['section-heading', 'section-title', 'hero', 'hero-layout', 'page-intro', 'page-section'], 'own' => ['runs-heading', 'runs-intro', 'runs-section', 'runs-list-header', 'people-person'], 'patterns' => ['/{%\s*block\s+page_title\b/']],
        'color' => ['bundle' => ['color-swatches', 'color-swatch'], 'patterns' => ['/var\(--((color|tone)-[a-z-]+|text(-muted|-faint)?|link(-hover)?|surface(-[23])?|line(-strong|-overlay)?|active)\)/']],
        'token' => ['bundle' => ['token-list', 'token-boxes'], 'patterns' => ['/var\(--(text-(?!muted|faint)|weight|leading|duration|space|radius|elev|font|focus|selection|panel|pill|badge)[a-z0-9-]*\)/']],
        'frame' => ['patterns' => ['/{%\s*frame\b/']],
        'contentsection' => ['bundle' => ['content-section']],
        'navigation' => ['patterns' => ['/extends\s+[\\\\\w]*\\\\TemplateBundle\\\\Menu\\\\MenuBuilder|use T3G\\\\Bundle\\\\TemplateBundle\\\\Menu\\\\MenuBuilder/']],
        'breadcrumb' => ['bundle' => ['breadcrumb-trail'], 'own' => ['breadcrumb-nav'], 'patterns' => ['/breadcrumb\.trail\(|template_breadcrumb\(/']],
        'viewtabs' => ['bundle' => ['view-tabs', 'view-tab', 'view-tab-count'], 'own' => ['search-tabs']],
        'steps' => ['bundle' => ['step-cards', 'steps'], 'own' => ['get-involved-steps', 'report-issue-steps']],
        'dropdown' => ['bundle' => ['dropdown-menu', 'dropdown-toggle', 'dropdown-button', 'dropdown-item-count', 'dropdown-item-body', 'dropdown-picks', 'dropdown-menu-wide', 'dropdown-menu-fit']],
        'toggle' => ['bundle' => ['toggle-group', 'toggle-item'], 'own' => ['stream-segmented', 'overview-view-toggle', 'runs-filters', 'rst-segmented', 'rst-switch', 'review-board-types']],
        'detailsmenu' => ['bundle' => ['details-menu', 'details-menu-picks', 'details-menu-pick'], 'own' => ['stream-menu', 'stream-people-panel', 'stream-menu-person', 'stream-daypicker-panel', 'stream-year-panel', 'stream-year-choices', 'stream-year-choice']],
        'button' => ['bundle' => ['btn', 'btn-default', 'btn-primary', 'btn-secondary', 'btn-success', 'btn-danger', 'btn-light', 'btn-xs', 'btn-pill', 'btn-toggle', 'btn-when-busy', 'btn-when-idle', 'btn-group', 'dropdown-toggle-split'], 'own' => ['stream-follow']],
        'icontoolbar' => ['bundle' => ['icon-toolbar', 'icon-tool', 'icon-toolbar-group'], 'own' => ['sprint-board-tools', 'sprint-board-tool', 'sprint-board-delete', 'rst-toolbar', 'rst-tool-group', 'rst-tool', 'rst-tool-code']],
        'form' => ['bundle' => ['form-control', 'form-select', 'form-check', 'form-check-input', 'form-check-label', 'check-grid', 'form-frame', 'is-attention'], 'own' => ['sprint-board-sort', 'mywork-interest-categories', 'rst-section-editor', 'rst-attention'], 'patterns' => ['/form_start\(|form_row\(|{{\s*form\(/']],
        'formlayout' => ['bundle' => ['form-layout', 'form-layout-main', 'form-layout-side', 'form-layout-actions', 'form-section', 'form-section-title', 'form-hint', 'group-title', 'form-grid', 'form-compact', 'form-no-optional', 'reveal-group', 'reveal-panel', 'reveal-trigger'], 'own' => ['board-form', 'board-form-main', 'board-form-side', 'board-form-actions', 'board-form-section', 'board-form-section-title', 'board-form-hint', 'board-form-group-title', 'board-preview-title', 'board-form-grid', 'board-form-preview', 'board-access']],
        'titlefield' => ['bundle' => ['title-field', 'title-field-text', 'title-field-edit', 'title-field-input'], 'own' => ['sprint-board-name', 'sprint-board-name-field', 'board-form-name']],
        'chip' => ['bundle' => ['chips', 'chip', 'chip-choices', 'chip-filter', 'chip-filter-head', 'chip-filter-label', 'chip-filter-summary', 'list-toolbar-actions'], 'own' => ['mywork-interests', 'effort-chip', 'rst-chips', 'task-card-chips', 'board-form-chips', 'board-form-trackers', 'board-form-trackers-head', 'board-form-label', 'board-form-trackers-summary']],
        'iconpicker' => ['bundle' => ['icon-picker', 'icon-picker-grid', 'icon-picker-option', 'icon-picker-preview', 'icon-picker-search']],
        'toc' => ['bundle' => ['toc-layout', 'toc', 'toc-title', 'toc-link'], 'own' => ['help-toc', 'help-toc-title']],
        'fileupload' => ['bundle' => ['file-upload', 'file-upload-input'], 'own' => ['custom-file-container', 'custom-file-current', 'custom-file-preview'], 'patterns' => ['/FileUploadType|FileType::class|type="file"/']],
        'chipselect' => ['bundle' => ['chip-select', 'chip-select-chips', 'chip-select-chip', 'chip-select-field', 'chip-select-remove', 'chip-select-menu', 'chip-select-option']],
        'daypicker' => ['bundle' => ['daypicker'], 'own' => ['stream-daypicker', 'stream-calendar']],
        'personsearch' => ['bundle' => ['avatar-initials', 'person-picker', 'person-picked', 'person-picked-item', 'person-picked-remove', 'person-picked-title', 'person-picked-empty', 'person-picked-hint'], 'own' => ['mywork-following-add', 'board-members', 'board-members-list', 'board-members-item', 'board-members-remove', 'board-members-title', 'board-members-empty', 'board-members-hint', 'board-owners']],
        'searchfield' => ['bundle' => ['search-field', 'search-field-box', 'search-field-results', 'search-field-option', 'search-field-option-body', 'search-field-meta', 'search-field-advanced', 'search-field-advanced-toggle', 'search-field-advanced-panel', 'search-field-advanced-foot'], 'own' => ['person-search', 'person-search-field', 'person-search-results', 'person-search-option'], 'patterns' => ['/data-search-suggest/']],
        'dialog' => ['bundle' => ['search-dialog', 'search-dialog-results', 'confirm-dialog', 'modal'], 'own' => ['runs-confirm']],
        'livetoggle' => ['bundle' => ['live-toggle', 'live-indicator', 'live-region'], 'own' => ['runs-refresh', 'sprint-board-live']],
        'choicecard' => ['bundle' => ['choice-cards', 'choice-card'], 'own' => ['report-issue-kinds', 'board-access-choices', 'board-access-choice', 'shop-grid', 'membership-type-grid', 'form-check-box']],
        'switchto' => ['bundle' => ['switchto']],
        'alert' => ['bundle' => ['alert']],
        'badge' => ['bundle' => ['badge'], 'own' => ['aggregation-title-badge']],
        'changesize' => ['bundle' => ['change-size'], 'own' => ['overview-list-size', 'overview-list-column-size']],
        'timer' => ['bundle' => ['timer'], 'own' => ['exam-timer']],
        // `status-pill` is the name the applications still use, until they move to `.status`
        'status' => ['bundle' => ['status', 'status-pill', 'status-pills', 'status-votes']],
        'taglabel' => ['bundle' => ['tag-label']],
        'progress' => ['bundle' => ['progress']],
        'meter' => ['bundle' => ['meter', 'segment-bar', 'share-meter', 'history-bars'], 'own' => ['runs-history', 'overview-segments', 'duplicates-score-meter', 'stream-meter', 'system-tile-meter', 'system-versions', 'year-bar', 'board-preview-columns']],
        'emptystate' => ['bundle' => ['empty-state'], 'own' => ['mywork-empty', 'task-card-empty', 'overview-list-empty', 'sprint-board-column-empty', 'stream-empty', 'personal-card-empty']],
        'toast' => ['bundle' => ['toast-stack', 'toast-note'], 'own' => ['copy-tooltip', 'runs-toasts', 'runs-toast']],
        'notice' => ['bundle' => ['notice', 'help-hint'], 'own' => ['help-callout', 'certification-status-note', 'report-issue-security', 'runs-notice', 'runs-paused', 'runs-error', 'runs-warnings', 'system-why', 'detail-notice', 'restricted-notice']],
        'steplist' => ['bundle' => ['step-list', 'progress-segments', 'step-progress'], 'own' => ['runs-steps', 'runs-segments', 'runs-progress']],
        'card' => ['bundle' => ['card', 'card-body', 'card-deck', 'card-group-element', 'card-grid', 'card-media', 'card-ribbon'], 'own' => ['certification-bundle-widget', 'suite-hero', 'certification-subscription-teaser']],
        'detail' => ['bundle' => ['detail', 'detail-body', 'detail-section-title'], 'own' => ['profile-header', 'review-header']],
        'boardcard' => ['bundle' => ['board-card', 'board-cards', 'board-card-link'], 'own' => ['sprint-overview-card', 'sprint-overview-cards']],
        'infocard' => ['bundle' => ['info-card', 'info-cards'], 'own' => ['task-card', 'overview-merged-card', 'person-card', 'system-card', 'suite-card']],
        'recordcard' => ['bundle' => ['record-card', 'record-cards'], 'own' => ['runs-card', 'runs-jobs', 'runs-running']],
        'linktile' => ['bundle' => ['link-tiles', 'link-tile']],
        'actionbanner' => ['bundle' => ['action-banner'], 'own' => ['overview-invite', 'dashboard-shoppromotion']],
        'certificationtile' => ['bundle' => ['certification-tiles', 'certification-tile'], 'own' => ['certification', 'dashboard-certification-card', 'dashboard-item-certification', 'cert-item', 'certification-mini']],
        'badgeimage' => ['patterns' => ['/images\/badges\//'], 'own' => ['cert-badge', 'membership-badge']],
        'accountsummary' => ['bundle' => ['account-summary'], 'own' => ['profile-dashboard-account', 'profile-header-item--user']],
        'stattile' => ['bundle' => ['stat-tiles', 'stat-tile'], 'own' => ['stream-exchange', 'overview-stats', 'overview-stat', 'system-figure', 'person-card-figure', 'stream-tiles', 'stream-figure', 'runs-stats', 'runs-stat', 'system-tile', 'board-preview-total']],
        'pricing' => ['bundle' => ['pricing', 'pricing-grid', 'pricing-items', 'pricing-item', 'pricing-option'], 'own' => ['simple-product-grid', 'suite-price']],
        'dashboard' => ['bundle' => ['dashboard', 'dashboard-item', 'dashboard-item-title', 'dashboard-item-body', 'dashboard-item-footer', 'dashboard-item-footer-link', 'dashboard-list', 'dashboard-actions']],
        'guide' => ['bundle' => ['guide']],
        'panelcard' => ['bundle' => ['panel-cards', 'panel-card'], 'own' => ['overview-list', 'personal-card', 'mywork-overview']],
        'widgetgrid' => ['bundle' => ['widget-grid'], 'own' => ['overview-lists', 'system-cards', 'stream-statistics', 'stream-dashboard', 'stream-widget']],
        'rowlist' => ['bundle' => ['row-list', 'row-list-item', 'link-list', 'row-list-lead', 'row-list-sub', 'row-list-nested', 'row-list-path', 'row-list-tool'], 'own' => ['detail-files', 'detail-file-folder', 'detail-file-name', 'detail-file-facts', 'detail-file-gerrit', 'detail-file-comments', 'detail-file-status', 'duplicates-row', 'duplicates-side', 'duplicates-pair-issues', 'backport', 'backport-versions', 'detail-chain', 'task-card-items', 'task-card-empty', 'overview-list-item', 'overview-list-items', 'system-list-item', 'board-preview-issues', 'board-preview-issue-id', 'board-preview-issue-meta', 'board-preview-more']],
        'timeline' => ['bundle' => ['timeline', 'timeline-list', 'timeline-entry', 'release-timeline-row'], 'own' => ['certification-timeline', 'comments', 'year-timeline-row', 'message-list']],
        'changelist' => ['bundle' => ['change-list'], 'own' => ['changelog']],
        'table' => ['bundle' => ['count-table', 'data-table', 'data-table-scroll', 'heatmap', 'calendar-heatmap'], 'own' => ['people-table', 'month-table', 'overview-data-table', 'leaderboard-table', 'leaderboard-channel', 'year-people-table', 'stream-heatmap', 'stream-calendar', 'runs-table', 'runs-table-card', 'runs-log-toggle', 'stream-table-scroll']],
        'datatable' => ['bundle' => ['datatable', 'datatable-table', 'datatable-action']],
        'factlist' => ['bundle' => ['fact-list', 'fact-tiles'], 'own' => ['system-facts', 'help-facts', 'detail-facts', 'runs-facts', 'people-accounts']],
        'codename' => ['bundle' => ['code-name'], 'own' => ['runs-job']],
        'codebox' => ['bundle' => ['code-box', 'code-light', 'code-copy'], 'own' => ['detail-command-text', 'detail-message']],
        'logview' => ['bundle' => ['log-view'], 'own' => ['runs-log']],
        'aggregation' => ['bundle' => ['aggregations', 'aggregation', 'aggregation-values']],
        'accordion' => ['bundle' => ['accordion', 'accordion-item']],
        'showmore' => ['bundle' => ['show-more', 'show-more-rows', 'show-more-link'], 'own' => ['runs-more']],
        'user' => ['bundle' => ['user', 'user-large']],
        'avatar' => ['bundle' => ['avatar', 'avatar-stack', 'avatar-stack-lg', 'avatar-stack-more'], 'own' => ['stream-person-header-avatars'], 'patterns' => ['/{{\s*avatar\(/']],
        'kanban' => ['bundle' => ['kanban', 'kanban-page', 'kanban-page-manage'], 'own' => ['sprint-board', 'sprint-board-page', 'sprint-board-card', 'board', 'sprint-board-manage'], 'patterns' => ['/\bdata-kanban-move-url\b/', '/\bdata-kanban-sort\b/']],
        'activityfeed' => ['bundle' => ['activity-events', 'activity-rows'], 'own' => ['stream-row', 'stream-rows', 'stream-events']],
        'identity' => ['bundle' => ['identity', 'identity-note', 'rank-move'], 'own' => ['leaderboard-person', 'leaderboard-move', 'people-who', 'people-match-same', 'people-match-other', 'people-did', 'people-source-link']],
        'trend' => ['bundle' => ['sparkline', 'stat-tile-delta'], 'own' => ['stream-balance', 'stream-sparkline', 'stream-figure-delta']],
        'barrows' => ['bundle' => ['bar-rows', 'bar-bands'], 'own' => ['stream-partner-rows', 'stream-wait-bands']],
        'chart' => ['bundle' => ['chart-tooltip'], 'own' => ['stream-tooltip'], 'patterns' => ['/var\(--chart-(?:seq-)?\d\)/']],
        'columnchart' => ['bundle' => ['column-chart', 'column-pairs', 'chart-card', 'line-chart', 'net-chart'], 'own' => ['year-chart', 'stream-chart', 'stream-bars', 'stream-bar-stack', 'stream-line-chart', 'stream-net-bars', 'stream-flow-totals']],
        'pdf_gmbh' => ['patterns' => ['/\bGmbhLayoutPdf\b/', '/new\s+SimplePdf\(\s*\)/']],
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
     * Scans the Twig templates (templates/), the PHP code (src/) and the
     * frontend code (assets/) of the applications for the signatures.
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
     * The Twig templates (templates/), the PHP code (src/) and the frontend
     * code (assets/) of an application. Applications build parts of their
     * pages in TypeScript or JavaScript, so these count as well.
     *
     * @return list<string>
     */
    private static function files(string $folder): array
    {
        $files = [];
        foreach (['templates' => ['.twig'], 'src' => ['.php'], 'assets' => ['.ts', '.tsx', '.js', '.jsx', '.vue']] as $directory => $suffixes) {
            $path = rtrim($folder, '/') . '/' . $directory;
            if (!is_dir($path)) {
                continue;
            }
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if (!$file->isFile() || str_contains($file->getPathname(), '/node_modules/')) {
                    continue;
                }
                foreach ($suffixes as $suffix) {
                    if (str_ends_with($file->getFilename(), $suffix) && !str_ends_with($file->getFilename(), '.d.ts')) {
                        $files[] = $file->getPathname();
                        break;
                    }
                }
            }
        }
        sort($files);

        return $files;
    }

    /**
     * The classes a template or script sets: in class attributes (also in
     * the HTML of template literals), in values given to a name with
     * "class" in it (className, 'class' => ..., rowClass = ...), in
     * classList calls, html_classes(), classMap() and the selectors of
     * querySelector() and closest(). The parts Twig or a template literal
     * puts in count with the strings they hold.
     *
     * @return list<string>
     */
    private static function classes(string $code): array
    {
        $interpolation = '/{{.*?}}|{%.*?%}|\$\{(?:[^{}]|\{(?:[^{}]|\{[^{}]*\})*\})*\}/s';
        $literal = '/\'([^\'\n]*)\'|"([^"\n]*)"|`([^`$]*)`/';
        $values = [];
        $add = static function (string $value) use (&$values, $interpolation, $literal): void {
            preg_match_all($interpolation, $value, $parts);
            foreach ($parts[0] as $part) {
                preg_match_all($literal, $part, $strings, \PREG_SET_ORDER);
                foreach ($strings as $string) {
                    $values[] = $string[1] . ($string[2] ?? '') . ($string[3] ?? '');
                }
            }
            $values[] = (string)preg_replace($interpolation, ' ', $value);
        };

        // class="..." / class='...' attributes
        preg_match_all('/\bclass\s*=\s*(?:"((?:[^"{$]|{{.*?}}|{%.*?%}|\$\{(?:[^{}]|\{(?:[^{}]|\{[^{}]*\})*\})*\}|[{$])*)"|\'([^\']*)\')/s', $code, $matches, \PREG_SET_ORDER);
        foreach ($matches as $match) {
            $add($match[1] . ($match[2] ?? ''));
        }
        // className = '...', 'class' => '...', class: '...', rowClass = '...', {% set classes = '...' %}
        preg_match_all('/[\w$]*class\w*[\'"]?\s*(?:=>|=|:)\s*(?:\'([^\'\n]*)\'|"([^"\n]*)"|`([^`]*)`|\[([^\]]*)\])/i', $code, $matches, \PREG_SET_ORDER);
        foreach ($matches as $match) {
            if ('' !== ($match[4] ?? '')) {
                preg_match_all($literal, $match[4], $strings, \PREG_SET_ORDER);
                foreach ($strings as $string) {
                    $values[] = $string[1] . ($string[2] ?? '') . ($string[3] ?? '');
                }
                continue;
            }
            $add($match[1] . ($match[2] ?? '') . ($match[3] ?? ''));
        }
        // classList.add('a', 'b'), html_classes('a', {'b': c}), classMap({'a': b})
        preg_match_all('/(?:classList\s*\.\s*(?:add|remove|toggle|replace|contains)|html_classes|classMap)\s*\(((?:[^()]|\([^()]*\))*)\)/', $code, $matches, \PREG_SET_ORDER);
        foreach ($matches as $match) {
            preg_match_all($literal, $match[1], $strings, \PREG_SET_ORDER);
            foreach ($strings as $string) {
                $values[] = $string[1] . ($string[2] ?? '') . ($string[3] ?? '');
            }
        }
        // querySelector('.a .b'), closest('.a'), matches('.a')
        preg_match_all('/(?:querySelector(?:All)?|closest|matches)\s*\(\s*(?:\'([^\']*)\'|"([^"]*)"|`([^`]*)`)/', $code, $matches, \PREG_SET_ORDER);
        foreach ($matches as $match) {
            preg_match_all('/\.(-?[A-Za-z_][\w-]*)/', $match[1] . ($match[2] ?? '') . ($match[3] ?? ''), $selectors);
            $values[] = implode(' ', $selectors[1]);
        }

        $classes = [];
        foreach ($values as $value) {
            foreach (preg_split('/\s+/', $value, -1, \PREG_SPLIT_NO_EMPTY) as $class) {
                if (1 === preg_match('/^-?[A-Za-z_][\w-]*$/', $class)) {
                    $classes[$class] = true;
                }
            }
        }

        return array_keys($classes);
    }
}
