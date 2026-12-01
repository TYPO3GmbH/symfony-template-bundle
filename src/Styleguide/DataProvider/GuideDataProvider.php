<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class GuideDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'guide';
    }

    public function getData(): array
    {
        return [
            'steps' => [
                [
                    'number' => 1,
                    'title' => 'Create a forge account',
                    'texts' => [
                        'Register at forge.typo3.org with your TYPO3.org account. You need it to report issues and to follow the progress of your changes.',
                        'Add your SSH public key in the account settings, so that you can push changes to Gerrit later.',
                    ],
                ],
                [
                    'number' => 2,
                    'title' => 'Clone the TYPO3 Core',
                    'texts' => [
                        'Clone the repository from review.typo3.org and install the Git hooks. The commit-msg hook adds the Change-Id that Gerrit needs.',
                        'Use the main branch for new features and the 13.4 branch for bugfixes that should reach the current LTS.',
                    ],
                ],
                [
                    'number' => 3,
                    'title' => 'Pick an issue',
                    'texts' => [
                        'Search the issue tracker for tasks labeled "Easy", for example #105432 in the Backend category.',
                        'Leave a short comment on the issue, so that others know you are working on it.',
                    ],
                ],
                [
                    'number' => 4,
                    'title' => 'Write the patch',
                    'texts' => [
                        'Keep the change small and focused. Add a unit or functional test that fails without your fix.',
                        'Follow the commit message rules: a prefix like [BUGFIX], an imperative summary and a Resolves line.',
                    ],
                ],
                [
                    'number' => 5,
                    'title' => 'Push to Gerrit',
                    'texts' => [
                        'Push your commit to refs/for/main. Gerrit starts the CI pipeline and shows the result on your change.',
                        'Reviewers like Jane Doe or Lukas Berger will comment on it. Respond with a new patch set.',
                    ],
                ],
                [
                    'number' => 6,
                    'title' => 'Get it merged',
                    'texts' => [
                        'After two positive votes and a green pipeline a core merger merges your change.',
                        'Your name appears in the release notes of the next TYPO3 version.',
                    ],
                ],
            ],
        ];
    }
}
