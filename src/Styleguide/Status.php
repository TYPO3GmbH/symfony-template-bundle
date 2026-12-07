<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide;

use Twig\Environment;

/**
 * What the status page of the styleguide shows: per page whether it shows
 * its demos with styleguide_demo() and has a data provider, and the open
 * work that is no check, see OPEN.
 */
final class Status
{
    /**
     * Open work, kept by hand: remove an item once it is done. "page" is the
     * page it belongs to: the key of a component ("kanban") or "example/" and
     * the key of an example ("example/sprintboard"); the page shows its items
     * at the top. Without "page" an item belongs to the styleguide as a whole.
     * "type" is "bug" (looks or works wrong), "check" (not looked at yet) or
     * "task" (to build or to write).
     *
     * @var list<array{type: string, area: string, title: string, page?: string, note?: string}>
     */
    public const array OPEN = [
        // Components
        ['type' => 'task', 'area' => 'Components', 'page' => 'timeline', 'title' => 'Reimbursement Tool: show the history as a .timeline', 'note' => '.message and .message-list are gone. templates/reimbursement/view.html.twig takes the markup of the demo "What happened": a .timeline-icon-<tone> with an icon per type of the comment, the title, the person and the date in the line, the text in .timeline-text.'],
        ['type' => 'task', 'area' => 'Components', 'title' => 'Write pages for the modules that have none', 'note' => 'icongroup (my.typo3.org home), list-toolbar (Forger), pagination-section (Forger), section (Forger) and board (Exam) are used but have no page; expander, listbox, yearview and inline-pdf are used nowhere.'],
        ['type' => 'bug', 'area' => 'Components', 'page' => 'button', 'title' => 'The text of .btn-success has too little contrast', 'note' => 'White on $success (#5cb85c) is 2.5:1, text needs 4.5:1. On a band in green (frame-background-green) .btn-success (2.0:1) and .btn-danger (1.3:1) also barely stand out from the ground; .btn-default and .btn-primary take the colors of the frame.'],
        ['type' => 'bug', 'area' => 'Components', 'page' => 'text', 'title' => 'The text utilities .text-success, -danger, -warning and -info have too little contrast', 'note' => 'They take the theme colors of Bootstrap: .text-success is 2.5:1, .text-danger 4.0:1, .text-warning 1.9:1 on white, text needs 4.5:1. The tones have readable text colors (--tone-<name>-text), as the status pills and the meter use. Seen on the transactions of a budget in the Reimbursement Tool, which shows the amounts without a color for now.'],
        ['type' => 'bug', 'area' => 'Components', 'page' => 'card', 'title' => '.card-grid lets content widen its columns', 'note' => 'The columns are 1fr without minmax(0, 1fr): a line that does not wrap pushes the grid out of its frame. Seen on Get involved, which now uses .info-cards.'],
        ['type' => 'bug', 'area' => 'Components', 'page' => 'breadcrumb', 'title' => 'A page cannot switch the breadcrumb off', 'note' => 'With breadcrumb.enabled every page without the block shows the trail of its menu item ("Home › Examples" on the get.typo3.org examples), and an empty block still renders the band.'],
        ['type' => 'task', 'area' => 'Components', 'page' => 'datatable', 'title' => 'Show that a .count-table-frame scrolls sideways', 'note' => 'On a phone the columns after the first and the buttons of a .data-table.is-list are off screen with no hint (Forger, command runs). A background shadow does not work: the cells have their own background.'],
        ['type' => 'bug', 'area' => 'Components', 'page' => 'kanban', 'title' => '.kanban-page is 100vw wide', 'note' => '100vw includes the scroll bar: with a visible scroll bar the page scrolls sideways.'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'kanban', 'title' => 'Decide how a card strip marks the state of a change', 'note' => 'Forger and the sprint board example use a legend-swatch board-state-* in .kanban-card-strip-state, the kanban demo a legend-swatch segment-*; .kanban-card-strip.is-<tone> is used by no application.'],
        ['type' => 'bug', 'area' => 'Components', 'page' => 'aggregation', 'title' => 'Facets forget whether they are open', 'note' => 'aggregations.js only knows data-parent of Bootstrap 3; the facets of the issue list close again on every page.'],
        ['type' => 'bug', 'area' => 'Components', 'page' => 'navigation', 'title' => 'The trail of the navigation page says "Navigation › Navigation"', 'note' => 'Group and page have the same name; leave the group out when it equals the page.'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'navigation', 'title' => 'Check the More dropdown with group headings', 'note' => 'navbar-fit.js copies the headings of getHeader() into More; not looked at in the browser.'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'detail', 'title' => 'Look at the detail page in the browser'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'timeline', 'title' => 'Look at the timeline in the browser', 'note' => 'Also the checkbox that shows the hidden entries and the earlier entries.'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'searchfield', 'title' => 'Look at the search field in the browser'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'personsearch', 'title' => 'Try the search with a URL in the browser', 'note' => 'searchsuggest.js is checked with a static list: typing, arrow keys, Enter, Escape, a pick. A URL as the source is not.'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'daypicker', 'title' => 'Try the day picker in the browser', 'note' => 'daypicker.js is only checked for its syntax: a day, a range, month and year view, keyboard, Show.'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'changesize', 'title' => 'Look at the change size in the browser'],
        ['type' => 'check', 'area' => 'Components', 'page' => 'timer', 'title' => 'Check the floating timer', 'note' => 'Scroll the timer out of sight: it should float at the top and turn red in the last five minutes.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/mytypo3-dashboard', 'title' => 'Quiet buttons in the lists of the dashboard, with the migration of my.typo3.org', 'note' => 'my.typo3.org shows .btn-primary.btn-sm in its .dashboard-actions (Connect, Open slack, Invite me), and the example mirrors it. A list of several actions has no main one: change both to .btn-default.btn-sm, as the demo of the dashboard page shows, when my.typo3.org moves to the unified UI.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/exam-dashboard', 'title' => 'Entry parts, status pills and quiet buttons, with the migration of the exam platform', 'note' => 'The example is ahead of site-exam (templates/home/__dashboard__*.html.twig, templates/event/__dashboard__schedule.html.twig): lines by <br> and <small> become .dashboard-actions-entry-title, -subtitle, -facts, -meta and -note; .badge.badge-* become .status.status-*; .datatable-action-primary on "Schedule" and .datatable-action-tertiary on "Show more details" become .btn.btn-sm.btn-default, only "Take Exam" and "Prepare your Exam" stay .btn-primary; the address of an event is one line, the date and the relative time of an exam too.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/exam-myexams', 'title' => 'Record cards for the exams, with the migration of the exam platform', 'note' => 'The example is ahead of site-exam (templates/exam/__userExam__status__*.html.twig): the .card-deck of .card with two .card-body and a .card-footer becomes .record-cards of .record-card with a .record-card-title, a status pill, a .fact-list.is-small.fact-list-columns and a .record-card-foot; the solid badges become status pills (severity secondary as neutral); "View Exam" is .btn-sm.btn-default, only the action of a current exam .btn-primary; the headings are .section-heading.is-small and "Current" comes first.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/exam-schedule', 'title' => 'Info cards for the ways to take an exam, with the migration of the exam platform', 'note' => 'The example is ahead of site-exam (templates/schedule/index.html.twig), which shows two .card in its own .shop-grid with an <h2>, two paragraphs and a button: each becomes an .info-card with an icon tile, .info-card-name and .info-card-meta in the head, the text, a .notice.notice-info.is-tinted instead of the .alert while no event can be scheduled, and the button in the .info-card-foot. The example shows both states of the event card; the application shows one.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/exam-examination', 'title' => 'What the exam platform should change on the examination step', 'note' => 'The example has the markup of templates/examination/step.html.twig and of the form theme, so it shows what the platform shows: the pager to finish stands above the pager of the categories, because .float-right is no class of Bootstrap 5 (put both into a row that spreads them); .bg-darkest of the progress bar does not exist; the sizes of the counters are inline styles; the sidebar of every question repeats the category. The timer is the .timer of the bundle with data-timer-end in place of #exam-timer with its own script and styles (assets/js/examination/countdown.js).'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/mytypo3-addresses', 'title' => 'Record cards for the addresses, with the migration of my.typo3.org', 'note' => 'my.typo3.org still shows a .card per address with .btn-lighter icons in its header, the types as badges in its footer and a dark "Add address" button below. The example shows the target: a .record-card with the types as .tag-label under the name, an .icon-toolbar for edit and delete, and .btn-primary for the main action. Change templates/address/list.html.twig when my.typo3.org moves to the unified UI.'],
        ['type' => 'task', 'area' => 'Components', 'page' => 'showmore', 'title' => 'Replace <details> with the Bootstrap collapse on rollout', 'note' => 'Change it together with Forger, which uses the same markup, and its examples.'],
        ['type' => 'task', 'area' => 'Components', 'page' => 'notice', 'title' => 'Replace <details class="help-hint"> with the Bootstrap collapse on rollout', 'note' => 'Change it together with Forger, which uses the same markup, and its examples.'],
        ['type' => 'task', 'area' => 'Components', 'page' => 'detailsmenu', 'title' => 'Remove the deprecated .details-menu with 9.0', 'note' => 'The dropdown does all it did. Remove _details-menu.scss, details-menu.js, the page and its data provider.'],
        ['type' => 'task', 'area' => 'Components', 'page' => 'timeline', 'title' => 'Replace <details class="timeline-earlier"> with the Bootstrap collapse on rollout', 'note' => 'Change it together with Forger, which uses the same markup, and its examples.'],
        // Examples: Forger
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/dashboard', 'title' => 'New contributors: parts of a row in another order', 'note' => 'Forger shows the status and the time elsewhere and the title before the tag.'],
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/getinvolved', 'title' => 'Task rows: the id is in the meta line', 'note' => 'Forger puts the id before the subject.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/sprintboard', 'title' => 'The full screen button does nothing', 'note' => 'Forger hides it until fullscreen.ts finds the browser can do it (data-fullscreen, data-fullscreen-label).'],
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/sprintboard', 'title' => '"Other boards" is not on the board page of Forger', 'note' => 'Forger lists the boards as .board-card on the overview (templates/sprint/overview.html.twig); decide whether the section moves to an example of the overview.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/sprintboard', 'title' => 'Add the reviews view of the board', 'note' => 'The toggle offers Reviews, the example has the issues only: columns of the review groups, cards with the review tags, size pill, votes and a foot with the owner (templates/sprint/_review_card.html.twig).'],
        ['type' => 'check', 'area' => 'Examples', 'page' => 'example/sprintboard', 'title' => 'The example shows the board as a member sees it', 'note' => 'Managers also get the title to rename, the Restricted pill as a link, and the tools to edit and delete the board.'],
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/commandruns', 'title' => 'The page scrolls sideways on a phone', 'note' => 'At 375px the document is 433px wide; the table of the runs scrolls in its own box, so something else leaves the page.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/issue', 'title' => 'Show the 72 messages of Gerrit behind the toggle', 'note' => 'The example has two hidden entries only.'],
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/bycategory', 'title' => 'The total reads 1,563, Forger shows 1563'],
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/bymonth', 'title' => 'The total reads 1,563, Forger shows 1563'],
        ['type' => 'check', 'area' => 'Examples', 'page' => 'example/system', 'title' => 'Compare with Forger in the browser', 'note' => 'Needs a login as admin; not in the visual comparison.'],
        ['type' => 'check', 'area' => 'Examples', 'page' => 'example/commandruns', 'title' => 'Compare with Forger in the browser', 'note' => 'Needs a login as admin; not in the visual comparison. The markup matches templates/management/commands/index.html.twig of Forger; the breadcrumb comes from its menu there, not checked.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/commandruns', 'title' => 'The actions ask nothing and post nowhere', 'note' => 'Forger asks in a .confirm-dialog and shows the answer as a .toast-note, both from its command-runs.js; the live toggle reloads nothing either.'],
        ['type' => 'check', 'area' => 'Examples', 'page' => 'example/yearreview', 'title' => 'Compare with Forger in the browser', 'note' => 'Needs a login as admin; not in the visual comparison.'],
        ['type' => 'check', 'area' => 'Examples', 'page' => 'example/mywork', 'title' => 'Compare with Forger in the browser', 'note' => 'Needs a login; not in the visual comparison.'],
        ['type' => 'task', 'area' => 'Examples', 'title' => 'Add the reviews views of My Work (Forger)'],
        // Examples: get.typo3.org
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/get-releases', 'title' => 'The frames are gray, get.typo3.org shows them white', 'note' => 'The application sets theme.background: white. The start page sets its frames to white itself; the same is open on the other get.typo3.org examples.'],
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/get-releases', 'title' => '"Questions about the TYPO3 CMS?" is part of the content', 'note' => 'get.typo3.org renders it in the block footer. The start page does so now; the same is open on the releases, the version and the two site package examples.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/get-start', 'title' => 'Images are missing', 'note' => 'The placeholder image stands in their place and proportions: the key visual of the hero (assets/Images/keyvisual.png of the application), the ELTS logo (elts.svg) and the AWS and GitLab images (try/aws.png, try/gitlab.png). The bundle does not ship them.'],
        ['type' => 'bug', 'area' => 'Examples', 'page' => 'example/get-releasenotes', 'title' => 'The types of the changes are tag labels', 'note' => 'get.typo3.org writes them as text: "[TASK] ...".'],
        ['type' => 'check', 'area' => 'Examples', 'page' => 'example/get-sitepackage-success', 'title' => 'Compare with get.typo3.org', 'note' => 'The page needs a form post; not in the visual comparison.'],
        // Examples: Reimbursement
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/reimbursement-budgets', 'title' => 'The report of the year is empty', 'note' => 'The Reimbursement Tool draws the chart into the canvas with its own JavaScript from an API. The same on the budget and the purpose.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/reimbursement-budget', 'title' => 'The report of the budget is empty', 'note' => 'The Reimbursement Tool draws the chart into the canvas with its own JavaScript from an API.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/reimbursement-purpose', 'title' => 'The report of the purpose is empty', 'note' => 'The Reimbursement Tool draws the chart into the canvas with its own JavaScript from an API.'],
        // Examples without the original at hand
        ['type' => 'check', 'area' => 'Examples', 'title' => 'Compare the my.typo3.org examples with the application', 'note' => 'Every page needs a login; not in the visual comparison.'],
        ['type' => 'check', 'area' => 'Examples', 'title' => 'Compare the Reimbursement examples with the application', 'note' => 'Every page but the start page needs a login; not in the visual comparison.'],
        ['type' => 'task', 'area' => 'Examples', 'page' => 'example/exam-result', 'title' => 'Hero, one ring and bars, with the migration of the exam application', 'note' => 'The example keeps the parts of templates/exam/view.html.twig and arranges them anew: one white hero with the badge of the certification, the message as its title, the exam below it and status and date as a .fact-list, instead of the dark frame and the frame of the message; one ring with the share of correct answers in its middle, the count and the mark to pass beside it in an .info-card; the categories as .bar-rows in a second card instead of a ring each; the checklist four in a row. Change the template when the exam application moves to the unified UI.'],
        ['type' => 'check', 'area' => 'Examples', 'title' => 'Compare the exam examples with the application', 'note' => 'site-exam does not run locally; not in the visual comparison.'],
        // Documentation, Forger, release
        ['type' => 'task', 'area' => 'Documentation', 'title' => 'README: document the cards and tiles', 'note' => 'Info card (head, foot, grid), action banner, certification tile, account summary, panel cards.'],
        ['type' => 'task', 'area' => 'Documentation', 'title' => 'README: document lists and data', 'note' => 'Row list, change list, timeline, detail page, kanban, data and count tables.'],
        ['type' => 'task', 'area' => 'Documentation', 'title' => 'README: document status and forms', 'note' => 'Status pill (votes), change size, timer, search field, person search, day picker, facets.'],
        ['type' => 'task', 'area' => 'Documentation', 'title' => 'README: document the UI tokens', 'note' => '$ui-* colors, radii and shadows and the font sizes $ui-font-size, -sm and -lg.'],
        ['type' => 'task', 'area' => 'Forger', 'title' => 'Replace the own modules of Forger by the classes of the bundle'],
        ['type' => 'task', 'area' => 'Forger', 'title' => 'Remove the header code, the breadcrumb macro and App\\Menu\\Breadcrumb of Forger'],
        ['type' => 'task', 'area' => 'Forger', 'title' => 'Set breadcrumb.enabled in Forger'],
        ['type' => 'task', 'area' => 'Release', 'title' => 'Release 7.2 and raise Navigation::CURRENT_VERSION afterwards'],
    ];

    /**
     * The open items of a page, see OPEN, or of the styleguide as a whole.
     *
     * @return list<array{type: string, area: string, title: string, page?: string, note?: string}>
     */
    public static function getOpen(?string $page): array
    {
        return array_values(array_filter(
            self::OPEN,
            static fn (array $item): bool => ($item['page'] ?? null) === $page
        ));
    }

    /**
     * The key of a page as in OPEN: "<component>" or "example/<key>".
     *
     * @param array{key: string, isExample: bool} $entry
     */
    public static function pageKey(array $entry): string
    {
        return ($entry['isExample'] ? 'example/' : '') . $entry['key'];
    }

    public function __construct(private readonly Environment $twig)
    {
    }

    /**
     * @return array<string, list<array{entry: array<string, mixed>, template: bool, demos: bool, provider: bool, open: list<array<string, string>>, usage: array<string, list<array<string, mixed>>>}>>
     */
    public function getPages(callable $hasProvider): array
    {
        $pages = [];
        foreach (Navigation::getGroups() as $group => $entries) {
            foreach ($entries as $entry) {
                $template = $entry['isExample']
                    ? '@Template/styleguide/example/' . $entry['key'] . '.html.twig'
                    : '@Template/styleguide/component/' . self::componentKey($entry['key']) . '.html.twig';
                $exists = $this->twig->getLoader()->exists($template);
                $code = $exists ? $this->twig->getLoader()->getSourceContext($template)->getCode() : '';
                $pages[$group][] = [
                    'entry' => $entry,
                    'template' => $exists,
                    'demos' => $entry['isExample'] || str_contains($code, 'styleguide_demo('),
                    'provider' => $hasProvider($entry['isExample'] ? 'example/' . $entry['key'] : self::componentKey($entry['key'])),
                    'open' => self::getOpen(self::pageKey($entry)),
                    'usage' => $entry['isExample'] ? [] : Usage::get($entry['key']),
                ];
            }
        }

        return $pages;
    }

    /**
     * The PDF pages share one template and one provider.
     */
    private static function componentKey(string $key): string
    {
        return str_starts_with($key, 'pdf_') ? 'pdf' : $key;
    }
}
