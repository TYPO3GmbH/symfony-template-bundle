<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class ExampleGetinvolvedDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'example/getinvolved';
    }

    public function getData(): array
    {
        return [
            'people' => [
                ['name' => 'Jane Doe', 'deed' => 'Jane Doe merged a fix for the page tree'],
                ['name' => 'Lukas Berger', 'deed' => 'Lukas Berger reviewed a change of the DataHandler'],
                ['name' => 'Mira Svensson', 'deed' => 'Mira Svensson tested a change of the file list'],
                ['name' => 'Tomas Novak', 'deed' => 'Tomas Novak merged a documentation task'],
                ['name' => 'Anna Keller', 'deed' => 'Anna Keller reviewed a change of Indexed Search'],
                ['name' => 'Jonas Weber', 'deed' => 'Jonas Weber merged a fix for the backend login'],
                ['name' => 'Aiko Tanaka', 'deed' => 'Aiko Tanaka merged a feature of the form editor'],
                ['name' => 'Noor Haddad', 'deed' => 'Noor Haddad reviewed a change of the scheduler'],
                ['name' => 'Priya Nair', 'deed' => 'Priya Nair tested a change of the install tool'],
            ],
            'steps' => [
                [
                    'title' => 'Get your account',
                    'text' => 'One TYPO3 account logs you in to Forge, where the issues are, and to Gerrit, where patches get reviewed.',
                    'url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/Account/Index.html',
                    'action' => 'Create an account',
                ],
                [
                    'title' => 'Set up the Core',
                    'text' => 'Clone the TYPO3 Core and run it on your machine. It takes about 30 minutes.',
                    'url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/Quickstart/Index.html',
                    'action' => 'Quick start',
                ],
                [
                    'title' => 'Pick a task',
                    'text' => 'Test a change, fix an easy issue or confirm a bug. Say in a comment that you are on it.',
                    'url' => '#get-involved-tasks',
                    'action' => 'Find a task',
                ],
                [
                    'title' => 'Ask for help',
                    'text' => 'Stuck? The Core team and other contributors are happy to help you on Slack.',
                    'url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/Community/Index.html',
                    'action' => 'Get help',
                ],
            ],
            'tasks' => [
                [
                    'id' => 'get-involved-reviews',
                    'icon' => 'actions-eye',
                    'title' => 'Test a small change',
                    'text' => 'Changes of 50 lines or less wait for a review. Test one on your machine and vote in Gerrit.',
                    'guide' => ['url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/HandlingAPatch/Review.html', 'label' => 'How to review'],
                    'time' => 'About 30 minutes',
                    'skill' => 'No merge rights needed',
                    'total' => 14,
                    'empty' => 'No small change waits for a review.',
                    'items' => [
                        ['id' => '88412', 'subject' => 'Fix the label of the language selector in the page module', 'category' => 'Backend', 'tone' => 'info', 'status' => 'Ready', 'icon' => 'actions-code-pull-request'],
                        ['id' => '88405', 'subject' => 'Remove an unused variable in the file list controller', 'category' => 'Filelist', 'tone' => 'info', 'status' => 'Ready', 'icon' => 'actions-code-pull-request'],
                        ['id' => '88397', 'subject' => 'Add a missing return type to the DataHandler hook', 'category' => 'DataHandler', 'tone' => 'info', 'status' => 'Ready', 'icon' => 'actions-code-pull-request'],
                    ],
                ],
                [
                    'id' => 'get-involved-first-issues',
                    'icon' => 'actions-debug',
                    'title' => 'Fix a good first issue',
                    'text' => 'Easy issues nobody works on yet. Read the issue, then push a fix to Gerrit.',
                    'guide' => ['url' => 'https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/BugfixingAZ/Index.html', 'label' => 'How to create a patch'],
                    'time' => '1 to 3 hours',
                    'skill' => 'PHP or TypeScript',
                    'total' => 37,
                    'empty' => 'There is no good first issue at the moment.',
                    'items' => [
                        ['id' => '105432', 'subject' => 'Image crop fails in the file list for files with spaces', 'category' => 'Filelist', 'tone' => 'teal', 'status' => 'Accepted', 'icon' => 'actions-debug'],
                        ['id' => '105398', 'subject' => 'Indexed Search ignores the language of the page', 'category' => 'Indexed Search', 'tone' => 'teal', 'status' => 'Accepted', 'icon' => 'actions-debug'],
                        ['id' => '105377', 'subject' => 'Wrong tooltip for the delete button of a record', 'category' => 'Backend', 'tone' => 'danger', 'status' => 'New', 'icon' => 'actions-debug'],
                    ],
                ],
                [
                    'id' => 'get-involved-new-bugs',
                    'icon' => 'actions-check-circle',
                    'title' => 'Confirm a new bug',
                    'text' => 'Nobody looked at these bugs yet. Try one and say in Forge what you found, and on which version.',
                    'guide' => null,
                    'time' => 'About 15 minutes',
                    'skill' => 'Everyone',
                    'total' => 52,
                    'empty' => 'There is no new bug.',
                    'items' => [
                        ['id' => '105471', 'subject' => 'Content element wizard shows no results after a search', 'category' => 'Backend', 'tone' => 'danger', 'status' => 'New', 'icon' => 'actions-debug'],
                        ['id' => '105468', 'subject' => 'Slug field resets after changing the page title in a workspace', 'category' => 'DataHandler', 'tone' => 'danger', 'status' => 'New', 'icon' => 'actions-debug'],
                        ['id' => '105460', 'subject' => 'Frontend rendering breaks with an empty menu processor', 'category' => 'Frontend', 'tone' => 'danger', 'status' => 'New', 'icon' => 'actions-debug'],
                    ],
                ],
            ],
        ];
    }
}
