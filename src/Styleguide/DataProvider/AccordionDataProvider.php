<?php declare(strict_types=1);

/*
 * This file is part of the package t3g/symfony-template-bundle.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace T3G\Bundle\TemplateBundle\Styleguide\DataProvider;

use T3G\Bundle\TemplateBundle\Styleguide\DemoDataProviderInterface;

final class AccordionDataProvider implements DemoDataProviderInterface
{
    public static function getKey(): string
    {
        return 'accordion';
    }

    public function getData(): array
    {
        return [
            'items' => [
                [
                    'title' => 'How do I report a bug in the TYPO3 Core?',
                    'content' => 'Search the issue tracker on forge.typo3.org first. If nobody has reported the problem yet, create a new issue with the tracker "Bug", name the affected TYPO3 version (for example 13.4) and add steps to reproduce it on a clean installation.',
                ],
                [
                    'title' => 'Which TYPO3 versions receive bugfixes?',
                    'content' => 'Bugfixes go to the main branch first and are then backported to all versions that are still maintained. Versions 12.4 and 13.4 get bugfix and security releases, 14.0 is the current sprint release.',
                ],
                [
                    'title' => 'How can I get my change reviewed?',
                    'content' => 'Push your patch to Gerrit at review.typo3.org. Core mergers look at new changes every week, and the Slack channel #typo3-cms-coredev is the place to ask for feedback on a patch that waits for a review.',
                ],
                [
                    'title' => 'What happens to a change that conflicts with the main branch?',
                    'content' => 'Gerrit marks the change with a merge conflict. Rebase it onto the current main branch, resolve the conflicts and push the new patch set. The votes of earlier patch sets are dropped when the code changed.',
                ],
            ],
        ];
    }
}
