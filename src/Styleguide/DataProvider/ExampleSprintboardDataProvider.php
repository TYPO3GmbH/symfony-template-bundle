<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleSprintboardDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/sprintboard';
    }

    public function getData(): array
    {
        $card = static fn (string $tracker, string $id, string $subject, ?string $category, string $status, string $tone, ?string $assignee, ?array $change = null): array => [
            'tracker' => $tracker,
            'id' => $id,
            'subject' => $subject,
            'category' => $category,
            'status' => $status,
            'tone' => $tone,
            'assignee' => $assignee,
            'change' => $change,
        ];

        return [
            'board' => [
                'title' => 'Accessibility',
                'category' => 'Initiatives',
                'restricted' => false,
                'members' => 0,
                'updated' => 'Live · 12:45 PM',
            ],
            'views' => [
                ['label' => 'Issues', 'active' => true],
                ['label' => 'Reviews', 'active' => false],
            ],
            'sorts' => [
                ['label' => 'Newest', 'selected' => false],
                ['label' => 'Oldest', 'selected' => false],
                ['label' => 'Recently updated', 'selected' => true],
                ['label' => 'Least recently updated', 'selected' => false],
                ['label' => 'Priority', 'selected' => false],
            ],
            'trackers' => [],
            'done' => 18,
            'total' => 85,
            'columns' => [
                [
                    'key' => 'blocked',
                    'tone' => 'danger',
                    'title' => 'Blocked',
                    'color' => 'danger',
                    'stuck' => true,
                    'count' => 3,
                    'cards' => [
                        $card('Task', '102695', 'Revise taborder of the pagetree area', 'Backend User Interface', 'Needs Feedback', 'purple', null, null),
                        $card('Bug', '107860', 'After the user settings have been adjusted, the message / alert is not read by screenreader', null, 'Needs Feedback', 'purple', null, null),
                        $card('Bug', '108443', 'Modal alert for required fields doesn’t name the affected field or tab', 'Backend User Interface', 'Needs Feedback', 'purple', null, null),
                    ],
                    'more' => [

                    ],
                ],
                [
                    'key' => 'open',
                    'tone' => 'info',
                    'title' => 'Open',
                    'color' => 'secondary',
                    'stuck' => false,
                    'count' => 35,
                    'cards' => [
                        $card('Bug', '106150', 'Improve contrast in backend dark mode for Better Usability', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '109733', 'CKEditor 5: Contextual Link Dialog cannot be focused via keyboard (Cmd+F10 / Alt+F10)', 'RTE (rtehtmlarea + ckeditor)', 'New', 'danger', null, null),
                        $card('Bug', '109722', 'CKEditor 5: Keyboard navigation broken in "Styles" dropdown grid (a11y)', 'RTE (rtehtmlarea + ckeditor)', 'New', 'danger', null, null),
                        $card('Feature', '108976', 'Pagetree resizeable via keyboard only', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '108669', 'Camino: Menu not accessible', 'Themes', 'Accepted', 'teal', null, null),
                        $card('Task', '104106', 'Add live region to announce checking other checkboxes in read and write permissions for table restrictions', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Task', '98556', 'Improve the usability of the password field + the hide/show functionality for screenreader users', 'Install Tool', 'New', 'danger', null, null),
                        $card('Bug', '108993', 'context menu: lost focus after ESC', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '92661', 'Menus and the select input field in search detail view get clipped off when zoomed', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '104072', 'The override modal table is not accessible.', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '102783', 'Labeling of the SelectMultipleSideBySideElement select options is insufficient', 'Backend API', 'Accepted', 'teal', null, null),
                        $card('Bug', '108918', 'Make “Create new page” action in page tree accessible for screen readers', 'Backend User Interface', 'New', 'danger', null, null),
                    ],
                    'more' => [
                        $card('Bug', '108928', 'Filelist: Checkbox without programmatically determinable label', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '109474', 'Add a Bypass Link to meet WCAG SC 2.4.1', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '81478', 'Datepicker in backend - unlogical behaviour with keyboard navigation', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '108288', 'The heading hierarchy in the create folder modal in filelist is incorrect.', 'Backend User Interface', 'Accepted', 'teal', null, null),
                        $card('Bug', '109218', 'Change required by Heading implementation', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '108835', 'Sorting option dropdown in the file list not labeled reliably', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '108824', 'File upload - Heading structure inconsistent', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '108668', 'Sysfolders in Page Tree below minimum contrast', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '108480', 'Navigation workspace tables causes excessive and hierarchically incorrect screenreader output', null, 'New', 'danger', null, null),
                        $card('Feature', '108211', 'Clear Labeling and Accessibility for Language Select in Filelist (Edit Dialog)', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '107727', 'Tooltips are not shown for keyboard users and on touch devices', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '107744', 'Module menu no longer fully legible when font size is enlarged', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '102530', 'Mandatory fields only recognisable visually and after validation errors', 'FormEngine aka TCEforms', 'New', 'danger', null, null),
                        $card('Bug', '107450', 'WCAG: Module menu: Headings/hierarchies of the individual modules', null, 'New', 'danger', null, null),
                        $card('Bug', '107449', 'WCAG: Navigation from module menu to workspace', null, 'New', 'danger', null, null),
                        $card('Bug', '107446', 'WCAG: Functionality of the “Numbering” button', null, 'New', 'danger', null, null),
                        $card('Bug', '107426', 'WCAG: Optimizing the view dropdown in fileadmin', null, 'New', 'danger', null, null),
                        $card('Bug', '107445', 'WCAG: Contrast / Inverted display - Headings, names & icons', null, 'New', 'danger', null, null),
                        $card('Bug', '107444', 'WCAG: focus after element creation', null, 'New', 'danger', null, null),
                        $card('Feature', '89582', 'Introduce translated page tree', 'Pagetree', 'New', 'danger', null, null),
                        $card('Bug', '104019', 'The "Paste" button does not have adequate labeling.', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Task', '98560', 'Improve the usability on the user settings page for screen reader users.', 'Backend User Interface', 'New', 'danger', null, null),
                        $card('Bug', '92664', 'Some input elements are cut off when resized and cause horizontal scrolling', 'Backend User Interface', 'New', 'danger', null, null),
                    ],
                ],
                [
                    'key' => 'wip',
                    'tone' => 'purple',
                    'title' => 'In progress',
                    'color' => 'info',
                    'stuck' => false,
                    'count' => 1,
                    'cards' => [
                        $card('Task', '104796', 'Use buttons instead of anchors for javascript handled actions', 'Backend User Interface', 'In Progress', 'info', null, null),
                    ],
                    'more' => [

                    ],
                ],
                [
                    'key' => 'review',
                    'tone' => 'warning',
                    'title' => 'In review',
                    'color' => 'warning',
                    'stuck' => false,
                    'count' => 28,
                    'cards' => [
                        $card('Bug', '103849', 'Media inline relations can not be re-ordered via keyboard', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '96869', 'state' => 'Unchecked', 'color' => 'warning', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '109440', 'When creating a new pagetree item, the focus behavior is inconsistent and not user-friendly.', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '96926', 'state' => 'Unchecked', 'color' => 'warning', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '108926', 'File list: Link implemented as button', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '97000', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Task', '104882', 'Use button for dropdown instead of anchor', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '87873', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Bug', '108035', 'Followup: Error message on failed login not announced', null, 'Under Review', 'warning', null, ['id' => '91512', 'state' => 'Blocked', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Bug', '111451', 'Form editor stage: nested interactive controls and no edit button', 'Form Framework', 'Under Review', 'warning', 'Josua Vogel', ['id' => '97658', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '+1', 'cr_tone' => 'success', 'cr_solid' => false, 'v' => '+1', 'v_tone' => 'success']),
                        $card('Bug', '109139', 'Add validation: starttime and endtime', 'Backend User Interface', 'Under Review', 'warning', 'Maike Kiebele', ['id' => '95488', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Task', '99569', 'Add optional label attribute as button label', 'Backend User Interface', 'Under Review', 'warning', 'Annett Jähnichen', ['id' => '97846', 'state' => 'Blocked', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Bug', '107447', 'There are no landmarks/regions present beside the navigation (wasWCAG: Language change functionality)', null, 'Under Review', 'warning', null, ['id' => '97692', 'state' => 'Unchecked', 'color' => 'warning', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Feature', '109530', 'Add additional link attributes to link browsers/link handlers', 'Link Handling & Redirect Handling', 'Under Review', 'warning', null, ['id' => '96979', 'state' => 'Needs testing', 'color' => 'info', 'cr' => '+1', 'cr_tone' => 'success', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '108634', 'Inactive input fields, placeholder and toggle switches-insufficient contrast', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '93737', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '107765', 'Improve accessibility of the view module', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '91134', 'state' => 'Has votes', 'color' => 'success', 'cr' => '+1', 'cr_tone' => 'success', 'cr_solid' => false, 'v' => '+1', 'v_tone' => 'success']),
                    ],
                    'more' => [
                        $card('Task', '106144', 'Improve accessibility of record-list by adding row-headers', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '88140', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Bug', '92694', 'Buttons in module-docheader-bar do not behave like buttons', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '95916', 'state' => 'Has votes', 'color' => 'success', 'cr' => '+1', 'cr_tone' => 'success', 'cr_solid' => false, 'v' => '+1', 'v_tone' => 'success']),
                        $card('Bug', '109751', 'Text spacing in “+ Add content” modal is not fully applied', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '93981', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Feature', '110101', 'Add skip links for keyboard users in TYPO3 backend', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '96866', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '+1', 'cr_tone' => 'success', 'cr_solid' => false, 'v' => '+1', 'v_tone' => 'success']),
                        $card('Feature', '108198', 'Move bodytext into its own palette for text and textpic CTypes', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '93332', 'state' => 'Blocked', 'color' => 'danger', 'cr' => '-2', 'cr_tone' => 'danger', 'cr_solid' => true, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Bug', '107394', 'Search modal: Label background cuts off outline of focused item', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '90564', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Feature', '92200', 'Allow Subtitle files for Media content Videos', 'Frontend', 'Under Review', 'warning', null, ['id' => '66214', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Bug', '108686', 'Unsaved-Changes Dialog: Clear Button Hierarchy and Labeling', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '92622', 'state' => 'Abandoned', 'color' => null, 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '107769', 'Improve accessibility of the view module menubar', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '83724', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '103583', 'Improve accessibility of elements with low opacity on focus by keyboard', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '83724', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Task', '92625', 'Form elements have insufficient color contrast and focus style', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '91029', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Task', '92648', 'Multiple edit icon (hover button) is not contrast sufficient', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '91029', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '92684', 'Form input fields in the search detail page have insufficient color contrast and focus style', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '91029', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Task', '92671', 'Form elements have insufficient color contrast and insufficient focus style', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '91029', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                        $card('Bug', '102630', '(Re-)add missing checkbox labels', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '82150', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '-1', 'v_tone' => 'danger']),
                        $card('Bug', '103925', 'Live search pagination has no keyboard actions implemented - and is also not reachable with keyboard navigation', 'Backend User Interface', 'Under Review', 'warning', null, ['id' => '84782', 'state' => 'Merge conflict', 'color' => 'danger', 'cr' => '0', 'cr_tone' => 'neutral', 'cr_solid' => false, 'v' => '0', 'v_tone' => 'neutral']),
                    ],
                ],
                [
                    'key' => 'done',
                    'tone' => 'success',
                    'title' => 'Done',
                    'color' => 'success',
                    'stuck' => false,
                    'count' => 18,
                    'cards' => [
                        $card('Bug', '92945', 'Copyright notice on login screen has accessibility issues', 'Backend User Interface', 'Resolved', 'success', 'Martin Kutschker', null),
                        $card('Bug', '107721', 'Insufficient focus highlight for login button', null, 'Resolved', 'success', null, null),
                        $card('Bug', '109109', 'Checkbox filters in search modal cannot be navigated with arrow keys', 'Backend User Interface', 'Closed', 'dark', null, null),
                        $card('Task', '104041', 'Helping text for questionmarks in user permissions tab needs to be available for assistive technologies', 'Backend User Interface', 'Resolved', 'success', null, null),
                        $card('Bug', '107757', 'Different functionality of filter input fields', 'Backend User Interface', 'Closed', 'dark', null, null),
                        $card('Bug', '110043', 'Alternative text for controls in the page tree', 'Backend User Interface', 'Closed', 'dark', null, null),
                        $card('Bug', '107424', 'WCAG:add additional Landmarks', null, 'Closed', 'dark', null, null),
                        $card('Task', '104877', 'Introduce new DefaultButton as replacement for LinkButton in case href=\'#\'', 'Backend User Interface', 'Rejected', 'neutral', null, null),
                        $card('Feature', '109003', 'Filelist: Add visually hidden label "Checkbox" for file selection checkboxes', 'Backend User Interface', 'Resolved', 'success', null, null),
                        $card('Bug', '109148', 'Tab Access-> Status is not informative labeled', 'Backend User Interface', 'Closed', 'dark', null, null),
                        $card('Bug', '109067', 'Dashboard: “Move widget” button tooltip not updated after pinning', 'Backend User Interface', 'Resolved', 'success', null, null),
                        $card('Bug', '108990', 'Change Type: Focus lost after changing page type', 'Backend User Interface', 'Closed', 'dark', null, null),
                    ],
                    'more' => [
                        $card('Bug', '109020', 'Dashboard: focus handling and close button in “Add widget” modal', 'Backend User Interface', 'Closed', 'dark', null, null),
                        $card('Bug', '108875', 'Focus not moved to overlay when opening dialog after clearing a required field', 'Backend User Interface', 'Closed', 'dark', null, null),
                        $card('Bug', '110826', 'Backend: focus outline of pagination links is below 3:1 contrast (1.7:1 dark, 1.9:1 light)', 'Backend User Interface', 'Resolved', 'success', null, null),
                        $card('Bug', '108445', 'Modal dialog box – Close button not explicitly labeled', 'Backend User Interface', 'Closed', 'dark', null, null),
                        $card('Bug', '108964', 'File reference selector: Focus after closing info dialog is suboptimal', 'Backend User Interface', 'Resolved', 'success', null, null),
                        $card('Bug', '108965', 'Restore focus to triggering element after closing modal dialogs', 'Backend User Interface', 'Resolved', 'success', null, null),
                    ],
                ],
            ],
            'others' => [],
        ];
    }
}
